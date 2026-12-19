<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/cricket/vsh-logo-cricket.png') }}">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.6/css/dataTables.dataTables.css">
    <style>
        /* Custom CSS for responsive, premium UI */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .nav-link {
            color: #fff;
        }

        .nav-link:hover {
            color: #fff;
        }

        /* Hero section: Full-screen with background image and overlay */
        .hero {
            min-height: 100vh;
            background-image: url('https://www.shutterstock.com/image-photo/generate-image-background-inspired-by-600nw-2600403503.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Dark transparent overlay */
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        /* Table card: Glassmorphism style, centered */
        .table-card {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.226);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Table styling */
        .table-card h2 {
            color: #fff;
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .table {
            color: #fff;
        }

        .table th {
            background-color: rgba(0, 123, 255, 0.5);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .table td {
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Logo styling */
        .logo {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 100px;
            height: auto;
            z-index: 3;
            filter: drop-shadow(0 2px 5px rgba(0, 0, 0, 0.3));
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .table-card {
                padding: 2rem;
                margin: 1rem;
            }

            .hero {
                background-attachment: scroll;
            }

            .logo {
                width: 160px;
                top: 15px;
                left: 15px;
            }
        }

        @media (max-width: 576px) {
            .table-card {
                padding: 1.5rem;
                margin: 0.5rem;
            }

            .logo {
                width: 160px;
                top: 10px;
                left: 10px;
            }
        }

        .site-credit {
            position: fixed;
            right: 12px;
            bottom: 10px;
            z-index: 20;
            font-size: 12px;
            color: #1f2a44;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.95);
            padding: 6px 11px 5px;
            border-radius: 12px;
            backdrop-filter: blur(4px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
            font-weight: 500;
            line-height: 1.2;
        }

        .site-credit a {
            color: #036;
            font-weight: 700;
            text-decoration: none;
        }

        .site-credit .tagline {
            display: block;
            margin-top: 4px;
            padding-top: 4px;
            border-top: 1px solid rgba(0, 51, 102, 0.25);
            font-size: 9px;
            font-weight: 700;
            color: #036;
            letter-spacing: .7px;
            text-transform: uppercase;
            background: linear-gradient(90deg, #036 0%, #00d0ff 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .dashboard-shell {
            position: relative;
            z-index: 2;
            width: 100%;
            min-width: 0;
            /* keep side padding so text/cards never touch the screen edges */
            padding: 5.5rem 1.5rem 3rem;
        }

        .table-card,
        .table-card .table-responsive {
            max-width: 100%;
            min-width: 0;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1rem;
            margin-bottom: 1.4rem;
        }

        .dashboard-kicker {
            color: #ffcc00;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .dashboard-header h1 {
            margin: .25rem 0 0;
            color: #fff;
            font-size: clamp(1.7rem, 3vw, 2.5rem);
            font-weight: 700;
        }

        .dashboard-header p {
            margin: .35rem 0 0;
            color: rgba(255, 255, 255, .62);
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: .8rem;
            margin-bottom: 1.2rem;
        }

        .stat-card {
            --accent: #ffcc00;
            position: relative;
            padding: 1rem 1.1rem;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 16px;
            background: rgba(8, 19, 34, .78);
            box-shadow: 0 12px 28px rgba(0, 0, 0, .16);
            overflow: hidden;
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--accent);
            opacity: .85;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 255, 255, .25);
            box-shadow: 0 16px 34px rgba(0, 0, 0, .3);
        }

        .stat-card.accent-blue { --accent: #5cc8ff; }
        .stat-card.accent-orange { --accent: #ff8a3d; }
        .stat-card.accent-purple { --accent: #a78bfa; }
        .stat-card.accent-green { --accent: #1fd17a; }

        .stat-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: .5rem;
        }

        .stat-icon {
            flex-shrink: 0;
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            color: var(--accent);
            background: color-mix(in srgb, var(--accent) 15%, transparent);
            font-size: .9rem;
        }

        .stat-sub .dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            margin-right: 4px;
            border-radius: 50%;
            vertical-align: middle;
        }

        .stat-sub .dot.green { background: #1fd17a; }
        .stat-sub .dot.amber { background: #ffcc00; }

        .stat-card .stat-label {
            color: rgba(255, 255, 255, .58);
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .stat-card .stat-value {
            display: block;
            margin-top: .25rem;
            color: #fff;
            font-size: 1.5rem;
            font-weight: 700;
        }

        /* ---------- Jersey stats ---------- */
        .stat-section-title {
            margin: .4rem 0 .6rem;
            color: #ffcc00;
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .stat-section-title i {
            margin-right: .35rem;
        }

        .stat-card .stat-sub {
            display: block;
            margin-top: .15rem;
            color: rgba(255, 255, 255, .5);
            font-size: .75rem;
        }

        .stat-card.jersey {
            border-color: rgba(255, 204, 0, .18);
        }

        .stat-card.highlight {
            background: linear-gradient(135deg, rgba(255, 90, 31, .28), rgba(255, 204, 0, .16)), rgba(8, 19, 34, .85);
            border-color: rgba(255, 204, 0, .45);
        }

        .stat-card.highlight .stat-value {
            color: #ffcc00;
        }

        .text-success-soft {
            color: #5ef0a6 !important;
        }

        .mini-progress {
            height: 6px;
            margin-top: .6rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, .1);
            overflow: hidden;
        }

        .mini-progress span {
            display: block;
            height: 100%;
            background: var(--accent, #1fd17a);
            border-radius: 999px;
        }


        .table-card {
            background: rgba(7, 18, 31, .88);
            border: 1px solid rgba(255, 255, 255, .13);
            padding: 1.25rem;
        }

        .table-card .table-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .table-card h2 {
            margin: 0;
            text-align: left;
            font-size: 1.1rem;
        }

        .table-card .table-responsive {
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, .1);
        }

        .table {
            margin: 0;
            font-size: .83rem;
            vertical-align: middle;
        }

        .table th {
            position: sticky;
            top: 0;
            z-index: 1;
            background: #173b5c;
            border-color: rgba(255, 255, 255, .12);
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-size: .68rem;
        }

        .table td {
            background: rgba(7, 18, 31, .72);
            border-color: rgba(255, 255, 255, .08);
            color: rgba(255, 255, 255, .82);
        }

        .table tbody tr:hover td {
            background: rgba(255, 204, 0, .08);
        }

        .table td:nth-child(3) {
            min-width: 150px;
            font-weight: 600;
            color: #fff;
        }

        /* ---------- Edit player modal ---------- */
        .edit-modal {
            color: #1f2937;
        }

        .edit-modal .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 0.25rem;
        }

        .edit-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 1.4rem 0 0.75rem;
            padding-bottom: 0.4rem;
            border-bottom: 2px solid #ffcc00;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #0b1222;
        }

        .edit-section:first-child {
            margin-top: 0;
        }

        .row-list .empty-note {
            font-size: 0.85rem;
            color: #9ca3af;
            font-style: italic;
        }

        .total-box {
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            background: #0b1426;
            color: #fff;
            text-align: center;
        }

        .total-box strong {
            color: #ffcc00;
            font-size: 1.1rem;
        }

        .payment-badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .3rem .55rem;
            border-radius: 999px;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .payment-badge.cash {
            background: rgba(25, 211, 136, .14);
            color: #50e3a7;
        }

        .payment-badge.qr {
            background: rgba(72, 159, 255, .14);
            color: #72b9ff;
        }

        .status-badge {
            display: inline-block;
            padding: .3rem .55rem;
            border-radius: 999px;
            background: rgba(255, 204, 0, .13);
            color: #ffda4d;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* Clickable payment status pill */
        .status-btn {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            border: 1px solid transparent;
            cursor: pointer;
            white-space: nowrap;
            transition: transform .15s, box-shadow .15s, filter .15s;
        }

        .status-btn .caret {
            font-size: .55rem;
            opacity: .75;
        }

        .status-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .35);
            filter: brightness(1.15);
        }

        .status-btn.pending {
            background: rgba(255, 204, 0, .13);
            border-color: rgba(255, 204, 0, .45);
            color: #ffda4d;
        }

        .status-btn.done {
            background: rgba(31, 209, 122, .15);
            border-color: rgba(31, 209, 122, .5);
            color: #5ef0a6;
        }

        /* Action column buttons */
        .action-group {
            display: inline-flex;
            gap: .4rem;
        }

        .action-btn {
            display: inline-grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: 9px;
            border: 1px solid;
            background: transparent;
            font-size: .85rem;
            cursor: pointer;
            transition: all .15s ease;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, .35);
        }

        .action-btn.view {
            color: #5cc8ff;
            border-color: rgba(92, 200, 255, .5);
            background: rgba(92, 200, 255, .1);
        }

        .action-btn.view:hover {
            background: #5cc8ff;
            color: #06121f;
        }

        .action-btn.edit {
            color: #ffda4d;
            border-color: rgba(255, 204, 0, .5);
            background: rgba(255, 204, 0, .1);
        }

        .action-btn.edit:hover {
            background: #ffcc00;
            color: #1a1300;
        }

        .action-btn.delete {
            color: #ff7a8f;
            border-color: rgba(255, 77, 109, .5);
            background: rgba(255, 77, 109, .1);
        }

        .action-btn.delete:hover {
            background: #ff4d6d;
            color: #fff;
        }

        /* View details modal */
        .view-modal {
            color: #1f2937;
        }

        .view-hero {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.1rem;
            border-radius: 12px;
            background: linear-gradient(135deg, #0b1426, #132341);
            color: #fff;
        }

        .view-hero img {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #ffcc00;
            flex-shrink: 0;
        }

        .view-hero h4 {
            margin: 0;
            font-weight: 700;
        }

        .view-hero .meta {
            font-size: .85rem;
            color: #9aa6bf;
        }

        .view-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: .6rem;
        }

        .view-item {
            padding: .55rem .75rem;
            border-radius: 8px;
            background: #f5f7fb;
            border: 1px solid #e8ecf3;
        }

        .view-item small {
            display: block;
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: #6b7280;
        }

        .view-item span {
            font-weight: 600;
            color: #111827;
            word-break: break-word;
        }

        .view-table {
            font-size: .88rem;
        }

        .view-proof {
            max-width: 220px;
            max-height: 260px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        /* Status modal choices */
        .status-choice {
            display: flex;
            gap: .75rem;
        }

        .status-choice label {
            flex: 1;
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .9rem 1rem;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
            cursor: pointer;
            font-weight: 600;
            transition: all .15s;
        }

        .status-choice input {
            display: none;
        }

        .status-choice input[value="pending"]:checked+label {
            border-color: #f59e0b;
            background: #fffbeb;
            color: #92400e;
        }

        .status-choice input[value="done"]:checked+label {
            border-color: #10b981;
            background: #ecfdf5;
            color: #065f46;
        }

        .dt-container,
        .dt-container .dt-length,
        .dt-container .dt-search,
        .dt-container .dt-info {
            color: rgba(255, 255, 255, .78) !important;
        }

        .dt-container {
            padding-top: .9rem;
        }

        .dt-container label {
            color: rgba(255, 255, 255, .78) !important;
        }

        .dt-container select,
        .dt-container input {
            background: #102438 !important;
            color: #fff !important;
            border: 1px solid rgba(255, 255, 255, .22) !important;
            border-radius: 8px !important;
            padding: .35rem .55rem !important;
        }

        .dt-container .dt-paging .dt-paging-button {
            color: rgba(255, 255, 255, .8) !important;
            border-color: rgba(255, 255, 255, .16) !important;
        }

        .dt-container .dt-paging .dt-paging-button.current {
            background: #ffcc00 !important;
            color: #102438 !important;
            border-color: #ffcc00 !important;
        }

        @media (max-width: 900px) {
            .logo {
                width: 100px;
                top: 12px;
                left: 12px;
            }

            .dashboard-shell {
                padding-top: 8rem;
            }

            .stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .logo {
                width: 85px;
                top: 10px;
                left: 10px;
            }

            .dashboard-shell {
                padding-top: 7rem;
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .dashboard-header h1 {
                font-size: 1.5rem;
            }

            .stat-grid {
                gap: .6rem;
            }

            .stat-card .stat-label {
                font-size: .66rem;
                letter-spacing: .8px;
            }

            .table-card {
                margin-left: 0;
                margin-right: 0;
            }

            .stat-card {
                padding: .85rem .9rem;
            }

            .stat-card .stat-value {
                font-size: 1.25rem;
            }

            .stat-grid {
                grid-template-columns: 1fr 1fr;
            }

            .table-card {
                padding: .75rem;
            }

            .table-card .table-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 768px) {
            .site-credit {
                font-size: 11px;
                right: 8px;
                bottom: 8px;
            }
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <div class="hero">
        <!-- Logo in top right -->
        <img src="{{ asset('assets/cricket/vsh-logo-cricket.png') }}" class="logo" alt="VSH Cricket Premier League">
        <div class="container dashboard-shell">
            <div class="row justify-content-center">
                <div class="col-12">
                    @php
                        $totalRegistrations = $registrations->count();
                        $cashRegistrations = $registrations->where('payment_method', 'cash')->count();
                        $qrRegistrations = $registrations->where('payment_method', 'qr')->count();
                        $totalCollection = $registrations->sum('total_amount');
                        $isPaid = fn ($r) => strtolower((string) $r->payment) === 'done';
                        $paidRegistrations = $registrations->filter($isPaid)->count();
                        $pendingRegistrations = $totalRegistrations - $paidRegistrations;
                        $collectedAmount = $registrations->filter($isPaid)->sum('total_amount');
                        $cashAmount = $registrations->where('payment_method', 'cash')->sum('total_amount');
                        $qrAmount = $registrations->where('payment_method', 'qr')->sum('total_amount');
                        $collectedPct = $totalCollection ? round(($collectedAmount / $totalCollection) * 100) : 0;

                        // ---- Jersey stats: player + women + kids + additional ----
                        $jerseyCounts = ['player' => 0, 'women' => 0, 'kids' => 0, 'additional' => 0];
                        foreach ($registrations as $reg) {
                            $groups = [
                                'player' => [['jersey_size' => $reg->tshirt_size]],
                                'women' => $reg->women_details ?? [],
                                'kids' => $reg->kids_details ?? [],
                                'additional' => $reg->additional_jerseys ?? [],
                            ];
                            foreach ($groups as $type => $items) {
                                foreach ($items as $item) {
                                    $size = strtoupper((string) ($item['jersey_size'] ?? ''));
                                    if ($size === '') {
                                        continue;
                                    }
                                    $jerseyCounts[$type]++;
                                }
                            }
                        }
                        $totalJerseys = array_sum($jerseyCounts);
                    @endphp
                    <div class="dashboard-header">
                        <div>
                            <div class="dashboard-kicker">VSHPL 2.0 · Admin</div>
                            <h1>VSHPL Registration Dashboard</h1>
                            <p>Manage players, guests, jerseys and payments.</p>
                        </div>
                        <a href="{{ route('export.registrations.list') }}" class="btn btn-warning"><i
                                class="fas fa-file-csv me-1"></i> Export CSV</a>
                    </div>
                    <!-- Overview stats -->
                    <div class="stat-section-title"><i class="fas fa-chart-bar"></i> Overview</div>
                    <div class="stat-grid">
                        <div class="stat-card accent-blue">
                            <div class="stat-top"><span class="stat-label">Registrations</span><span
                                    class="stat-icon"><i class="fas fa-users"></i></span></div>
                            <span class="stat-value">{{ $totalRegistrations }}</span>
                            <span class="stat-sub"><span class="dot green"></span>{{ $paidRegistrations }} paid
                                &nbsp;<span class="dot amber"></span>{{ $pendingRegistrations }} pending</span>
                        </div>
                        <div class="stat-card accent-orange">
                            <div class="stat-top"><span class="stat-label">Cash payments</span><span
                                    class="stat-icon"><i class="fas fa-money-bill-wave"></i></span></div>
                            <span class="stat-value">{{ $cashRegistrations }}</span>
                            <span class="stat-sub">Rs {{ number_format($cashAmount) }} expected in cash</span>
                        </div>
                        <div class="stat-card accent-purple">
                            <div class="stat-top"><span class="stat-label">QR payments</span><span
                                    class="stat-icon"><i class="fas fa-qrcode"></i></span></div>
                            <span class="stat-value">{{ $qrRegistrations }}</span>
                            <span class="stat-sub">Rs {{ number_format($qrAmount) }} via QR / UPI</span>
                        </div>
                        <div class="stat-card accent-green">
                            <div class="stat-top"><span class="stat-label">Expected collection</span><span
                                    class="stat-icon"><i class="fas fa-indian-rupee-sign"></i></span></div>
                            <span class="stat-value">Rs {{ number_format($totalCollection) }}</span>
                            <span class="stat-sub">Rs {{ number_format($collectedAmount) }} received
                                ({{ $collectedPct }}%)</span>
                            <div class="mini-progress"><span style="width: {{ $collectedPct }}%"></span></div>
                        </div>
                    </div>

                    <!-- Jersey stats -->
                    <div class="stat-section-title"><i class="fas fa-shirt"></i> Jerseys</div>
                    <div class="stat-grid">
                        <div class="stat-card jersey highlight">
                            <div class="stat-top"><span class="stat-label">Total jerseys</span><span
                                    class="stat-icon"><i class="fas fa-shirt"></i></span></div>
                            <span class="stat-value">{{ $totalJerseys }}</span>
                            <span class="stat-sub">All jerseys to print</span>
                        </div>
                        <div class="stat-card jersey">
                            <div class="stat-top"><span class="stat-label">Player jerseys</span><span
                                    class="stat-icon"><i class="fas fa-baseball-bat-ball"></i></span></div>
                            <span class="stat-value">{{ $jerseyCounts['player'] }}</span>
                            <span class="stat-sub">1 included per player</span>
                        </div>
                        <div class="stat-card jersey">
                            <div class="stat-top"><span class="stat-label">Women &amp; kids jerseys</span><span
                                    class="stat-icon"><i class="fas fa-user-group"></i></span></div>
                            <span class="stat-value">{{ $jerseyCounts['women'] + $jerseyCounts['kids'] }}</span>
                            <span class="stat-sub">{{ $jerseyCounts['women'] }} women &middot; {{ $jerseyCounts['kids'] }}
                                kids</span>
                        </div>
                        <div class="stat-card jersey">
                            <div class="stat-top"><span class="stat-label">Additional jerseys</span><span
                                    class="stat-icon"><i class="fas fa-plus"></i></span></div>
                            <span class="stat-value">{{ $jerseyCounts['additional'] }}</span>
                            <span class="stat-sub">Rs {{ number_format($jerseyCounts['additional'] * 250) }} extra</span>
                        </div>
                    </div>
                    <!-- Table Card -->
                    <div class="table-card">
                        <div class="table-toolbar">
                            <div>
                                <h2>All registrations</h2><small class="text-white-50">Payment status is verified and updated by the admin.</small>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="example" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Profile Image</th>
                                        <th>Reservation Code</th>
                                        <th>Full Name</th>
                                        <th>Flat No</th>
                                        <th>Wing</th>
                                        <th>Contact No</th>
                                        <th>Email</th>
                                        <th>Team Category</th>
                                        <th>Player Roles</th>
                                        <th>T-Shirt Size</th>
                                        <th>Jersey No.</th>
                                        <th>Jersey Name</th>
                                        <th>Women</th>
                                        <th>Kids</th>
                                        <th>Additional Jerseys</th>
                                        <th>Food Coupons</th>
                                        <th>Total Amount</th>
                                        <th>Payment Method</th>
                                        <th>Owner</th>
                                        <th>Agreement</th>
                                        <th>Payment Status</th>
                                        <th>Sponsor PDF</th>
                                        <th>Payment Proof</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($registrations as $registration)
                                        @php
                                            $rowData = $registration->only(['customer_code', 'full_name', 'house_number', 'wing', 'contact_number', 'email', 'team_category', 'player_roles', 'tshirt_size', 'jersey_number', 'jersey_name', 'is_owner', 'agreement', 'payment', 'payment_method', 'food_coupon_quantity', 'women_details', 'kids_details', 'additional_jerseys', 'registration_fee', 'total_amount']);
                                            $hasPhoto = $registration->profile_image && !str_contains($registration->profile_image, 'http');
                                            $rowData['photo_url'] = $hasPhoto ? asset($registration->profile_image) : Avatar::create($registration->full_name)->toBase64();
                                            $rowData['proof_url'] = $registration->payment_screenshot ? asset($registration->payment_screenshot) : null;
                                            $rowData['sponsor_pdf_url'] = $registration->sponsor_pdf ? asset($registration->sponsor_pdf) : null;
                                            $rowData['registered_at'] = optional($registration->created_at)->format('d M Y, h:i A');
                                            $isDone = strtolower((string) $registration->payment) === 'done';
                                            $food = $registration->foodCoupons();
                                            $rowData['food_label'] = $food['label'];
                                        @endphp
                                        <tr data-id="{{ $registration->id }}" data-registration="{{ json_encode($rowData) }}">
                                            <td>
                                                @if (!$hasPhoto)
                                                    <img src="{{ Avatar::create($registration->full_name)->toBase64() }}"
                                                        alt="Profile Image" width="50">
                                                @else
                                                    <img src="{{ asset($registration->profile_image) }}"
                                                        alt="Profile Image" width="50" height="50"
                                                        style="border-radius: 50%;">
                                                @endif
                                            </td>
                                            <td>{{ $registration->customer_code }}</td>
                                            <td>{{ $registration->full_name }}</td>
                                            <td>{{ $registration->house_number }}</td>
                                            <td>{{ $registration->wing }}</td>
                                            <td>{{ $registration->contact_number }}</td>
                                            <td>{{ $registration->email }}</td>
                                            <td>{{ $registration->team_category }}</td>
                                            <td>{{ $registration->player_roles }}</td>
                                            <td>{{ $registration->tshirt_size }}</td>
                                            <td>{{ $registration->jersey_number }}</td>
                                            <td>{{ $registration->jersey_name }}</td>
                                            <td>
                                                @forelse (($registration->women_details ?? []) as $woman)
                                                    {{ $woman['name'] ?? '-' }} ({{ $woman['jersey_size'] ?? '-' }},
                                                    #{{ $woman['jersey_number'] ?? '-' }})@if (!$loop->last)
                                                        ,
                                                    @endif
                                                @empty —
                                                @endforelse
                                            </td>
                                            <td>
                                                @forelse (($registration->kids_details ?? []) as $kid)
                                                    {{ $kid['name'] ?? '-' }} ({{ $kid['age'] ?? '-' }} yrs,
                                                    {{ $kid['jersey_size'] ?? '-' }},
                                                    #{{ $kid['jersey_number'] ?? '-' }})@if (!$loop->last)
                                                        ,
                                                    @endif
                                                @empty —
                                                @endforelse
                                            </td>
                                            <td>
                                                @forelse (($registration->additional_jerseys ?? []) as $jersey)
                                                    {{ $jersey['jersey_name'] ?? '-' }}
                                                    ({{ $jersey['jersey_size'] ?? '-' }},
                                                    #{{ $jersey['jersey_number'] ?? '-' }})@if (!$loop->last)
                                                        ,
                                                    @endif
                                                @empty —
                                                @endforelse
                                            </td>
                                            <td style="white-space: nowrap;" data-order="{{ $food['total'] }}"
                                                title="1 included + {{ $food['additional'] }} additional{{ $food['guests'] ? ' + ' . $food['guests'] . ' for women / kids' : '' }}">
                                                {{ $food['label'] }}</td>
                                            <td>Rs {{ number_format($registration->total_amount ?? 1000) }}</td>
                                            <td><span
                                                    class="payment-badge {{ ($registration->payment_method ?? 'qr') === 'cash' ? 'cash' : 'qr' }}"><i
                                                        class="fas {{ ($registration->payment_method ?? 'qr') === 'cash' ? 'fa-money-bill-wave' : 'fa-qrcode' }}"></i>{{ strtoupper($registration->payment_method ?? 'qr') }}</span>
                                            </td>
                                            <td>{{ $registration->is_owner ? 'Yes' : 'No' }}</td>
                                            <td>{{ $registration->agreement ? 'Yes' : 'No' }}</td>
                                            <td data-order="{{ $isDone ? 1 : 0 }}">
                                                <button type="button"
                                                    class="status-badge status-btn {{ $isDone ? 'done' : 'pending' }}"
                                                    title="Click to change payment status">
                                                    <i class="fas {{ $isDone ? 'fa-circle-check' : 'fa-clock' }}"></i>
                                                    {{ $isDone ? 'Done' : 'Pending' }}
                                                    <i class="fas fa-chevron-down caret"></i>
                                                </button>
                                            </td>
                                            <td>
                                                @if ($registration->sponsor_pdf)
                                                    <a href="{{ asset($registration->sponsor_pdf) }}"
                                                        target="_blank">View PDF</a>
                                                @else
                                                    No PDF
                                                @endif
                                            </td>
                                            <td>
                                                @if ($registration->payment_screenshot)
                                                    <a href="{{ asset($registration->payment_screenshot) }}"
                                                        target="_blank">View Proof</a>
                                                @else
                                                    No Proof
                                                @endif
                                            </td>
                                            <td>
                                                <div class="action-group">
                                                    <button type="button" class="action-btn view view-btn"
                                                        title="View details"><i class="fas fa-eye"></i></button>
                                                    <button type="button" class="action-btn edit edit-btn"
                                                        title="Edit player"><i class="fas fa-pen"></i></button>
                                                    <button type="button" class="action-btn delete delete-btn"
                                                        data-id="{{ $registration->id }}" title="Delete"><i
                                                            class="fas fa-trash"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for updating details -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content edit-modal">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Player <span id="editCode"
                                class="badge bg-warning text-dark ms-2"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="editErrors" class="alert alert-danger d-none"></div>
                        <form id="editForm" novalidate>
                            <h6 class="edit-section">Player details</h6>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label">Full name</label>
                                    <input type="text" class="form-control" id="e_full_name" maxlength="255"></div>
                                <div class="col-md-3"><label class="form-label">Flat no</label>
                                    <input type="text" class="form-control" id="e_house_number" maxlength="255"></div>
                                <div class="col-md-3"><label class="form-label">Wing</label>
                                    <select class="form-select" id="e_wing">
                                        @foreach (['A', 'B', 'C', 'D', 'E'] as $w)
                                            <option value="{{ $w }}">{{ $w }}</option>
                                        @endforeach
                                    </select></div>
                                <div class="col-md-4"><label class="form-label">Contact no</label>
                                    <input type="text" class="form-control" id="e_contact_number" maxlength="10"
                                        inputmode="numeric"></div>
                                <div class="col-md-5"><label class="form-label">Email</label>
                                    <input type="email" class="form-control" id="e_email"></div>
                                <div class="col-md-3"><label class="form-label">Team category</label>
                                    <select class="form-select" id="e_team_category">
                                        @foreach (['Men', 'Women', 'Kids'] as $c)
                                            <option value="{{ $c }}">{{ $c }}</option>
                                        @endforeach
                                    </select></div>
                                <div class="col-md-4"><label class="form-label">Player role</label>
                                    <select class="form-select" id="e_player_roles">
                                        @foreach (['Batsman', 'Bowler', 'All-rounder', 'Wicket-keeper'] as $role)
                                            <option value="{{ $role }}">{{ $role }}</option>
                                        @endforeach
                                    </select></div>
                                <div class="col-md-3"><label class="form-label">Jersey name</label>
                                    <input type="text" class="form-control text-uppercase" id="e_jersey_name"
                                        maxlength="15"></div>
                                <div class="col-md-2"><label class="form-label">Jersey no</label>
                                    <input type="text" class="form-control" id="e_jersey_number" maxlength="3"
                                        inputmode="numeric"></div>
                                <div class="col-md-3"><label class="form-label">T-shirt size</label>
                                    <select class="form-select size-select" id="e_tshirt_size"></select></div>
                                <div class="col-md-3"><label class="form-label">Food coupons bought <small
                                            class="text-muted">(incl. 1 free)</small></label>
                                    <input type="number" class="form-control" id="e_food_coupon_quantity" min="1"
                                        max="10">
                                    <small class="text-muted d-block mt-1">Hand out: <strong
                                            id="e_food_label"></strong></small></div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" id="e_is_owner">
                                        <label class="form-check-label" for="e_is_owner">Team owner</label>
                                    </div>
                                </div>
                            </div>

                            <h6 class="edit-section">Women participants <button type="button"
                                    class="btn btn-sm btn-outline-primary add-row" data-list="women"><i
                                        class="fas fa-plus"></i> Add</button></h6>
                            <div id="list-women" class="row-list"></div>

                            <h6 class="edit-section">Kids participants <button type="button"
                                    class="btn btn-sm btn-outline-primary add-row" data-list="kids"><i
                                        class="fas fa-plus"></i> Add</button></h6>
                            <div id="list-kids" class="row-list"></div>

                            <h6 class="edit-section">Additional jerseys <button type="button"
                                    class="btn btn-sm btn-outline-primary add-row" data-list="jerseys"><i
                                        class="fas fa-plus"></i> Add</button></h6>
                            <div id="list-jerseys" class="row-list"></div>

                            <h6 class="edit-section">Payment</h6>
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4"><label class="form-label">Payment method</label>
                                    <select class="form-select" id="e_payment_method">
                                        <option value="qr">QR / UPI</option>
                                        <option value="cash">Cash</option>
                                    </select></div>
                                <div class="col-md-4 ms-auto">
                                    <div class="total-box">Total: <strong id="e_total">Rs 0</strong></div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="saveChanges">Save changes</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal: view player details -->
        <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content view-modal">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewModalLabel">Player Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="viewBody"></div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-warning" id="viewToEdit"><i class="fas fa-pen"></i> Edit
                            player</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal: change payment status -->
        <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content edit-modal">
                    <div class="modal-header">
                        <h5 class="modal-title" id="statusModalLabel">Payment Status <span id="statusCode"
                                class="badge bg-warning text-dark ms-2"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-3"><strong id="statusName"></strong> &middot; <span id="statusAmount"></span>
                            &middot; <span id="statusMethod"></span></p>
                        <div class="status-choice">
                            <input type="radio" name="status_choice" id="statusPending" value="pending">
                            <label for="statusPending"><i class="fas fa-clock"></i> Pending</label>
                            <input type="radio" name="status_choice" id="statusDone" value="done">
                            <label for="statusDone"><i class="fas fa-circle-check"></i> Done</label>
                        </div>
                        <div id="statusEmailNote" class="alert alert-info small mt-3 mb-0 d-none">
                            <i class="fas fa-envelope"></i> Marking as <strong>Done</strong> will send the final
                            confirmation email to the player.
                        </div>
                        <div id="statusError" class="alert alert-danger small mt-3 mb-0 d-none"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="saveStatus">Update status</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.6/js/dataTables.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous">
    </script>
    <script>
        new DataTable('#example', {
            pageLength: 5,
        });


        let currentId = null;
        let currentFee = 1000;
        const SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];

        function esc(v) {
            return $('<div>').text(v ?? '').html();
        }

        function sizeOptions(selected) {
            return SIZES.map(s => `<option value="${s}" ${s === selected ? 'selected' : ''}>${s}</option>`).join('');
        }

        // One editable row of the women / kids / additional-jersey lists
        function rowHtml(type, d = {}) {
            const name = type === 'jerseys' ? '' :
                `<div class="col-md-4"><input type="text" class="form-control form-control-sm" data-f="name" placeholder="Name" value="${esc(d.name)}"></div>`;
            const age = type === 'kids' ?
                `<div class="col-md-1"><input type="number" class="form-control form-control-sm" data-f="age" placeholder="Age" min="1" max="18" value="${esc(d.age)}"></div>` : '';
            return `<div class="row g-2 align-items-center list-row mb-2" data-type="${type}">
                ${name}${age}
                <div class="col"><input type="text" class="form-control form-control-sm text-uppercase" data-f="jersey_name" placeholder="Jersey name" maxlength="15" value="${esc(d.jersey_name)}"></div>
                <div class="col-md-2"><input type="text" class="form-control form-control-sm" data-f="jersey_number" placeholder="No." maxlength="3" value="${esc(d.jersey_number)}"></div>
                <div class="col-md-2"><select class="form-select form-select-sm" data-f="jersey_size">${sizeOptions(d.jersey_size || 'M')}</select></div>
                <div class="col-auto"><button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Remove"><i class="fas fa-times"></i></button></div>
            </div>`;
        }

        function renderList(type, items) {
            const $list = $('#list-' + type).empty();
            (items || []).forEach(d => $list.append(rowHtml(type, d)));
            toggleEmpty(type);
        }

        function toggleEmpty(type) {
            const $list = $('#list-' + type);
            $list.find('.empty-note').remove();
            if (!$list.find('.list-row').length) $list.append('<div class="empty-note">None</div>');
        }

        function readList(type) {
            return $('#list-' + type + ' .list-row').map(function() {
                const row = {};
                $(this).find('[data-f]').each(function() {
                    row[$(this).data('f')] = $(this).val().trim();
                });
                return row;
            }).get();
        }

        // Live total, same formula as the registration form / server
        function updateTotal() {
            const people = $('#list-women .list-row').length + $('#list-kids .list-row').length;
            const jerseys = $('#list-jerseys .list-row').length;
            const food = Math.max(1, parseInt($('#e_food_coupon_quantity').val(), 10) || 1);
            const total = currentFee + people * 500 + (food - 1) * 250 + jerseys * 250;
            $('#e_total').text('Rs ' + total.toLocaleString('en-IN'));
            // Same wording as Registration::foodCoupons()
            $('#e_food_label').text('1 + ' + (food - 1) + (people ? ' + ' + people + ' (guests)' : '') + ' = ' +
                (food + people) + ' total');
        }

        $('#e_tshirt_size').html(sizeOptions('M'));

        // Handle edit button click: fill the form with the player's current details
        $(document).on('click', '.edit-btn', function() {
            openEdit($(this).closest('tr'));
        });

        function openEdit($row) {
            const r = $row.data('registration') || {};
            currentId = $row.data('id');
            currentFee = parseInt(r.registration_fee, 10) || 1000;

            $('#editCode').text(r.customer_code || '');
            ['full_name', 'house_number', 'wing', 'contact_number', 'email', 'team_category', 'player_roles',
                'tshirt_size', 'jersey_number', 'jersey_name', 'food_coupon_quantity'
            ].forEach(f => $('#e_' + f).val(r[f] ?? ''));
            $('#e_is_owner').prop('checked', !!r.is_owner);
            $('#e_payment_method').val(r.payment_method || 'qr');

            renderList('women', r.women_details);
            renderList('kids', r.kids_details);
            renderList('jerseys', r.additional_jerseys);

            $('#editErrors').addClass('d-none').empty();
            updateTotal();
            $('#saveChanges').prop('disabled', false);
            $('#editModal').modal('show');
        }

        const money = n => 'Rs ' + (parseInt(n, 10) || 0).toLocaleString('en-IN');
        const isDone = p => String(p || '').toLowerCase() === 'done';
        const methodLabel = m => (m === 'cash' ? 'Cash' : 'QR / UPI');

        // ---------- View details ----------
        let viewRow = null;

        $(document).on('click', '.view-btn', function() {
            viewRow = $(this).closest('tr');
            const r = viewRow.data('registration') || {};
            const item = (label, value) =>
                `<div class="view-item"><small>${label}</small><span>${value}</span></div>`;
            const statusBadge = isDone(r.payment) ?
                '<span class="badge bg-success">Done</span>' : '<span class="badge bg-warning text-dark">Pending</span>';

            const people = (title, rows, cols) => {
                if (!rows || !rows.length) return '';
                const head = cols.map(c => `<th>${c[0]}</th>`).join('');
                const body = rows.map(row => '<tr>' + cols.map(c => `<td>${esc(row[c[1]])}</td>`).join('') + '</tr>')
                    .join('');
                return `<h6 class="edit-section">${title} (${rows.length})</h6>
                    <div class="table-responsive"><table class="table table-sm table-bordered view-table mb-0">
                    <thead class="table-light"><tr>${head}</tr></thead><tbody>${body}</tbody></table></div>`;
            };
            const jerseyCols = [['Jersey name', 'jersey_name'], ['No.', 'jersey_number'], ['Size', 'jersey_size']];

            $('#viewBody').html(`
                <div class="view-hero">
                    <img src="${esc(r.photo_url)}" alt="">
                    <div>
                        <h4>${esc(r.full_name)}</h4>
                        <div class="meta"><span class="badge bg-warning text-dark">${esc(r.customer_code)}</span>
                            ${r.registered_at ? '&middot; Registered ' + esc(r.registered_at) : ''}</div>
                    </div>
                </div>

                <h6 class="edit-section">Player details</h6>
                <div class="view-grid">
                    ${item("Player's full name", esc(r.full_name))}
                    ${item('Flat / Wing', esc(r.house_number) + ', Wing ' + esc(r.wing))}
                    ${item('Contact no', `<a href="tel:${esc(r.contact_number)}">${esc(r.contact_number)}</a>`)}
                    ${item('Email', `<a href="mailto:${esc(r.email)}">${esc(r.email)}</a>`)}
                    ${item('Team category', esc(r.team_category))}
                    ${item('Player role', esc(r.player_roles))}
                    ${item('Jersey', esc(r.jersey_name) + ' #' + esc(r.jersey_number))}
                    ${item('T-shirt size', esc(r.tshirt_size))}
                    ${item('Team owner', r.is_owner ? 'Yes' : 'No')}
                    ${item('Agreement', r.agreement ? 'Yes' : 'No')}
                </div>

                ${people('Women participants', r.women_details, [['Name', 'name']].concat(jerseyCols))}
                ${people('Kids participants', r.kids_details, [['Name', 'name'], ['Age', 'age']].concat(jerseyCols))}
                ${people('Additional jerseys', r.additional_jerseys, jerseyCols)}

                <h6 class="edit-section">Payment</h6>
                <div class="view-grid">
                    ${item('Food coupons', esc(r.food_label))}
                    ${item('Total amount', money(r.total_amount))}
                    ${item('Payment method', methodLabel(r.payment_method))}
                    ${item('Payment status', statusBadge)}
                </div>
                ${r.proof_url ? `<div class="mt-3"><small class="text-muted d-block mb-1">Payment proof</small>
                    <a href="${esc(r.proof_url)}" target="_blank"><img class="view-proof" src="${esc(r.proof_url)}" alt="Payment proof"></a></div>` : ''}
                ${r.sponsor_pdf_url ? `<div class="mt-2"><a href="${esc(r.sponsor_pdf_url)}" target="_blank"><i class="fas fa-file-pdf"></i> View sponsor PDF</a></div>` : ''}
            `);
            $('#viewModal').modal('show');
        });

        $('#viewToEdit').on('click', function() {
            if (!viewRow) return;
            $('#viewModal').one('hidden.bs.modal', () => openEdit(viewRow)).modal('hide');
        });

        // ---------- Quick payment status change ----------
        let statusRowId = null;
        let statusOriginal = 'pending';

        $(document).on('click', '.status-btn', function() {
            const $row = $(this).closest('tr');
            const r = $row.data('registration') || {};
            statusRowId = $row.data('id');
            statusOriginal = isDone(r.payment) ? 'done' : 'pending';

            $('#statusCode').text(r.customer_code || '');
            $('#statusName').text(r.full_name || '');
            $('#statusAmount').text(money(r.total_amount));
            $('#statusMethod').text(methodLabel(r.payment_method));
            $('input[name="status_choice"][value="' + statusOriginal + '"]').prop('checked', true);
            $('#statusError').addClass('d-none').empty();
            $('#statusEmailNote').addClass('d-none');
            $('#statusModal').modal('show');
        });

        $('input[name="status_choice"]').on('change', function() {
            $('#statusEmailNote').toggleClass('d-none', !(this.value === 'done' && statusOriginal !== 'done'));
        });

        $('#saveStatus').on('click', function() {
            const choice = $('input[name="status_choice"]:checked').val();
            if (!statusRowId || !choice) return;
            if (choice === statusOriginal) {
                $('#statusModal').modal('hide');
                return;
            }

            const $btn = $(this).prop('disabled', true).text('Updating...');
            $.ajax({
                url: '{{ url('/vshpl/update-registration') }}/' + statusRowId,
                type: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify({
                    payment: choice
                }),
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                success: function(response) {
                    if (response.success) {
                        $('#statusModal').modal('hide');
                        location.reload();
                    } else {
                        $('#statusError').removeClass('d-none').text(response.message || 'Could not update status');
                    }
                },
                error: function(xhr) {
                    const res = xhr.responseJSON || {};
                    $('#statusError').removeClass('d-none').text(res.errors ? Object.values(res.errors).flat().join(' ') :
                        (res.message || 'Could not update status'));
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Update status');
                }
            });
        });

        $(document).on('click', '.add-row', function() {
            const type = $(this).data('list');
            $('#list-' + type).find('.empty-note').remove();
            $('#list-' + type).append(rowHtml(type));
            updateTotal();
        });

        $(document).on('click', '.remove-row', function() {
            const type = $(this).closest('.list-row').data('type');
            $(this).closest('.list-row').remove();
            toggleEmpty(type);
            updateTotal();
        });

        $('#e_food_coupon_quantity').on('input', updateTotal);

        // Handle delete button click
        $(document).on('click', '.delete-btn', function() {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this registration?')) {
                $.ajax({
                    url: '{{ url('/vshpl/delete') }}/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload(); // Reload to show updated data
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error deleting registration');
                    }
                });
            }
        });

        // Handle save button click
        $('#saveChanges').on('click', function() {
            if (!currentId) return;

            const payload = {
                full_name: $('#e_full_name').val().trim(),
                house_number: $('#e_house_number').val().trim(),
                wing: $('#e_wing').val(),
                contact_number: $('#e_contact_number').val().trim(),
                email: $('#e_email').val().trim(),
                team_category: $('#e_team_category').val(),
                player_roles: $('#e_player_roles').val(),
                tshirt_size: $('#e_tshirt_size').val(),
                jersey_number: $('#e_jersey_number').val().trim(),
                jersey_name: $('#e_jersey_name').val().trim(),
                is_owner: $('#e_is_owner').is(':checked'),
                food_coupon_quantity: parseInt($('#e_food_coupon_quantity').val(), 10) || 1,
                women_details: readList('women'),
                kids_details: readList('kids'),
                additional_jerseys: readList('jerseys'),
                payment_method: $('#e_payment_method').val(),
            };

            const $btn = $(this).prop('disabled', true).text('Saving...');
            $('#editErrors').addClass('d-none').empty();

            $.ajax({
                url: '{{ url('/vshpl/update-registration') }}/' + currentId,
                type: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify(payload),
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                success: function(response) {
                    if (response.success) {
                        $('#editModal').modal('hide');
                        location.reload(); // Reload to show updated data
                    } else {
                        $('#editErrors').removeClass('d-none').text(response.message || 'Error updating registration');
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON || {};
                    const list = response.errors ? Object.values(response.errors).flat() : [response.message ||
                        'Error updating registration'
                    ];
                    // Make nested field names readable, e.g. "women_details.0.name" -> "Women #1 name"
                    const pretty = list.map(m => m.replace(/(women_details|kids_details|additional_jerseys)\.(\d+)\.(\w+)/g,
                        (_, l, i, f) => ({
                            women_details: 'Women',
                            kids_details: 'Kid',
                            additional_jerseys: 'Additional jersey'
                        } [l]) + ' #' + (+i + 1) + ' ' + f.replace(/_/g, ' ')));
                    $('#editErrors').removeClass('d-none').html('<ul class="mb-0">' + pretty.map(m => '<li>' + esc(m) +
                        '</li>').join('') + '</ul>');
                    $('#editModal .modal-body').scrollTop(0);
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Save changes');
                }
            });
        });
    </script>
    <div class="site-credit">
        Designed by <a href="https://technofra.com/" target="_blank">Technofra</a>
        <span class="tagline">Web Presence &amp; Branding</span>
    </div>
</body>

</html>
