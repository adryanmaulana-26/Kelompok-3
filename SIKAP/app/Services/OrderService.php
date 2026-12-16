<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDay;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentDetail;
use App\Models\OrderActivity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function getOrCreateToday(): OrderDay
    {
        $today = today()->toDateString();

        return OrderDay::whereDate('work_date', $today)->first()
            ?? OrderDay::create(['work_date' => $today]);
    }

    public function getDays()
    {
        return OrderDay::orderByDesc('work_date')->get();
    }

    public function getDay(int $id): OrderDay
    {
        return OrderDay::findOrFail($id);
    }

    public function getAll(array $filters = [])
    {
        $query = Order::query()
            ->with([
                'items.paymentDetails',
                'payments.details',
                'activities',
            ])
            ->when(!empty($filters['order_day_id']), function ($q) use ($filters) {
                $q->where('order_day_id', $filters['order_day_id']);
            })
            ->when(!empty($filters['search']), function ($q) use ($filters) {
                $search = $filters['search'];

                $q->where(function ($sub) use ($search) {
                    $sub->where('order_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('table_number', 'like', "%{$search}%");
                });
            })
            ->when(!empty($filters['order_status']), function ($q) use ($filters) {
                $q->where('order_status', $filters['order_status']);
            });

        return $query->latest()->paginate(20)->withQueryString();
    }

    public function getDaySummary(int $dayId): array
    {
        $orders = Order::with(['items.paymentDetails', 'payments.details'])
            ->where('order_day_id', $dayId)
            ->get();

        $summary = [
            'total_orders' => $orders->count(),
            'delivered_orders' => $orders->where('order_status', 'sudah_diantar')->count(),
            'not_delivered_orders' => $orders->where('order_status', 'dibuat')->count(),
            'total_menu_quantity' => 0,
            'total_sales' => 0,
            'paid_quantity' => 0,
            'paid_amount' => 0,
            'unpaid_quantity' => 0,
            'unpaid_amount' => 0,
            'cash_quantity' => 0,
            'cash_amount' => 0,
            'qris_quantity' => 0,
            'qris_amount' => 0,
        ];

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $quantity = (int) $item->quantity;
                $paidQuantity = (int) $item->paymentDetails->sum('quantity_paid');
                $unpaidQuantity = max(0, $quantity - $paidQuantity);
                $unitPrice = (float) $item->unit_price;

                $summary['total_menu_quantity'] += $quantity;
                $summary['total_sales'] += $unitPrice * $quantity;
                $summary['paid_quantity'] += $paidQuantity;
                $summary['unpaid_quantity'] += $unpaidQuantity;
                $summary['unpaid_amount'] += $unitPrice * $unpaidQuantity;
                $summary['paid_amount'] += (float) $item->paymentDetails->sum('amount');
            }

            foreach ($order->payments as $payment) {
                $method = strtolower((string) $payment->payment_method);
                $quantity = (int) $payment->details->sum('quantity_paid');
                $amount = (float) $payment->details->sum('amount');

                if ($method === 'cash') {
                    $summary['cash_quantity'] += $quantity;
                    $summary['cash_amount'] += $amount;
                } elseif ($method === 'qris') {
                    $summary['qris_quantity'] += $quantity;
                    $summary['qris_amount'] += $amount;
                }
            }
        }

        return $summary;
    }

    public function hasPayment(Order $order): bool
    {
        return Payment::where('order_id', $order->id)->exists();
    }

    public function getById(int $id): Order
    {
        return Order::with([
            'items.paymentDetails',
            'payments.details',
            'activities.user',
        ])->findOrFail($id);
    }

    public function create(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $day = OrderDay::findOrFail($data['order_day_id']);

            $order = Order::create([
                'order_day_id' => $day->id,
                'order_number' => $this->generateOrderNumber(),
                'customer_name' => $data['customer_name'] ?? null,
                'table_number' => $data['table_number'] ?? null,
                'order_status' => 'dibuat',
                'notes' => $data['notes'] ?? null,
            ]);

            $this->syncItems($order, $data['items'] ?? []);

            $this->recordActivity(
                $order,
                'pesanan_dibuat',
                'Pesanan baru dibuat.'
            );

            return $order->load('items');
        });
    }

    /**
     * Memperbarui item dan pembayaran sesuai kondisi pesanan terbaru.
     * Pembayaran dipertahankan per item dan per metode (cash/QRIS).
     */
    public function update(Order $order, array $data): Order
    {
        return DB::transaction(function () use ($order, $data) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            $oldItems = $order->items()->get()->keyBy('id');
            $oldValues = [
                'customer_name' => $order->customer_name,
                'table_number' => $order->table_number,
                'notes' => $order->notes,
                'items' => $oldItems->toArray(),
                'payments' => $order->payments()->with('details')->get()->toArray(),
            ];

            $paymentIds = Payment::where('order_id', $order->id)->pluck('id');
            PaymentDetail::whereIn('payment_id', $paymentIds)->delete();
            Payment::whereIn('id', $paymentIds)->delete();

            $order->update([
                'customer_name' => $data['customer_name'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $savedItems = $this->syncItems($order, $data['items'] ?? []);
            $paymentsByMethod = ['cash' => [], 'qris' => []];

            foreach (($data['items'] ?? []) as $index => $submittedItem) {
                $savedItem = $savedItems[$index] ?? null;
                if (!$savedItem) continue;

                $paidQuantity = (int) ($submittedItem['paid_quantity'] ?? 0);
                $paidQuantity = max(0, min($paidQuantity, (int) $savedItem->quantity));

                $oldItem = !empty($submittedItem['id'])
                    ? $oldItems->get($submittedItem['id'])
                    : null;

                // Pembayaran tidak ikut berpindah jika menu pada baris lama diganti.
                if ($oldItem && (
                    (int) $oldItem->menu_id !== (int) $savedItem->menu_id ||
                    (float) $oldItem->unit_price !== (float) $savedItem->unit_price
                )) {
                    $paidQuantity = 0;
                }

                if ($paidQuantity === 0) continue;

                $method = strtolower((string) ($submittedItem['payment_method'] ?? ''));
                if (!in_array($method, ['cash', 'qris'], true)) {
                    throw ValidationException::withMessages([
                        "items.{$index}.payment_method" => "Metode pembayaran {$savedItem->menu_name} tidak valid.",
                    ]);
                }

                $paymentsByMethod[$method][] = [
                    'order_item' => $savedItem,
                    'quantity_paid' => $paidQuantity,
                ];
            }

            foreach ($paymentsByMethod as $method => $paymentItems) {
                if ($paymentItems) {
                    $this->createPaymentFromItems($order, $method, $paymentItems);
                }
            }

            $newValues = [
                'customer_name' => $order->customer_name,
                'notes' => $order->notes,
                'items' => $order->fresh()->items->toArray(),
                'payments' => $order->fresh()->payments->toArray(),
            ];

            $this->recordActivity(
                $order,
                'pesanan_diubah',
                'Pesanan dan pembayaran diperbarui.',
                $oldValues,
                $newValues
            );

            return $order->fresh(['items.paymentDetails', 'payments.details']);
        });
    }

    /** Membuat ulang satu transaksi pembayaran untuk satu metode. */
    private function createPaymentFromItems(Order $order, string $method, array $items): Payment
    {
        $total = 0;
        foreach ($items as $entry) {
            $total += (float) $entry['order_item']->unit_price * (int) $entry['quantity_paid'];
        }

        $payment = Payment::create([
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'payment_method' => $method,
            'amount' => $total,
            'paid_at' => now(),
            'notes' => 'Pembayaran disesuaikan melalui Edit Pesanan.',
        ]);

        foreach ($items as $entry) {
            $item = $entry['order_item'];
            $quantity = (int) $entry['quantity_paid'];
            PaymentDetail::create([
                'payment_id' => $payment->id,
                'order_item_id' => $item->id,
                'menu_name' => $item->menu_name,
                'quantity_paid' => $quantity,
                'amount' => (float) $item->unit_price * $quantity,
            ]);
        }

        return $payment;
    }

    public function updateStatus(Order $order, string $status): Order
    {
        if (!in_array($status, ['dibuat', 'sudah_diantar'], true)) {
            throw ValidationException::withMessages([
                'order_status' => 'Status pesanan tidak valid.',
            ]);
        }

        return DB::transaction(function () use ($order, $status) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $order->order_status;

            $order->update(['order_status' => $status]);

            $this->recordActivity(
                $order,
                'status_diperbarui',
                "Status pesanan diubah dari {$oldStatus} menjadi {$status}.",
                ['order_status' => $oldStatus],
                ['order_status' => $status]
            );

            return $order;
        });
    }

    /**
     * Pencatatan pembayaran sebagian tetap tersedia.
     */
    public function recordPayment(Order $order, array $data): Payment
    {
        return DB::transaction(function () use ($order, $data) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $paymentItems = $data['items'] ?? [];

            if (empty($paymentItems)) {
                throw ValidationException::withMessages([
                    'items' => 'Pilih minimal satu menu untuk dibayar.',
                ]);
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'payment_method' => $data['payment_method'],
                'amount' => 0,
                'paid_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            $totalPayment = 0;

            foreach ($paymentItems as $item) {
                $orderItem = OrderItem::where('order_id', $order->id)
                    ->whereKey($item['order_item_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$orderItem) {
                    throw ValidationException::withMessages([
                        'items' => 'Menu tidak ditemukan dalam pesanan ini.',
                    ]);
                }

                $quantityPaid = (int) $item['quantity_paid'];

                $alreadyPaid = (int) PaymentDetail::where(
                    'order_item_id',
                    $orderItem->id
                )->sum('quantity_paid');

                $remainingQuantity = $orderItem->quantity - $alreadyPaid;

                if ($quantityPaid < 1 || $quantityPaid > $remainingQuantity) {
                    throw ValidationException::withMessages([
                        'items' => "Jumlah pembayaran {$orderItem->menu_name} tidak valid. Sisa belum dibayar: {$remainingQuantity}.",
                    ]);
                }

                $amount = (float) $orderItem->unit_price * $quantityPaid;

                PaymentDetail::create([
                    'payment_id' => $payment->id,
                    'order_item_id' => $orderItem->id,
                    'menu_name' => $orderItem->menu_name,
                    'quantity_paid' => $quantityPaid,
                    'amount' => $amount,
                ]);

                $totalPayment += $amount;
            }

            $payment->update(['amount' => $totalPayment]);

            $this->recordActivity(
                $order,
                'pembayaran_dicatat',
                'Pembayaran sebesar Rp' . number_format($totalPayment, 0, ',', '.') .
                ' melalui ' . strtoupper($payment->payment_method) . '.',
                null,
                [
                    'amount' => $totalPayment,
                    'payment_method' => $payment->payment_method,
                ]
            );

            return $payment->load('details');
        });
    }

    public function getPaymentSummary(Order $order): array
    {
        $total = $order->items->sum(
            fn ($item) => (float) $item->unit_price * (int) $item->quantity
        );

        $paid = $order->payments->sum('amount');

        return [
            'total' => (float) $total,
            'paid' => (float) $paid,
            'remaining' => max(0, (float) $total - (float) $paid),
            'status' => $paid <= 0
                ? 'belum_bayar'
                : ($paid >= $total ? 'lunas' : 'sebagian'),
        ];
    }

    public function getItemPaymentSummary(OrderItem $item): array
    {
        $paidQuantity = (int) $item->paymentDetails->sum('quantity_paid');
        $remainingQuantity = max(0, $item->quantity - $paidQuantity);

        return [
            'quantity' => $item->quantity,
            'paid_quantity' => $paidQuantity,
            'remaining_quantity' => $remainingQuantity,
            'total' => (float) ($item->unit_price * $item->quantity),
            'paid' => (float) $item->paymentDetails->sum('amount'),
            'remaining' => (float) ($item->unit_price * $remainingQuantity),
            'status' => $paidQuantity <= 0
                ? 'belum_bayar'
                : ($remainingQuantity <= 0 ? 'lunas' : 'sebagian'),
        ];
    }

    public function delete(Order $order): bool
    {
        return DB::transaction(function () use ($order) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $itemIds = OrderItem::where('order_id', $order->id)->pluck('id');
            $paymentIds = Payment::where('order_id', $order->id)->pluck('id');

            PaymentDetail::whereIn('payment_id', $paymentIds)->delete();
            PaymentDetail::whereIn('order_item_id', $itemIds)->delete();
            Payment::whereIn('id', $paymentIds)->delete();
            OrderItem::whereIn('id', $itemIds)->delete();
            OrderActivity::where('order_id', $order->id)->delete();

            return (bool) $order->delete();
        });
    }

    private function syncItems(Order $order, array $items): array
    {
        if (empty($items)) {
            throw ValidationException::withMessages([
                'items' => 'Pesanan harus memiliki minimal satu menu.',
            ]);
        }

        $submittedIds = [];
        $savedItems = [];

        foreach ($items as $index => $item) {
            $quantity = (int) ($item['quantity'] ?? 0);

            if ($quantity < 1) {
                throw ValidationException::withMessages([
                    'items' => 'Jumlah menu minimal 1.',
                ]);
            }

            $orderItem = null;

            if (!empty($item['id'])) {
                $orderItem = OrderItem::where('order_id', $order->id)
                    ->whereKey($item['id'])
                    ->lockForUpdate()
                    ->first();

                if (!$orderItem) {
                    throw ValidationException::withMessages([
                        'items' => 'Detail menu tidak ditemukan dalam pesanan ini.',
                    ]);
                }
            }

            $menu = Menu::whereKey($item['menu_id'] ?? null)->first();

            if (!$menu) {
                if (!$orderItem || (int) $orderItem->menu_id !== (int) ($item['menu_id'] ?? 0)) {
                    throw ValidationException::withMessages([
                        'items' => 'Menu tidak ditemukan.',
                    ]);
                }

                $menuName = $orderItem->menu_name;
                $unitPrice = $orderItem->unit_price;
                $menuId = $orderItem->menu_id;
            } else {
                if (!$menu->status && (!$orderItem || (int) $orderItem->menu_id !== (int) $menu->id)) {
                    throw ValidationException::withMessages([
                        'items' => 'Menu tidak aktif dan tidak dapat ditambahkan ke pesanan.',
                    ]);
                }

                $menuName = $menu->nama_menu;
                $unitPrice = $menu->harga;
                $menuId = $menu->id;
            }

            if ($orderItem) {
                $orderItem->update([
                    'menu_id' => $menuId,
                    'menu_name' => $menuName,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'notes' => $item['notes'] ?? null,
                ]);
            } else {
                $orderItem = $order->items()->create([
                    'menu_id' => $menuId,
                    'menu_name' => $menuName,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            $submittedIds[] = $orderItem->id;
            $savedItems[$index] = $orderItem;
        }

        foreach ($order->items()->get() as $existingItem) {
            if (!in_array($existingItem->id, $submittedIds)) {
                $existingItem->delete();
            }
        }

        return $savedItems;
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-' . now()->format('ymdHis') . strtoupper(Str::random(4));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }

    private function recordActivity(
        Order $order,
        string $action,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        OrderActivity::create([
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
        ]);
    }
}
