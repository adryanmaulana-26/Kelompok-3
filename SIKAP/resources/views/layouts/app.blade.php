<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F5F6F1">

    <title>@yield('page_title', 'Dashboard') | SIKAP PSC Coffee</title>

    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #24543D;
            --primary-dark: #193F2D;
            --primary-soft: #E8F0E8;

            --secondary: #A9BDA9;
            --background: #F5F6F1;
            --white: #FFFFFF;

            --text: #263D30;
            --muted: #78877C;

            --input: #F0F4EF;
            --border: #E5EBE3;

            --sidebar-width: 255px;

            --radius-sm: 10px;
            --radius-md: 14px;
            --radius-lg: 20px;

            --shadow-card: 0 8px 28px rgba(38, 61, 48, 0.045);
        }

        /* ==============================
           RESET & GLOBAL
        ============================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 100%;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
            overflow: hidden;
            font-size: 13px;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* ==============================
           MAIN LAYOUT
        ============================== */

        .layout {
            display: flex;
            width: 100%;
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
            background: var(--background);
        }

        /* ==============================
           SIDEBAR
        ============================== */

        .sidebar {
            width: var(--sidebar-width);
            height: 100%;
            padding: 24px 17px 18px;

            display: flex;
            flex-direction: column;
            flex-shrink: 0;

            background: var(--primary);
            color: var(--white);

            overflow: hidden;
        }

        .mobile-header-bar {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        .mobile-menu-toggle {
            display: none;
        }

        /* ==============================
           BRAND VERTIKAL
        ============================== */

        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 15px;

            padding: 10px 8px 27px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);

            flex-shrink: 0;
            width: 100%;
        }

        .logo-mark {
            width: 125px;
            height: 125px;
            padding: 9px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: var(--white);
            border-radius: 24px;

            overflow: hidden;
            flex-shrink: 0;

            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.12);
        }

        .logo-mark img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand {
            min-width: 0;
            text-align: center;
        }

        .brand h2 {
            color: var(--white);
            font-size: 17px;
            font-weight: 800;
            letter-spacing: 1px;
            line-height: 1.4;
        }

        .brand p {
            margin-top: 6px;
            color: #C5D5C9;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.3px;
            line-height: 1.5;
        }

        /* ==============================
           SIDEBAR NAVIGATION
        ============================== */

        .sidebar-drawer {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-height: 0;
            width: 100%;
        }

        .sidebar-navigation {
            flex: 1;
            min-height: 0;
            padding-top: 13px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-navigation::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-navigation::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }

        .menu-title {
            margin: 20px 12px 12px;

            color: #B5CBB9;
            font-size: 10px;
            font-weight: 700;

            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .menu {
            list-style: none;
        }

        .menu li {
            margin-bottom: 5px;
        }

        .menu a {
            position: relative;

            display: flex;
            align-items: center;
            gap: 12px;

            min-height: 45px;
            padding: 11px 13px;

            border: 1px solid transparent;
            border-radius: 11px;

            color: #E3ECE5;
            font-size: 12px;
            font-weight: 500;

            transition: background 0.2s ease,
                        color 0.2s ease,
                        border-color 0.2s ease;
        }

        .menu-icon {
            width: 19px;
            height: 19px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;
            opacity: 0.85;
        }

        .menu-icon svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
        }

        .menu a:hover {
            background: rgba(255, 255, 255, 0.09);
            color: var(--white);
        }

        .menu a.active {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.09);
            color: var(--white);
            font-weight: 700;
        }

        .menu a.active .menu-icon {
            opacity: 1;
        }

        /* ==============================
           SIDEBAR BOTTOM / LOGOUT
        ============================== */

        .sidebar-bottom {
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            flex-shrink: 0;
        }

        .sidebar-bottom button {
            width: 100%;
            min-height: 43px;

            display: flex;
            align-items: center;
            gap: 12px;

            padding: 11px 13px;

            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 11px;

            color: var(--white);
            font-size: 12px;
            font-weight: 600;
            text-align: left;

            transition: background 0.2s ease;
        }

        .sidebar-bottom button:hover {
            background: rgba(255, 255, 255, 0.19);
        }

        .logout-icon {
            width: 19px;
            height: 19px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-icon svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
        }

        /* ==============================
           MAIN AREA
        ============================== */

        .main {
            flex: 1;
            min-width: 0;
            height: 100%;

            display: flex;
            flex-direction: column;

            overflow: hidden;
        }

        /* ==============================
           TOPBAR
        ============================== */

        .topbar {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            min-height: 82px;
            padding: 14px 34px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            background:
                radial-gradient(circle at 82% 12%, rgba(166,235,190,.17), transparent 23%),
                linear-gradient(112deg,#193F2D 0%,#24543D 58%,#2D6549 100%);
            border-bottom: 1px solid rgba(169,240,196,.24);
            box-shadow: 0 5px 18px rgba(25,63,45,.12);
            flex-shrink: 0;
        }

        .topbar::before {
            content: "";
            position: absolute;
            z-index: -1;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg,#D2F4DE,#78C99A);
        }

        .topbar::after {
            content: "PSC";
            position: absolute;
            z-index: -1;
            right: 34%;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(221,248,229,.055);
            font-size: 54px;
            font-weight: 900;
            font-style: italic;
            letter-spacing: -4px;
            pointer-events: none;
        }

        .topbar-heading {
            position: relative;
            z-index: 1;
            min-width: 0;
        }

        .topbar h3 {
            color: #F5FBF7;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.4px;
            line-height: 1.3;
            text-shadow: 0 1px 1px rgba(0,0,0,.08);
        }

        .header-time {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
            color: #C1DCCB;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: .15px;
        }

        .user-info {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
            padding: 9px 14px;
            border: 1px solid rgba(221,248,229,.18);
            border-radius: 11px;
            background: linear-gradient(135deg,rgba(255,255,255,.13),rgba(221,248,229,.07));
            box-shadow: inset 0 1px 0 rgba(255,255,255,.08);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .user-details {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .user-name {
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .1px;
        }

        .user-role {
            color: #BFE4CB;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: .25px;
        }

        /* ==============================
           CONTENT AREA
        ============================== */

        .content {
            flex: 1;
            min-height: 0;

            padding: 30px 34px;

            overflow-y: auto;
            overflow-x: hidden;

            background: var(--background);
        }

        .content::-webkit-scrollbar {
            width: 6px;
        }

        .content::-webkit-scrollbar-thumb {
            background: #CCD7CB;
            border-radius: 10px;
        }

        .content::-webkit-scrollbar-track {
            background: transparent;
        }

        /* ==============================
           PAGE WELCOME
        ============================== */

        .welcome {
            margin-bottom: 28px;
        }

        .welcome h1 {
            margin-bottom: 9px;
            color: var(--text);

            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.8px;
        }

        .welcome p {
            max-width: 650px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .date-info {
            margin-top: 12px;
            color: var(--primary);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        /* ==============================
           SECTION
        ============================== */

        .section-title {
            margin-bottom: 15px;
            color: var(--text);
            font-size: 15px;
            font-weight: 700;
        }

        .section-description {
            margin-top: -7px;
            margin-bottom: 18px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* ==============================
           SUMMARY CARDS
        ============================== */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 30px;
        }

        .summary-card {
            position: relative;

            min-height: 135px;
            padding: 21px;

            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);

            box-shadow: var(--shadow-card);

            transition: transform 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(38, 61, 48, 0.07);
        }

        .card-label {
            margin-bottom: 17px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .card-value {
            margin-bottom: 8px;
            color: var(--primary);

            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.7px;
        }

        .card-note {
            color: #98A49A;
            font-size: 10px;
            line-height: 1.5;
        }

        .card-warning .card-value {
            color: #B98438;
        }

        /* ==============================
           CHART LAYOUT
        ============================== */

        .chart-grid {
            display: grid;
            grid-template-columns: 1.7fr 1fr;
            gap: 18px;
            margin-bottom: 30px;
        }

        .chart-card {
            min-width: 0;
            padding: 23px;

            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);

            box-shadow: var(--shadow-card);
        }

        .chart-header {
            margin-bottom: 24px;
        }

        .chart-header h3 {
            margin-bottom: 7px;
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
        }

        .chart-header p {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.5;
        }

        /* ==============================
           BAR CHART
        ============================== */

        .bar-chart {
            height: 220px;

            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 12px;

            padding: 0 8px;

            border-bottom: 1px solid var(--border);

            background: repeating-linear-gradient(
                to bottom,
                transparent 0,
                transparent 53px,
                #EDF1EC 54px,
                transparent 55px
            );
        }

        .bar-item {
            height: 100%;
            max-width: 55px;
            flex: 1;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
        }

        .bar {
            width: 100%;
            min-height: 10px;

            background: #78977D;
            border-radius: 6px 6px 0 0;

            transition: background 0.2s ease;
        }

        .bar:hover {
            background: var(--primary);
        }

        .bar-label {
            padding-bottom: 9px;
            color: var(--muted);
            font-size: 9px;
        }

        .chart-legend {
            margin-top: 17px;
            color: var(--muted);
            font-size: 10px;
        }

        .legend-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            margin-right: 6px;

            background: #78977D;
            border-radius: 50%;
        }

        /* ==============================
           PAYMENT CHART
        ============================== */

        .payment-total {
            margin-bottom: 25px;
            color: var(--primary);

            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .payment-item {
            margin-bottom: 23px;
        }

        .payment-info {
            display: flex;
            justify-content: space-between;
            gap: 8px;

            margin-bottom: 9px;

            color: var(--text);
            font-size: 11px;
        }

        .payment-info span:last-child {
            font-weight: 700;
        }

        .progress {
            width: 100%;
            height: 9px;

            background: var(--input);
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 20px;
        }

        .cash-fill {
            width: 51%;
            background: var(--primary);
        }

        .qris-fill {
            width: 49%;
            background: #A9BDA9;
        }

        .payment-note {
            margin-top: 25px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        /* ==============================
           FOOTER
        ============================== */

        .footer {
            display: flex;
            justify-content: space-between;
            gap: 10px;

            padding-top: 18px;
            border-top: 1px solid var(--border);

            color: #929D94;
            font-size: 10px;
            font-weight: 500;
        }

        /* ==============================
           GENERAL FORM ELEMENTS
        ============================== */

        input,
        select,
        textarea {
            color: var(--text);
            background: var(--input);
            border: 1px solid transparent;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.2s ease,
                        box-shadow 0.2s ease,
                        background 0.2s ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            background: var(--white);
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(169, 189, 169, 0.18);
        }

        /* ==============================
           RESPONSIVE TABLET
        ============================== */

        @media (max-width: 1050px) {
            :root {
                --sidebar-width: 225px;
            }

            .topbar {
                padding-left: 25px;
                padding-right: 25px;
            }

            .content {
                padding: 27px 25px;
            }

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .chart-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ==============================
           RESPONSIVE MOBILE
        ============================== */

        @media (max-width: 650px) {
            body {
                overflow: hidden;
            }

            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                max-height: none;
                padding: 12px 16px;
                overflow: visible;
                flex-shrink: 0;
                z-index: 50;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
            }

            .mobile-header-bar {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                gap: 10px;
            }

            .logo-container {
                flex-direction: row;
                align-items: center;
                justify-content: flex-start;
                text-align: left;
                gap: 11px;
                padding: 0;
                border-bottom: none;
                width: auto;
            }

            .logo-mark {
                width: 44px;
                height: 44px;
                padding: 4px;
                border-radius: 11px;
            }

            .brand {
                text-align: left;
            }

            .brand h2 {
                font-size: 14px;
                line-height: 1.2;
            }

            .brand p {
                font-size: 10px;
                margin-top: 2px;
            }

            .mobile-menu-toggle {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 8px 12px;
                background: rgba(255, 255, 255, 0.14);
                border: 1px solid rgba(255, 255, 255, 0.22);
                border-radius: 10px;
                color: var(--white);
                font-size: 12px;
                font-weight: 600;
                flex-shrink: 0;
            }

            .mobile-menu-toggle svg {
                width: 18px;
                height: 18px;
                stroke: currentColor;
            }

            .sidebar-drawer {
                display: none;
                margin-top: 12px;
                padding-top: 12px;
                border-top: 1px solid rgba(255, 255, 255, 0.15);
                max-height: 72vh;
                overflow-y: auto;
            }

            .sidebar.is-open .sidebar-drawer {
                display: flex;
            }

            .sidebar-navigation {
                padding-top: 0;
                overflow: visible;
            }

            .menu-title {
                display: block;
                margin: 0 4px 8px;
            }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                width: 100%;
                gap: 8px;
            }

            .menu li {
                margin-bottom: 0;
            }

            .menu a {
                min-height: 44px;
                padding: 10px 12px;
                gap: 9px;
                white-space: normal;
                line-height: 1.3;
                font-size: 11.5px;
                background: rgba(255, 255, 255, 0.06);
            }

            .menu-icon,
            .menu-icon svg {
                width: 16px;
                height: 16px;
            }

            .sidebar-bottom {
                display: block;
                margin-top: 12px;
                padding-top: 12px;
            }

            .sidebar-bottom button {
                justify-content: center;
                min-height: 42px;
                font-size: 12px;
            }

            .main {
                flex: 1;
                min-height: 0;
                height: auto;
            }

            .topbar {
                min-height: 62px;
                padding: 10px 17px;
                gap: 10px;
            }

            .topbar::after {
                right: 28%;
                font-size: 38px;
            }

            .user-info {
                padding: 7px 9px;
                border-radius: 9px;
                gap: 7px;
            }

            .topbar h3 {
                font-size: 14px;
            }

            .header-time {
                font-size: 9px;
            }

            .user-name {
                font-size: 9px;
            }

            .user-role {
                font-size: 8px;
            }

            .content {
                padding: 20px 16px;
            }

            .welcome h1 {
                font-size: 21px;
            }

            .welcome p {
                font-size: 11px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .summary-card {
                min-height: 115px;
                padding: 18px;
            }

            .card-value {
                font-size: 21px;
            }

            .chart-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .chart-card {
                padding: 18px;
            }

            .bar-chart {
                height: 180px;
            }

            .footer {
                flex-direction: column;
                gap: 7px;
                padding-top: 15px;
            }
        }

        /* ==============================
           SHORT SCREEN
        ============================== */

        @media (max-height: 650px) and (min-width: 651px) {
            .sidebar {
                padding-top: 15px;
                padding-bottom: 12px;
            }

            .logo-container {
                padding-bottom: 15px;
            }

            .menu-title {
                margin-top: 15px;
            }

            .content {
                padding-top: 22px;
                padding-bottom: 22px;
            }
        }

        /* ==============================
           ACCESSIBILITY
        ============================== */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- ==============================
         SIDEBAR
    ============================== -->

    <aside class="sidebar" id="appSidebar">

        <!-- BRAND & MOBILE TOGGLE -->
        <div class="mobile-header-bar">
            <div class="logo-container">

                <div class="logo-mark">
                    <img
                        src="{{ asset('images/logo-psc.png') }}"
                        alt="Logo PSC Coffee"
                    >
                </div>

                <div class="brand">
                    <h2>PSC COFFEE</h2>
                    <p>Universitas Samudra</p>
                </div>

            </div>

            <button type="button" class="mobile-menu-toggle" id="mobileMenuToggle" aria-expanded="false" aria-controls="sidebarDrawer">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
                <span>Menu</span>
            </button>
        </div>

        <!-- DRAWER: NAVIGATION & LOGOUT -->
        <div class="sidebar-drawer" id="sidebarDrawer">

            <!-- NAVIGATION -->
            <div class="sidebar-navigation">

                <p class="menu-title">Menu Utama</p>

                <ul class="menu">

                    <!-- DASHBOARD -->
                    <li>
                        <a href="{{ route('dashboard') }}"
                           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <rect x="3" y="3" width="8" height="8" rx="2"/>
                                    <rect x="13" y="3" width="8" height="5" rx="2"/>
                                    <rect x="13" y="10" width="8" height="11" rx="2"/>
                                    <rect x="3" y="13" width="8" height="8" rx="2"/>
                                </svg>
                            </span>

                            <span>Dashboard</span>

                        </a>
                    </li>

                    <!-- MANAJEMEN MENU -->
                    <li>
                        <a href="{{ url('/produk') }}"
                           class="{{ request()->is('produk*') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M4 7h16l-1.5 13h-13L4 7Z"/>
                                    <path d="M9 9V6a3 3 0 0 1 6 0v3"/>
                                    <path d="M8 13h8"/>
                                    <path d="M8 16h5"/>
                                </svg>
                            </span>

                            <span>Manajemen Menu</span>

                        </a>
                    </li>

                    <!-- KAS & OPERASIONAL -->
                    <li>
                        <a href="{{ route('kas-operasional') }}"
                           class="{{ request()->routeIs('kas-operasional') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <rect x="2.5" y="5" width="19" height="15" rx="2"/>
                                    <path d="M2.5 10h19"/>
                                    <path d="M16 15h2"/>
                                    <path d="M6 5V3h12v2"/>
                                </svg>
                            </span>

                            <span>Kas & Operasional</span>

                        </a>
                    </li>

                    <!-- PESANAN -->
                    <li>
                        <a href="{{ route('pesanan.index') }}"
                            class="{{ request()->routeIs('pesanan.*') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M4 7h16l-1.5 13h-13L4 7Z"/>
                                    <path d="M9 9V6a3 3 0 0 1 6 0v3"/>
                                    <path d="M9 13h.01M15 13h.01"/>
                                </svg>
                            </span>

                            <span>Pesanan</span>

                        </a>
                    </li>

                    <!-- LAPORAN -->
                    <li>
                        <a href="{{ route('laporan') }}"
                           class="{{ request()->routeIs('laporan') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M4 19V5"/>
                                    <path d="M4 19h17"/>
                                    <path d="m7 15 4-4 3 2 5-7"/>
                                </svg>
                            </span>

                            <span>Laporan</span>

                        </a>
                    </li>

                    <!-- DIGITAL TWIN -->
                    <li>
                        <a href="{{ route('digital-twin') }}"
                           class="{{ request()->routeIs('digital-twin') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M12 3 3.5 7.5 12 12l8.5-4.5L12 3Z"/>
                                    <path d="m3.5 12 8.5 4.5 8.5-4.5"/>
                                    <path d="m3.5 16.5 8.5 4.5 8.5-4.5"/>
                                </svg>
                            </span>

                            <span>Digital Twin</span>

                        </a>
                    </li>

                </ul>

            </div>

            <!-- LOGOUT -->
            <div class="sidebar-bottom">

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit">

                        <span class="logout-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M10 17l5-5-5-5"/>
                                <path d="M15 12H3"/>
                                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                            </svg>
                        </span>

                        <span>Logout</span>

                    </button>

                </form>

            </div>

        </div>

    </aside>

    <!-- ==============================
         MAIN AREA
    ============================== -->

    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-heading">

                <h3>@yield('page_title', 'Dashboard')</h3>

                <div class="header-time" id="dateTime">
                    Memuat tanggal dan waktu...
                </div>

            </div>

            <div class="user-info">

                <div class="user-details">

                    <span class="user-name">
                        Administrator PSC
                    </span>

                    <span class="user-role">
                        Management System
                    </span>

                </div>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <section class="content">

            @yield('content')

            <!-- FOOTER -->
            <div class="footer">

                <span>
                    SIKAP PSC Coffee &copy; 2026
                </span>

                <span>
                    Sistem Informasi Kasir dan Administrasi
                </span>

            </div>

        </section>

    </main>

</div>

<!-- ==============================
     JAVASCRIPT TANGGAL, JAM & MENU MOBILE
============================== -->

<script>
    function updateDateTime() {

        const now = new Date();

        const date = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        });

        const time = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
            timeZone: 'Asia/Jakarta'
        });

        const dateTimeElement = document.getElementById('dateTime');

        if (dateTimeElement) {
            dateTimeElement.textContent = date + ' | ' + time + ' WIB';
        }
    }

    updateDateTime();

    setInterval(updateDateTime, 1000);

    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const appSidebar = document.getElementById('appSidebar');

    if (mobileMenuToggle && appSidebar) {
        mobileMenuToggle.addEventListener('click', function () {
            const isOpen = appSidebar.classList.toggle('is-open');
            mobileMenuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }
</script>

</body>
</html>
