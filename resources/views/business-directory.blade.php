<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $registration ? 'Edit Business Directory Registration' : 'Business Directory Registration' }} | Veena
        Smart Homes</title>
    <link rel="icon" href="{{ asset('assets/main.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..700;1,9..40,300..700&family=Manrope:wght@500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --brand-teal: #0f6f68;
            --brand-teal-hover: #0b5853;
            --brand-gold: #f5b400;
            --brand-gold-hover: #e0a400;
            --text-light: #ffffff;
            --text-light-muted: rgba(255, 255, 255, 0.82);
            --card-bg: #ffffff;
            --card-text: #111827;
            --card-muted: #6b7280;
            --input-bg: #f3f4f6;
            --input-border: #e5e7eb;
            --input-focus: #0f6f68;
            --required: #dc2626;
            --error: #dc2626;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'DM Sans', sans-serif;
            color: var(--text-light);
            background: #080d14;
            overflow-x: hidden;
        }

        /* Background Video & Dark Gradient Overlay */
        .video-bg {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
            pointer-events: none;
        }

        .video-overlay {
            position: fixed;
            inset: 0;
            z-index: 1;
            background: linear-gradient(90deg,
                    rgba(5, 9, 15, 0.48) 0%,
                    rgba(5, 9, 15, 0.1) 50%,
                    rgba(5, 9, 15, 0.18) 100%);
            pointer-events: none;
        }

        /* Website Header */
        .site-header {
            position: relative;
            z-index: 10;
            width: 100%;
            padding: 16px 40px;
        }

        .header-inner {
            width: 100%;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
        }

        .nav-logo {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.14);
            padding: 4px;
            object-fit: contain;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .nav-brand-title {
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.04em;
            color: #ffffff;
            text-transform: uppercase;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.65);
        }

        .nav-brand-sub {
            font-size: 11px;
            color: var(--text-light-muted);
            letter-spacing: 0.03em;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: var(--brand-gold);
        }

        .nav-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border-radius: 8px;
            background: var(--brand-teal);
            color: #ffffff;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            white-space: nowrap;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .nav-cta:hover {
            background: var(--brand-teal-hover);
            transform: translateY(-1px);
        }

        /* Split Hero Section (Content Left, Open Video Center, Form Right) */
        .hero-main {
            position: relative;
            z-index: 5;
            flex: 1;
            display: flex;
            align-items: center;
            padding: 14px 40px 36px;
        }

        .hero-container {
            width: 100%;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 48px;
        }

        /* Left Content Block */
        .hero-content {
            width: min(100%, 620px);
        }

        .hero-title {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(38px, 4.4vw, 60px);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.025em;
            color: #ffffff;
            text-shadow: 0 4px 18px rgba(0, 0, 0, 0.7);
            margin-bottom: 18px;
        }

        .hero-title .highlight {
            color: var(--brand-gold);
            display: inline-block;
        }

        .hero-subtitle {
            font-size: clamp(15px, 1.3vw, 17px);
            line-height: 1.6;
            color: var(--text-light-muted);
            max-width: 540px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.75);
        }

        .hero-highlights {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(6px);
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
        }

        .hero-pill-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--brand-gold);
        }

        /* Right Side White Form Card */
        .registration-card {
            width: min(100%, 800px);
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.15);
            /* -webkit-backdrop-filter: blur(14px); */
            /* backdrop-filter: blur(14px); */
            border: 1px solid rgba(255, 255, 255, 0.45);
            color: var(--card-text);
            border-radius: 16px;
            padding: 22px 22px 20px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.5);
        }

        .card-header {
            text-align: center;
            margin-bottom: 14px;
        }

        .card-title {
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.01em;
        }

        .card-sub {
            font-size: 12.5px;
            font-weight: 600;
            color: #1f2937;
            margin-top: 2px;
        }

        /* Notices */
        .notice {
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .notice-success {
            color: #065f46;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
        }

        .notice-error {
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        /* Form Grid inside White Card */
        .fields-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .field {
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .field-full {
            grid-column: 1 / -1;
        }

        label,
        .legend-label {
            display: block;
            margin-bottom: 3px;
            color: #374151;
            font-size: 11.5px;
            font-weight: 600;
        }

        .required {
            color: var(--required);
        }

        .optional-tag {
            color: #9ca3af;
            font-weight: 400;
            font-size: 11px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="url"],
        select,
        textarea {
            width: 100%;
            height: 38px;
            padding: 8px 11px;
            border: 1px solid var(--input-border);
            border-radius: 8px;
            background: var(--input-bg);
            color: #111827;
            font: 500 13px 'DM Sans', sans-serif;
            transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }

        input::placeholder,
        textarea::placeholder {
            color: #6b7280;
            font-weight: 400;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            background: #ffffff;
            border-color: var(--input-focus);
            box-shadow: 0 0 0 3px rgba(15, 111, 104, 0.14);
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%234b5563' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 11px;
            padding-right: 30px;
        }

        textarea {
            height: 54px;
            min-height: 54px;
            resize: vertical;
            line-height: 1.4;
        }

        /* Compact File Upload */
        .file-upload-box {
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 10px;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            background: var(--input-bg);
            cursor: pointer;
            transition: border-color 0.2s ease, background 0.2s ease;
            overflow: hidden;
        }

        .file-upload-box:hover {
            border-color: var(--brand-teal);
            background: #eef6f5;
        }

        .file-upload-box input[type="file"] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .file-upload-icon {
            font-size: 14px;
            flex-shrink: 0;
        }

        .file-upload-text {
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .file-preview-strip {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 4px;
            padding: 4px 8px;
            border-radius: 6px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            font-size: 11px;
            color: #166534;
        }

        .preview-thumb {
            width: 24px;
            height: 24px;
            border-radius: 4px;
            object-fit: cover;
        }

        /* Pill Checkboxes (Interested In) */
        .choice-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }

        .choice-item {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 7px 6px;
            border-radius: 7px;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            color: #374151;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
            text-align: center;
        }

        .choice-item:hover {
            border-color: var(--brand-teal);
        }

        .choice-item input[type="checkbox"] {
            width: 13px;
            height: 13px;
            accent-color: var(--brand-teal);
            cursor: pointer;
            margin: 0;
        }

        .choice-item:has(input:checked) {
            background: #e6f4f2;
            border-color: var(--brand-teal);
            color: #0b5853;
        }

        .field-error {
            display: block;
            margin-top: 3px;
            color: var(--error);
            font-size: 11px;
            font-weight: 600;
        }

        /* Action Buttons */
        .form-actions {
            margin-top: 14px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .btn-submit {
            width: 100%;
            height: 42px;
            border: 0;
            border-radius: 8px;
            background: var(--brand-teal);
            color: #ffffff;
            font: 700 13.5px 'DM Sans', sans-serif;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .btn-submit:hover {
            background: var(--brand-teal-hover);
            transform: translateY(-1px);
        }

        .or-divider {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #9ca3af;
            font-size: 11.5px;
            font-weight: 600;
        }

        .or-divider::before,
        .or-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        .btn-whatsapp {
            width: 100%;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 14px;
            border-radius: 8px;
            background: var(--brand-gold);
            color: #111827;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .btn-whatsapp:hover {
            background: var(--brand-gold-hover);
            transform: translateY(-1px);
        }

        .btn-whatsapp svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.9;
            flex-shrink: 0;
        }

        .btn-cancel {
            text-align: center;
            color: #4b5563;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            padding: 4px 0;
        }

        .btn-cancel:hover {
            color: var(--brand-teal);
            text-decoration: underline;
        }

        /* Website Footer */
        .site-footer {
            position: relative;
            z-index: 10;
            width: 100%;
            padding: 16px 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(5, 9, 15, 0.55);
            backdrop-filter: blur(8px);
        }

        .footer-inner {
            width: 100%;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px 24px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.8);
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 14px;
        }

        .footer-links a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
        }

        .footer-links a:hover {
            color: var(--brand-gold);
        }

        .site-credit {
            font-size: 12px;
            color: #1f2a44;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid rgba(255, 255, 255, 0.95);
            padding: 5px 11px;
            border-radius: 10px;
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
            margin-top: 3px;
            padding-top: 3px;
            border-top: 1px solid rgba(0, 51, 102, 0.22);
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            background: linear-gradient(90deg, #036 0%, #00d0ff 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Responsive */
        @media (max-width: 980px) {
            .hero-container {
                flex-direction: column;
                align-items: stretch;
                gap: 28px;
            }

            .hero-content {
                width: 100%;
            }

            .registration-card {
                width: min(100%, 540px);
                margin: 0 auto;
            }
        }

        @media (max-width: 640px) {
            .site-header {
                padding: 12px 16px;
            }

            .header-inner {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            .nav-brand {
                gap: 10px;
            }

            .nav-logo {
                width: 38px;
                height: 38px;
            }

            .nav-brand-title {
                font-size: 15px;
                white-space: nowrap;
            }

            .nav-brand-sub {
                font-size: 11px;
                white-space: nowrap;
            }

            .nav-links {
                justify-content: space-between;
                gap: 12px;
                padding-top: 10px;
                border-top: 1px solid rgba(255, 255, 255, 0.18);
            }

            .nav-link {
                font-size: 13.5px;
                text-shadow: 0 1px 4px rgba(0, 0, 0, 0.6);
            }

            .nav-cta {
                padding: 8px 14px;
                font-size: 13px;
            }

            .nav-link.hide-sm {
                display: none;
            }

            .hero-main {
                padding: 12px 16px 32px;
            }

            .fields-grid {
                grid-template-columns: 1fr;
            }

            .choice-list {
                grid-template-columns: 1fr;
            }

            .footer-inner {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <!-- Background Video -->
    <video class="video-bg" autoplay muted loop playsinline poster="{{ asset('assets/banner.png') }}">
        <source src="{{ asset('assets/business_directory_bg.mp4') }}" type="video/mp4">
    </video>
    <div class="video-overlay" aria-hidden="true"></div>

    <!-- Existing Website Header -->
    <header class="site-header">
        <div class="header-inner">
            <a href="{{ url('/') }}" class="nav-brand">
                <img src="{{ asset('assets/main.png') }}" alt="Veena Smart Homes" class="nav-logo">
                <div>
                    <div class="nav-brand-title">VEENA SMART HOMES</div>
                    <div class="nav-brand-sub">Resident Business Directory</div>
                </div>
            </a>

            <nav class="nav-links" aria-label="Website Navigation">
                <a href="{{ url('/') }}" class="nav-link hide-sm">Home</a>
                <a href="{{ route('event.page') }}" class="nav-link">Events &amp; Festivals</a>
                <a href="https://chat.whatsapp.com/GxxkxfrZU1c8YCsdrBAp4K" target="_blank" rel="noopener noreferrer"
                    class="nav-cta">Join Community</a>
            </nav>
        </div>
    </header>

    <!-- Main Split Hero: Content Left + Form Right -->
    <main class="hero-main">
        <div class="hero-container">
            <!-- Content on Left Side -->
            <section class="hero-content" aria-labelledby="hero-heading">
                <h1 class="hero-title" id="hero-heading">
                    Veena Smart Homes<br>
                    <span class="highlight">Business Directory</span><br>
                    for VSH Members.
                </h1>
                <p class="hero-subtitle">
                    Connect, collaborate, and grow with fellow residents of Veena Smart Homes.
                    Register your business, services, or trade to unlock trusted neighborhood
                    referrals and community visibility in one place.
                </p>

                <div class="hero-highlights">
                    <span class="hero-pill"><span class="hero-pill-dot"></span> Resident Networking</span>
                    <span class="hero-pill"><span class="hero-pill-dot"></span> Trusted Referrals</span>
                    <span class="hero-pill"><span class="hero-pill-dot"></span> Local Collaboration</span>
                </div>
            </section>

            <!-- Compact White Form Card on Right Side -->
            <section class="registration-card" aria-labelledby="form-title">
                <div class="card-header">
                    <h2 class="card-title" id="form-title">
                        {{ $registration ? 'Edit Business Registration' : 'Register Your Business' }}
                    </h2>
                    <p class="card-sub">VSH Resident Business Directory</p>
                </div>

                <form id="businessForm"
                    action="{{ $registration ? route('business-directory.update', $registration) : route('business-directory.store') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($registration)
                        @method('PUT')
                    @endif

                    @if (session('success'))
                        <div class="notice notice-success" role="status">
                            ✓ {{ session('success') }}
                        </div>
                    @endif

                    @if (isset($errors) && $errors->any())
                        <div class="notice notice-error" role="alert">
                            ⚠ Please review the highlighted fields below and try again.
                        </div>
                    @endif

                    <div class="fields-grid">
                        <div class="field">
                            <label for="full_name">Full Name <span class="required">*</span></label>
                            <input id="full_name" name="full_name" type="text"
                                value="{{ old('full_name', $registration?->full_name) }}" placeholder="Full Name *"
                                autocomplete="name" required>
                            @error('full_name')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="mobile_number">Mobile Number <span class="required">*</span></label>
                            <input id="mobile_number" name="mobile_number" type="tel"
                                value="{{ old('mobile_number', $registration?->mobile_number) }}"
                                placeholder="Mobile Number *" autocomplete="tel" required>
                            @error('mobile_number')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="wing">Wing <span class="required">*</span></label>
                            <select id="wing" name="wing" required>
                                <option value="">Select Wing *</option>
                                @foreach (['A', 'B', 'C', 'D', 'E'] as $wing)
                                    <option value="{{ $wing }}" @selected(old('wing', $registration?->wing) === $wing)>Wing
                                        {{ $wing }}</option>
                                @endforeach
                            </select>
                            @error('wing')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="flat_number">Flat Number <span class="required">*</span></label>
                            <input id="flat_number" name="flat_number" type="text"
                                value="{{ old('flat_number', $registration?->flat_number) }}"
                                placeholder="e.g. 502 *" autocomplete="address-line2" required>
                            @error('flat_number')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field field-full">
                            <label for="email_address">Email Address <span class="required">*</span></label>
                            <input id="email_address" name="email_address" type="email"
                                value="{{ old('email_address', $registration?->email_address) }}"
                                placeholder="Email Address *" autocomplete="email" required>
                            @error('email_address')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="company_name">Business Name <span class="required">*</span></label>
                            <input id="company_name" name="company_name" type="text"
                                value="{{ old('company_name', $registration?->company_name) }}"
                                placeholder="Business / Brand Name *" autocomplete="organization" required>
                            @error('company_name')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="business_category">Category <span class="required">*</span></label>
                            <select id="business_category" name="business_category" required>
                                <option value="">Business Category *</option>
                                @php
                                    $categories = [
                                        'IT, Software & Digital Marketing',
                                        'Professional & Financial Services (CA, Legal, Tax, Wealth)',
                                        'Real Estate, Architecture & Interior Design',
                                        'Healthcare, Medical, Clinic & Pharmacy',
                                        'Education, Coaching, Tuition & Training',
                                        'Retail, Grocery & E-commerce',
                                        'Food, Bakery, Sweets & Catering',
                                        'Event Management, Photography & Entertainment',
                                        'Travel, Tours, Transport & Logistics',
                                        'Manufacturing & Industrial Supplies',
                                        'Beauty, Salon, Spa & Personal Care',
                                        'Home Services, Electrical, Plumbing & Maintenance',
                                        'Apparel, Fashion, Boutique & Jewellery',
                                        'Fitness, Yoga, Gym & Sports',
                                        'General Services',
                                        'Both (Products & Services)',
                                        'Other Business',
                                    ];
                                @endphp
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}" @selected(old('business_category', $registration?->business_category) === $cat)>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('business_category')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="gst_number">GST Number <span class="optional-tag">(Optional)</span></label>
                            <input id="gst_number" name="gst_number" type="text" maxlength="30"
                                value="{{ old('gst_number', $registration?->gst_number) }}"
                                placeholder="e.g. 27AAAAA0000A1Z5" style="text-transform: uppercase;">
                            @error('gst_number')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="preferred_contact_method">Preferred Contact <span
                                    class="required">*</span></label>
                            <select id="preferred_contact_method" name="preferred_contact_method" required>
                                <option value="">Preferred Contact *</option>
                                @foreach (['Phone', 'Email', 'WhatsApp'] as $method)
                                    <option value="{{ $method }}" @selected(old('preferred_contact_method', $registration?->preferred_contact_method ?? 'WhatsApp') === $method)>
                                        {{ $method }}
                                    </option>
                                @endforeach
                            </select>
                            @error('preferred_contact_method')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="website_url">Website URL <span class="optional-tag">(Optional)</span></label>
                            <input id="website_url" name="website_url" type="url"
                                value="{{ old('website_url', $registration?->website_url) }}"
                                placeholder="https://example.com">
                            @error('website_url')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="business_profile">Social Profile <span
                                    class="optional-tag">(Optional)</span></label>
                            <input id="business_profile" name="business_profile" type="text"
                                value="{{ old('business_profile', $registration?->business_profile) }}"
                                placeholder="LinkedIn / Instagram handle">
                            @error('business_profile')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="your_image">Your Photo <span class="optional-tag">(Optional)</span></label>
                            <div class="file-upload-box">
                                <span class="file-upload-icon">📷</span>
                                <span class="file-upload-text">Upload Photo</span>
                                <input id="your_image" name="your_image" type="file"
                                    accept="image/png,image/jpeg,image/webp">
                            </div>
                            <div id="your_image_name" class="file-preview-strip" style="display: none;"></div>
                            @if ($registration?->your_image)
                                <div class="file-preview-strip">
                                    <img src="{{ asset($registration->your_image) }}" alt="Your photo"
                                        class="preview-thumb">
                                    <span>Current photo attached</span>
                                </div>
                            @endif
                            @error('your_image')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="business_logo">Business Logo <span
                                    class="optional-tag">(Optional)</span></label>
                            <div class="file-upload-box">
                                <span class="file-upload-icon">🏢</span>
                                <span class="file-upload-text">Upload Logo</span>
                                <input id="business_logo" name="business_logo" type="file"
                                    accept="image/png,image/jpeg,image/svg+xml,image/webp">
                            </div>
                            <div id="business_logo_name" class="file-preview-strip" style="display: none;"></div>
                            @if ($registration?->business_logo)
                                <div class="file-preview-strip">
                                    <img src="{{ asset($registration->business_logo) }}" alt="Business logo"
                                        class="preview-thumb">
                                    <span>Current logo attached</span>
                                </div>
                            @endif
                            @error('business_logo')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field field-full">
                            <label for="short_description">Business Description <span
                                    class="optional-tag">(Optional)</span></label>
                            <textarea id="short_description" name="short_description" maxlength="1000"
                                placeholder="Briefly describe your products or services...">{{ old('short_description', $registration?->short_description) }}</textarea>
                            @error('short_description')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="field field-full">
                            <span class="legend-label">Interested in <span class="required">*</span></span>
                            <div class="choice-list">
                                @foreach (['Networking', 'Referrals', 'Collaboration'] as $interest)
                                    <label class="choice-item">
                                        <input type="checkbox" name="interested_in[]" value="{{ $interest }}"
                                            @checked(in_array($interest, old('interested_in', $registration?->interested_in ?? ['Networking', 'Referrals']), true))>
                                        <span>{{ $interest }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('interested_in')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            {{ $registration ? 'Save Changes ✓' : 'Submit Registration' }}
                        </button>

                        <div class="or-divider">Or</div>

                        <a class="btn-whatsapp" href="https://chat.whatsapp.com/GxxkxfrZU1c8YCsdrBAp4K"
                            target="_blank" rel="noopener noreferrer">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M20.3 11.6a8.3 8.3 0 0 1-12.4 7.2L3.7 20l1.2-4a8.3 8.3 0 1 1 15.4-4.4Z" />
                                <path
                                    d="M9 8.5c.2-.4.4-.4.7-.4h.5c.2 0 .4.1.5.4l.7 1.7c.1.2.1.4 0 .6l-.5.6c-.1.1-.2.3-.1.4.4.7 1 1.3 1.7 1.7.2.1.3 0 .4-.1l.6-.7c.2-.2.4-.2.6-.1l1.7.8c.2.1.3.2.3.4 0 .3-.1.8-.4 1.1-.3.3-.7.5-1.1.5-.6 0-1.5-.3-2.7-1.1-1.4-.9-2.5-2.1-3.1-3.2-.6-.9-.8-1.6-.8-2.1 0-.4.2-.9.5-1.3Z" />
                            </svg>
                            Join the Veena Community / Refer Someone
                        </a>

                        @if ($registration)
                            <a class="btn-cancel" href="{{ route('business-directory.admin') }}">Cancel</a>
                        @endif
                    </div>
                </form>
            </section>
        </div>
    </main>

    <!-- Existing Website Footer -->
    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-links">
                <span>Organized by <strong>Veena Smart Homes</strong></span>
                <span>|</span>
                <a href="mailto:info@veenasmarthomes.com">info@veenasmarthomes.com</a>
                <span>|</span>
                <a href="https://veenasmarthomes.com/" target="_blank"
                    rel="noopener noreferrer">www.veenasmarthomes.com</a>
            </div>
            <div class="site-credit">
                Designed by <a href="https://technofra.com/" target="_blank" rel="noopener noreferrer">Technofra</a>
                <span class="tagline">Web Presence &amp; Branding</span>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function bindFileInput(inputId, stripId) {
                const input = document.getElementById(inputId);
                const strip = document.getElementById(stripId);
                if (!input || !strip) return;

                input.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        strip.style.display = 'flex';
                        strip.innerHTML = '<span>📎 Selected: <strong>' + this.files[0].name +
                            '</strong></span>';
                    }
                });
            }

            bindFileInput('your_image', 'your_image_name');
            bindFileInput('business_logo', 'business_logo_name');

            const form = document.getElementById('businessForm');
            if (form) {
                form.addEventListener('submit', function(event) {
                    const checkboxes = document.querySelectorAll('input[name="interested_in[]"]');
                    const isChecked = Array.from(checkboxes).some(cb => cb.checked);
                    if (!isChecked && checkboxes.length > 0) {
                        event.preventDefault();
                        checkboxes[0].setCustomValidity('Please select at least one networking interest.');
                        checkboxes[0].reportValidity();
                    } else if (checkboxes.length > 0) {
                        checkboxes[0].setCustomValidity('');
                    }
                });
            }
        });
    </script>
</body>

</html>
