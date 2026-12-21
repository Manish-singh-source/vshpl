{{-- Shared styles of the VSHPL admin pages (men's dashboard + women / kids admin) --}}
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
