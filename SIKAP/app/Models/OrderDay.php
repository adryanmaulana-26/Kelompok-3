<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class OrderDay extends Model
{
    protected $fillable = [
        'work_date',
    ];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
        ];
    }

    public static function firstOrCreate(array $attributes = [], array $values = [])
    {
        if (isset($attributes['work_date'])) {
            $date = Carbon::parse($attributes['work_date'])->toDateString();
            $existing = static::whereDate('work_date', $date)->first();

            if ($existing) {
                return $existing;
            }

            $attributes['work_date'] = $date;
        }

        return static::query()->firstOrCreate($attributes, $values);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
