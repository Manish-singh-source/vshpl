<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>VSH Cricket Premier League 2.0 | Player Registration</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/cricket/vsh-logo-cricket.png') }}">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <!-- Google Fonts: Bebas Neue (scoreboard headings) + Barlow (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @include('partials.vshpl-form-styles')
</head>

<body>
    <!-- Stadium backdrop -->
    <video class="hero-video" autoplay muted loop playsinline>
        <source src="{{ asset('assets/cricket_video_des.mp4') }}" type="video/mp4">
    </video>
    <div class="stadium-overlay"></div>
    @foreach (['fl-left', 'fl-right'] as $side)
        <svg class="floodlight {{ $side }}" viewBox="0 0 80 230" aria-hidden="true">
            <rect x="37" y="58" width="6" height="172" fill="#1b2438" />
            <path d="M30 230 L40 120 L50 230" fill="none" stroke="#1b2438" stroke-width="3" />
            <rect x="4" y="4" width="72" height="56" rx="5" fill="#1b2438" />
            @foreach ([18, 32, 46] as $cy)
                @foreach ([17, 32, 48, 63] as $cx)
                    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="5.5" fill="#fff6d0" />
                @endforeach
            @endforeach
        </svg>
    @endforeach

    <div class="page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-7">

                    <div class="form-card" id="formCard">
                        <div class="card-head">
                            <i class="fas fa-baseball-bat-ball head-mark left" aria-hidden="true"></i>
                            <i class="fas fa-baseball-bat-ball head-mark right" aria-hidden="true"></i>
                            {{-- <div class="season-tag"><i class="fas fa-baseball-bat-ball"></i> Season 2</div> --}}
                            <div class="brand-heading">
                                <img src="{{ asset('assets/cricket/vsh-logo-cricket.png') }}" class="form-logo" alt="VSH Cricket Premier League">
                                <div class="brand-copy">
                                    <h1>VSH Cricket Premier League <span class="version">2.0</span></h1>
                                </div>
                            </div>

                            <!-- Category selection -->
                            <div class="category-select">
                                <div class="category-head">
                                    <span class="category-title">Select Category <span class="req">*</span></span>
                                    <span class="category-hint">Select all that apply</span>
                                </div>
                                <div class="category-grid">
                                    <label class="category-card">
                                        <input type="checkbox" id="catPlayer" value="player" checked>
                                        <span class="cat-box"><i class="fas fa-check"></i></span>
                                        <span class="cat-text"><small>I want to be</small><strong>A Player</strong></span>
                                    </label>
                                    <label class="category-card">
                                        <input type="checkbox" id="catOwner" value="owner">
                                        <span class="cat-box"><i class="fas fa-check"></i></span>
                                        <span class="cat-text"><small>I want to be</small><strong>A Team Owner</strong></span>
                                    </label>
                                    <label class="category-card">
                                        <input type="checkbox" id="catSponsor" value="sponsor">
                                        <span class="cat-box"><i class="fas fa-check"></i></span>
                                        <span class="cat-text"><small>I want to be</small><strong>A Sponsor</strong></span>
                                    </label>
                                </div>
                            </div>

                            <div class="title-strip"><span class="a">Player</span><span
                                    class="b">Registration</span></div>

                            <div class="ticker" aria-hidden="true">
                                <span class="ticker-label">VSHPL 2.0</span>
                                <div class="ticker-track">
                                    @for ($i = 0; $i < 2; $i++)
                                        <span><i class="fas fa-baseball-bat-ball"></i>Batsman · Bowler · All-rounder ·
                                            Wicket-keeper</span>
                                        <span><i class="fas fa-people-group"></i>Men · Women · Kids</span>
                                        <span><i class="fas fa-shirt"></i>Your name &amp; number on the jersey</span>
                                        <span><i class="fas fa-trophy"></i>Register · Pay · Play</span>
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <div class="card-body-inner">
                            <form action="{{ route('register.registration') }}" method="POST" id="registrationForm"
                                enctype="multipart/form-data" novalidate>
                                @csrf

                                <!-- Progress: the ball travels down the pitch -->
                                <div class="pitch" aria-hidden="true">
                                    <span class="crease c1"></span>
                                    <span class="crease c2"></span>
                                    @foreach (['s1', 's2'] as $s)
                                        <svg class="stumps {{ $s }}" viewBox="0 0 20 44">
                                            <rect x="1.5" y="6" width="3.2" height="38" rx="1"
                                                fill="#fff" />
                                            <rect x="8.4" y="6" width="3.2" height="38" rx="1"
                                                fill="#fff" />
                                            <rect x="15.3" y="6" width="3.2" height="38" rx="1"
                                                fill="#fff" />
                                            <rect x="1" y="2.5" width="8.5" height="2.4" rx="1"
                                                fill="#ffcc00" />
                                            <rect x="10.5" y="2.5" width="8.5" height="2.4" rx="1"
                                                fill="#ffcc00" />
                                        </svg>
                                    @endforeach
                                    <span class="ball-trail" id="stepperFill"></span>
                                    <span class="cricket-ball" id="pitchBall"></span>
                                </div>

                                <ul class="stepper nav" id="registrationTabs" role="tablist">
                                    <li role="presentation">
                                        <button class="step nav-link active" id="basic-tab" data-bs-toggle="tab"
                                            data-bs-target="#basic" type="button" role="tab"
                                            aria-controls="basic" aria-selected="true">
                                            <span class="num"><span>1</span><i class="fas fa-check"></i></span>
                                            <span class="label">Basic Details</span>
                                        </button>
                                    </li>
                                    <li role="presentation">
                                        <button class="step nav-link" id="player-tab" data-bs-toggle="tab"
                                            data-bs-target="#player" type="button" role="tab"
                                            aria-controls="player" aria-selected="false">
                                            <span class="num"><span>2</span><i class="fas fa-check"></i></span>
                                            <span class="label">Player Info</span>
                                        </button>
                                    </li>
                                    <li role="presentation">
                                        <button class="step nav-link" id="extras-tab" data-bs-toggle="tab"
                                            data-bs-target="#extras" type="button" role="tab"
                                            aria-controls="extras" aria-selected="false">
                                            <span class="num"><span>3</span><i class="fas fa-check"></i></span>
                                            <span class="label">Guests &amp; Jerseys</span>
                                        </button>
                                    </li>
                                    <li role="presentation">
                                        <button class="step nav-link" id="declaration-tab" data-bs-toggle="tab"
                                            data-bs-target="#declaration" type="button" role="tab"
                                            aria-controls="declaration" aria-selected="false">
                                            <span class="num"><span>4</span><i class="fas fa-check"></i></span>
                                            <span class="label">Declaration &amp; Pay</span>
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content" id="registrationTabsContent">

                                    <!-- ================= STEP 1: Basic Details ================= -->
                                    <div class="tab-pane fade show active" id="basic" role="tabpanel"
                                        aria-labelledby="basic-tab">
                                        <h2 class="section-title"><span class="over">Over 1</span><span
                                                class="name"><i class="fas fa-id-card"></i> Basic Details</span>
                                        </h2>

                                        <div class="field">
                                            <label class="field-label" for="fullName">Player's Full Name <span
                                                    class="req">*</span></label>
                                            <div class="input-icon">
                                                <i class="fas fa-user"></i>
                                                <input type="text" class="form-control" id="fullName"
                                                    name="full_name" placeholder="e.g. Rohit Sharma"
                                                    autocomplete="name" required>
                                            </div>
                                            <div class="field-error"></div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-sm-6">
                                                <div class="field mb-0">
                                                    <label class="field-label" for="contactNumber">Mobile Number
                                                        <span class="req">*</span></label>
                                                    <div class="input-icon">
                                                        <i class="fas fa-phone"></i>
                                                        <input type="tel" class="form-control" id="contactNumber"
                                                            name="contact_number" placeholder="10-digit number"
                                                            inputmode="numeric" maxlength="10" autocomplete="tel"
                                                            required>
                                                    </div>
                                                    <div class="field-error"></div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="field mb-0">
                                                    <label class="field-label" for="email">Email <span class="req">*</span></label>
                                                    <div class="input-icon">
                                                        <i class="fas fa-envelope"></i>
                                                        <input type="email" class="form-control" id="email"
                                                            name="email" placeholder="you@example.com"
                                                            autocomplete="email" required>
                                                    </div>
                                                    <div class="field-error"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="field mt-3">
                                            <span class="field-label">SELECT Your Wing <span
                                                    class="req">*</span></span>
                                            <div class="chip-group compact wings">
                                                @foreach (['A', 'B', 'C', 'D', 'E'] as $wing)
                                                    <div class="chip">
                                                        <input type="radio" name="wing"
                                                            id="wing{{ $wing }}" value="{{ $wing }}"
                                                            required>
                                                        <label
                                                            for="wing{{ $wing }}">{{ $wing }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="field-error"></div>
                                        </div>

                                        <div class="field">
                                            <label class="field-label" for="houseNumber">Flat / House Number <span
                                                    class="req">*</span></label>
                                            <div class="input-icon">
                                                <i class="fas fa-house"></i>
                                                <input type="text" class="form-control" id="houseNumber"
                                                    name="house_number" placeholder="e.g. 1204" required>
                                            </div>
                                            <div class="field-error"></div>
                                        </div>

                                        <div class="field">
                                            <span class="field-label">Player Photo <span
                                                    class="opt">(optional)</span></span>
                                            <div class="avatar-upload">
                                                <div class="avatar-circle" id="avatarCircle"><i
                                                        class="fas fa-camera"></i></div>
                                                <div>
                                                    <strong id="avatarTitle">Upload your avatar</strong>
                                                    <span>Shown on your player card. JPG or PNG, max 2 MB.</span>
                                                </div>
                                                <input type="file" id="profileImage" name="profile_image"
                                                    accept="image/*" aria-label="Upload your avatar">
                                            </div>
                                        </div>

                                        <div class="step-actions">
                                            <button type="button" class="btn-play" id="nextToPlayer">
                                                Next: Player Info <i class="fas fa-arrow-right"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- ================= STEP 2: Player Info ================= -->
                                    <div class="tab-pane fade" id="player" role="tabpanel"
                                        aria-labelledby="player-tab">
                                        <h2 class="section-title"><span class="over">Over 2</span><span
                                                class="name"><i class="fas fa-baseball-bat-ball"></i> Player
                                                Info</span></h2>

                                        <div class="field">
                                            <span class="field-label">Team Category <span
                                                    class="req">*</span></span>
                                            <div class="chip-group">
                                                <div class="chip">
                                                    <input type="radio" name="team_category" id="men"
                                                        value="Men" required>
                                                    <label for="men"><i class="fas fa-person"></i> Men</label>
                                                </div>
                                            </div>
                                            <small class="hint">Only men can register individually. Add women and
                                                kids below.</small>
                                            <div class="field-error"></div>
                                        </div>

                                        <div class="field">
                                            <span class="field-label">Playing Role <span
                                                    class="req">*</span></span>
                                            <div class="chip-group">
                                                <div class="chip">
                                                    <input type="radio" id="batsman" name="roles"
                                                        value="Batsman" required>
                                                    <label for="batsman"><i class="fas fa-baseball-bat-ball"></i>
                                                        Batsman</label>
                                                </div>
                                                <div class="chip">
                                                    <input type="radio" id="bowler" name="roles"
                                                        value="Bowler" required>
                                                    <label for="bowler"><i class="fas fa-baseball"></i>
                                                        Bowler</label>
                                                </div>
                                                <div class="chip">
                                                    <input type="radio" id="allrounder" name="roles"
                                                        value="All-rounder" required>
                                                    <label for="allrounder"><i class="fas fa-star"></i>
                                                        All-rounder</label>
                                                </div>
                                                <div class="chip">
                                                    <input type="radio" id="wicketkeeper" name="roles"
                                                        value="Wicket-keeper" required>
                                                    <label for="wicketkeeper"><i class="fas fa-mitten"></i>
                                                        Wicket-keeper</label>
                                                </div>
                                            </div>
                                            <div class="field-error"></div>
                                        </div>

                                        <div class="field">
                                            <span class="field-label">Jersey Size <span
                                                    class="req">*</span></span>
                                            <div class="chip-group compact">
                                                @foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size)
                                                    <div class="chip">
                                                        <input type="radio" name="tshirt_size"
                                                            id="size{{ $size }}" value="{{ $size }}"
                                                            required>
                                                        <label
                                                            for="size{{ $size }}">{{ $size }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="field-error"></div>
                                        </div>

                                        <div class="row g-3 align-items-stretch">
                                            <div class="col-md-7">
                                                <div class="field mb-0">
                                                    <label class="field-label" for="jersey-name">Name on Jersey
                                                        <span class="req">*</span></label>
                                                    <div class="input-icon">
                                                        <i class="fas fa-shirt"></i>
                                                        <input type="text" id="jersey-name" name="jersey_name"
                                                            class="form-control" placeholder="e.g. SHARMA"
                                                            maxlength="15" style="text-transform: uppercase;"
                                                            required>
                                                    </div>
                                                    <small class="hint">Max 15 characters. Printed exactly as
                                                        entered,
                                                        in capitals.</small>
                                                    <div class="field-error"></div>
                                                </div>
                                                <div class="field">
                                                    <label class="field-label" for="jersey-number">Jersey Number
                                                        <span class="req">*</span></label>
                                                    <div class="input-icon">
                                                        <i class="fas fa-hashtag"></i>
                                                        <input type="text" id="jersey-number" name="jersey_number"
                                                            class="form-control" placeholder="e.g. 7"
                                                            inputmode="numeric" maxlength="3" required>
                                                    </div>
                                                    <div class="field-error"></div>
                                                </div>
                                               
                                            </div>
                                            <div class="col-md-5">
                                                <div class="jersey-card">
                                                    <div class="tag">Live Jersey Preview</div>
                                                    <svg class="jersey-svg" viewBox="0 0 200 205"
                                                        aria-label="Jersey preview">
                                                        <defs>
                                                            <linearGradient id="jerseyGrad" x1="0"
                                                                y1="0" x2="1" y2="1">
                                                                <stop offset="0" stop-color="#ff5a1f" />
                                                                <stop offset="1" stop-color="#b3123b" />
                                                            </linearGradient>
                                                        </defs>
                                                        <path
                                                            d="M62 18 L84 10 Q100 30 116 10 L138 18 L182 48 L164 84 L146 74 L146 196 L54 196 L54 74 L36 84 L18 48 Z"
                                                            fill="url(#jerseyGrad)" stroke="rgba(255,255,255,.35)"
                                                            stroke-width="2" stroke-linejoin="round" />
                                                        <path d="M84 10 Q100 30 116 10" fill="none"
                                                            stroke="#ffcc00" stroke-width="5" />
                                                        <path d="M18 48 L36 84" stroke="#ffcc00" stroke-width="5" />
                                                        <path d="M182 48 L164 84" stroke="#ffcc00" stroke-width="5" />
                                                        <text id="jerseyNameSvg" x="100" y="76" text-anchor="middle"
                                                            font-size="20">YOUR NAME</text>
                                                        <text id="jerseyNumSvg" x="100" y="160" text-anchor="middle"
                                                            font-size="74">00</text>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="step-actions">
                                            <button type="button" class="btn-ghost" id="prevToBasic">
                                                <i class="fas fa-arrow-left"></i> Back
                                            </button>
                                            <button type="button" class="btn-play" id="nextToExtras">
                                                Next: Guests &amp; Jerseys <i class="fas fa-arrow-right"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="extras" role="tabpanel"
                                        aria-labelledby="extras-tab">
                                        <h2 class="section-title"><span class="over">Over 3</span><span
                                                class="name"><i class="fas fa-users"></i> Guests &amp;
                                                Jerseys</span></h2>
                                        <div class="field">
                                            <div class="check-tile mb-0">
                                                <input type="checkbox" id="womenParticipate">
                                                <label for="womenParticipate">
                                                    <span class="box"><i class="fas fa-check"></i></span>
                                                    <span>Women Will Participate <span class="sub">Add details for
                                                            one woman, then add more if needed.</span></span>
                                                </label>
                                            </div>
                                        </div>
                                        <div id="womenDetails"></div>
                                        <button type="button" class="btn-ghost mb-3" id="addWomanBtn"
                                            style="display:none"><i class="fas fa-plus"></i> Add another
                                            woman</button>
                                        <div class="field">
                                            <div class="check-tile mb-0">
                                                <input type="checkbox" id="kidsParticipate">
                                                <label for="kidsParticipate">
                                                    <span class="box"><i class="fas fa-check"></i></span>
                                                    <span>My Kids Will Participate <span class="sub">Add details for
                                                            one kid, then add more if needed.</span></span>
                                                </label>
                                            </div>
                                        </div>
                                        <div id="kidsDetails"></div>
                                        <button type="button" class="btn-ghost mb-3" id="addKidBtn"
                                            style="display:none"><i class="fas fa-plus"></i> Add another kid</button>
                                        <div class="field">
                                            <label class="field-label" for="additionalJerseyQuantity">Additional
                                                jerseys <span class="opt">(Rs 250 each)</span></label>
                                            <input class="form-control" type="number" id="additionalJerseyQuantity"
                                                name="additional_jersey_quantity" value="0" min="0"
                                                max="20" step="1" inputmode="numeric">
                                        </div>
                                        <div id="additionalJerseyDetails"></div>
                                        <div class="field">
                                            <label class="field-label" for="foodCouponQuantity">Food coupons <span
                                                    class="opt">(Rs 250 each, 1 included)</span></label>
                                            <select class="form-control" id="foodCouponQuantity"
                                                name="food_coupon_quantity">
                                                @for ($i = 1; $i <= 10; $i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="summary-card"
                                            style="margin:16px 0;padding:14px;border-radius:12px;background:rgba(255,255,255,.08)">
                                            Total payable: <strong id="totalAmount">Rs 1,000</strong>
                                            <span class="d-block" style="margin-top:4px">Food coupons: <strong
                                                    id="foodCouponSummary">1 + 0 = 1 total</strong></span><small
                                                class="d-block">Men registration Rs 1,000 includes one jersey and one
                                                food coupon. Each woman/kid adds Rs 250 jersey + Rs 250 food.</small>
                                        </div>
                                        <div class="step-actions"><button type="button" class="btn-ghost"
                                                id="prevToPlayer"><i class="fas fa-arrow-left"></i>
                                                Back</button><button type="button" class="btn-play"
                                                id="nextToDeclaration">Next: Declaration <i
                                                    class="fas fa-arrow-right"></i></button></div>
                                    </div>

                                    <!-- ================= STEP 3: Declaration & Payment ================= -->
                                    <div class="tab-pane fade" id="declaration" role="tabpanel"
                                        aria-labelledby="declaration-tab">
                                        <h2 class="section-title"><span class="over">Over 4</span><span
                                                class="name"><i class="fas fa-file-signature"></i>
                                                Declaration</span></h2>

                                        <div class="terms-note">
                                            <div class="terms-note-title"><i class="fas fa-circle-info"></i> Please
                                                note</div>
                                            <ul>
                                                <li>The registration fee is <strong>non-refundable</strong>.</li>
                                                <li>You may be <strong>assigned to any team</strong> by the organisers.
                                                </li>
                                                <li>You may be <strong>called for practice sessions</strong>.</li>
                                            </ul>
                                        </div>

                                        <div class="field mb-0">
                                            <div class="check-tile mb-0">
                                                <input type="checkbox" id="agreement" name="agreement" required>
                                                <label for="agreement">
                                                    <span class="box"><i class="fas fa-check"></i></span>
                                                    <span>I agree to follow society and tournament rules and accept the
                                                        terms above <span
                                                            class="req"
                                                            style="color: var(--orange)">*</span></span>
                                                </label>
                                            </div>
                                            <div class="field-error"></div>
                                        </div>

                                        <!-- Payment -->
                                        <div class="payment-box">
                                            <h2 class="section-title mb-3"><span class="over"><i
                                                        class="fas fa-qrcode"></i></span><span
                                                    class="name">Registration Payment</span></h2>

                                            <div class="pay-step">
                                                <span class="badge-num">1</span>
                                                <div>
                                                    <strong>Download the QR &amp; pay</strong>
                                                    <span>Scan it or save it and pay with any UPI app.</span>
                                                </div>
                                            </div>
                                            <div class="payment-choice field"><label class="field-label">Payment type
                                                    <span class="req">*</span></label>
                                                <div class="chip-group">
                                                    <div class="chip"><input type="radio" name="payment_method"
                                                            value="qr" id="paymentQr" checked><label
                                                            for="paymentQr">QR / UPI</label></div>
                                                    <div class="chip"><input type="radio" name="payment_method"
                                                            value="cash" id="paymentCash"><label
                                                            for="paymentCash">Cash</label></div>
                                                </div>
                                            </div>
                                            <div id="qrPaymentFields">
                                                <div class="qr-wrap">
                                                    <img src="{{ asset('assets/ganptiqrcode1.jpeg') }}"
                                                        alt="Payment QR code">
                                                    <div class="flex-grow-1 w-100">
                                                        <a href="{{ asset('assets/ganptiqrcode1.jpeg') }}"
                                                            download="vshpl-payment-qr.jpeg" class="btn-play btn-gold"
                                                            id="downloadQrBtn">
                                                            <i class="fas fa-download"></i> Download QR &amp; Pay
                                                        </a>
                                                    </div>
                                                </div>

                                                <div class="pay-step">
                                                    <span class="badge-num">2</span>
                                                    <div>
                                                        <strong>Upload your payment proof</strong>
                                                        <span>Once the payment is successful, upload its screenshot.
                                                            Registration is completed only after the proof is
                                                            uploaded.</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="cashPaymentMessage" class="alert alert-info"
                                                style="display:none">A payment instruction email will be sent to your
                                                registered email address. Please pay Rs <strong
                                                    id="cashAmount">1,000</strong> in cash.</div>
                                            <div class="alert alert-warning py-2">QR payment amount: <strong
                                                    id="qrAmount">Rs 1,000</strong></div>
                                            <div class="field mb-0">
                                                <div class="dropzone" id="paymentDrop">
                                                    <i class="fas fa-receipt"></i>
                                                    <div class="dz-title" id="paymentName">Tap to upload payment
                                                        screenshot <span style="color: var(--orange)">*</span></div>
                                                    <div class="dz-sub">JPG, PNG or WEBP, max 5 MB</div>
                                                    <input type="file" id="paymentScreenshot"
                                                        name="payment_screenshot" accept="image/*" required>
                                                </div>
                                                <img id="paymentPreview" class="payment-preview"
                                                    alt="Payment proof preview">
                                                <div class="field-error"></div>
                                            </div>
                                        </div>

                                        <div id="errorMessages" class="server-errors"></div>

                                        <div class="step-actions">
                                            <button type="button" class="btn-ghost" id="prevToExtras">
                                                <i class="fas fa-arrow-left"></i> Back
                                            </button>
                                        </div>
                                        <button type="button" id="registerBtn" class="btn-play btn-submit mt-3">
                                            <i class="fas fa-trophy"></i> <span>Complete Registration</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- <div class="card-foot">
                                <span>Already registered?</span>
                                <a href="{{ route('edit-player-details') }}">Edit player details <i
                                        class="fas fa-arrow-right"></i></a>
                            </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="thankYouModal" tabindex="-1" aria-labelledby="thankYouModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content squad">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body">
                    <div class="trophy"><i class="fas fa-trophy"></i></div>
                    <h3 id="thankYouModalLabel">You're in the squad!</h3>
                    <p>Payment proof received. Your registration is complete.</p>
                    <div class="ticket">
                        <small>Reservation Code</small>
                        <b id="customerCode"></b>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
        $(document).ready(function() {
            var steps = ['basic', 'player', 'extras', 'declaration'];

            // ---------- Validation rules per step ----------
            var rules = {
                basic: [{
                        sel: '#fullName',
                        test: v => v.trim().length > 1,
                        msg: 'Please enter your full name.'
                    },
                    {
                        sel: '#contactNumber',
                        test: v => /^[0-9]{10}$/.test(v),
                        msg: 'Enter a valid 10-digit mobile number.'
                    },
                    {
                        sel: '#email',
                        test: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),
                        msg: 'Enter a valid email address.'
                    },
                    {
                        group: 'wing',
                        msg: 'Select your wing.'
                    },
                    {
                        sel: '#houseNumber',
                        test: v => v.trim().length > 0,
                        msg: 'Enter your flat / house number.'
                    },
                ],
                player: [{
                        group: 'team_category',
                        msg: 'Pick a team category.'
                    },
                    {
                        group: 'roles',
                        msg: 'Pick your playing role.'
                    },
                    {
                        group: 'tshirt_size',
                        msg: 'Pick your T-shirt size.'
                    },
                    {
                        sel: '#jersey-number',
                        test: v => /^[0-9]{1,3}$/.test(v),
                        msg: 'Jersey number must be 1 to 3 digits.'
                    },
                    {
                        sel: '#jersey-name',
                        test: v => /^[A-Za-z][A-Za-z .'-]*$/.test(v.trim()),
                        msg: 'Use letters, spaces, dots, hyphens or apostrophes only.'
                    },
                ],
                declaration: [{
                        sel: '#agreement',
                        check: true,
                        msg: 'Please accept the society and tournament rules.'
                    },
                    {
                        sel: '#paymentScreenshot',
                        file: true,
                        when: () => $('#paymentQr').is(':checked'),
                        msg: 'Download the QR, complete the payment and upload its screenshot to finish registration.'
                    },
                ],
                extras: []
            };

            function validateStep(step) {
                if (step === 'extras') {
                    var missing = $('#extras :input[required]').filter(function() {
                        return !$(this).val();
                    }).first();
                    if (missing.length) {
                        missing.closest('.field').addClass('invalid').find('.field-error').text(
                            'Please complete this guest or jersey detail.');
                        missing[0].scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        return false;
                    }
                    return true;
                }
                var firstBad = null;
                rules[step].forEach(function(r) {
                    var $el = r.group ? $('input[name="' + r.group + '"]').first() : $(r.sel);
                    var $field = $el.closest('.field');
                    var ok;
                    if (r.when && !r.when()) ok = true;
                    else if (r.group) ok = $('input[name="' + r.group + '"]:checked').length > 0;
                    else if (r.file) ok = $el[0].files.length > 0;
                    else if (r.check) ok = $el.is(':checked');
                    else ok = r.test($el.val() || '');

                    $field.toggleClass('invalid', !ok);
                    if (!ok) {
                        $field.find('.field-error').text(r.msg);
                        if (!firstBad) firstBad = $field;
                    }
                });
                if (firstBad) {
                    firstBad[0].scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    return false;
                }
                return true;
            }

            function showStep(step) {
                bootstrap.Tab.getOrCreateInstance(document.getElementById(step + '-tab')).show();
            }

            // Clear a field's error as soon as it is corrected
            $(document).on('input change', '.field :input', function() {
                $(this).closest('.field').removeClass('invalid');
            });

            // Block moving forward past a step that is not complete
            $('#registrationTabs [data-bs-toggle="tab"]').on('show.bs.tab', function(e) {
                var to = steps.indexOf(e.target.id.replace('-tab', ''));
                var from = steps.indexOf(e.relatedTarget.id.replace('-tab', ''));
                for (var i = from; i < to; i++) {
                    if (!validateStep(steps[i])) {
                        e.preventDefault();
                        return;
                    }
                }
            }).on('shown.bs.tab', function(e) {
                var idx = steps.indexOf(e.target.id.replace('-tab', ''));
                $('#registrationTabs .step').each(function(i) {
                    $(this).toggleClass('done', i < idx);
                });
                // Ball rolls down the pitch, leaving a trail behind it
                $('#stepperFill').css('width', (idx * 33.33) + '%');
                $('#pitchBall').css({
                    left: (16.66 + idx * 33.33) + '%',
                    '--rot': (idx * 540) + 'deg'
                });
                document.getElementById('formCard').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });

            $('#nextToPlayer').on('click', () => showStep('player'));
            $('#prevToBasic').on('click', () => showStep('basic'));
            $('#nextToExtras').on('click', () => showStep('extras'));
            $('#nextToDeclaration').on('click', () => showStep('declaration'));
            $('#prevToPlayer').on('click', () => showStep('player'));
            $('#prevToExtras').on('click', () => showStep('extras'));

            // Enter key must not post the form natively
            $('#registrationForm').on('submit', e => e.preventDefault());

            // ---------- Input helpers ----------
            $('#contactNumber').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
            });

            $('#fullName').on('input', function() {
                this.value = this.value.toLowerCase().replace(/\b\w/g, c => c.toUpperCase());
            });

            function participantFields(type, count, startIndex) {
                startIndex = startIndex || 0;
                var html = '';
                for (var i = 0; i < count; i++) {
                    var index = startIndex + i;
                    var prefix = type + '_details[' + index + ']';
                    html +=
                        '<div class="field" style="padding:12px;border:1px solid rgba(255,255,255,.15);border-radius:10px;margin-bottom:12px"><strong>' +
                        (type === 'women' ? 'Woman ' : 'Kid ') + (index + 1) +
                        '</strong><div class="row g-2 mt-1">' +
                        '<div class="col-md-6"><input class="form-control" name="' + prefix +
                        '[name]" placeholder="Name" required></div>' +
                        (type === 'kids' ?
                            '<div class="col-md-3"><input class="form-control" type="number" name="' + prefix +
                            '[age]" min="1" max="18" placeholder="Age" required></div>' : '') +
                        '<div class="col-md-3"><select class="form-control" name="' + prefix +
                        '[jersey_size]" required><option value="">Jersey Size</option><option>XS</option><option>S</option><option>M</option><option>L</option><option>XL</option><option>XXL</option></select></div>' +
                        '<div class="col-md-6"><input class="form-control" name="' + prefix +
                        '[jersey_name]" maxlength="15" placeholder="Jersey Name" style="text-transform:uppercase" required></div>' +
                        '<div class="col-md-3"><input class="form-control" name="' + prefix +
                        '[jersey_number]" maxlength="3" inputmode="numeric" placeholder="Jersey Number" required></div></div></div>';
                }
                return html;
            }

            function additionalJerseyFields(count) {
                var html = '';
                for (var i = 0; i < count; i++) {
                    var prefix = 'additional_jerseys[' + i + ']';
                    html +=
                        '<div class="field" style="padding:12px;border:1px solid rgba(255,255,255,.15);border-radius:10px;margin-bottom:12px"><strong>Additional Jersey ' +
                        (i + 1) +
                        '</strong><div class="row g-2 mt-1"><div class="col-md-4"><select class="form-control" name="' +
                        prefix +
                        '[jersey_size]" required><option value="">Jersey Size</option><option>XS</option><option>S</option><option>M</option><option>L</option><option>XL</option><option>XXL</option></select></div><div class="col-md-5"><input class="form-control" name="' +
                        prefix +
                        '[jersey_name]" maxlength="15" placeholder="Jersey Name" style="text-transform:uppercase" required></div><div class="col-md-3"><input class="form-control" name="' +
                        prefix + '[jersey_number]" maxlength="3" placeholder="Jersey Number" required></div></div></div>';
                }
                return html;
            }
            var womenCount = 0;
            var kidsCount = 0;

            function updateExtras(renderKids, renderWomen, renderAdditionalJerseys) {
                if (renderWomen) $('#womenDetails').html(participantFields('women', womenCount));
                if (renderKids) $('#kidsDetails').html(participantFields('kids', kidsCount));
                if (renderAdditionalJerseys) $('#additionalJerseyDetails').html(additionalJerseyFields(+$(
                    '#additionalJerseyQuantity').val()));
                $('#addWomanBtn').toggle(womenCount > 0);
                $('#addKidBtn').toggle(kidsCount > 0);
                var total = 1000 + (womenCount + kidsCount) * 500 + (+$('#foodCouponQuantity').val() - 1) * 250 + (+
                    $('#additionalJerseyQuantity').val() * 250);
                $('#totalAmount, #cashAmount, #qrAmount').text('Rs ' + total.toLocaleString('en-IN'));
                var extraFood = +$('#foodCouponQuantity').val() - 1;
                var guests = womenCount + kidsCount;
                $('#foodCouponSummary').text('1 + ' + extraFood + (guests ? ' + ' + guests + ' (guests)' : '') +
                    ' = ' + (1 + extraFood + guests) + ' total');
            }
            $('#additionalJerseyQuantity').on('change', function() {
                updateExtras(false, false, true);
            });
            $('#foodCouponQuantity').on('change', function() {
                updateExtras(false, false, false);
            });
            $('#womenParticipate').on('change', function() {
                womenCount = this.checked ? 1 : 0;
                updateExtras(false, true, false);
            });
            $('#addWomanBtn').on('click', function() {
                if (womenCount >= 20) return;
                $('#womenDetails').append(participantFields('women', 1, womenCount));
                womenCount++;
                updateExtras(false, false, false);
            });
            $('#kidsParticipate').on('change', function() {
                kidsCount = this.checked ? 1 : 0;
                updateExtras(true);
            });
            $('#addKidBtn').on('click', function() {
                if (kidsCount >= 20) return;
                $('#kidsDetails').append(participantFields('kids', 1, kidsCount));
                kidsCount++;
                updateExtras(false);
            });
            updateExtras();

            $('input[name="payment_method"]').on('change', function() {
                var qr = $('#paymentQr').is(':checked');
                $('#qrPaymentFields').toggle(qr);
                $('#cashPaymentMessage').toggle(!qr);
                $('#paymentScreenshot').prop('required', qr);
                $('#paymentScreenshot').closest('.field').toggle(qr);
            });

            // Live jersey preview
            function updateJersey() {
                var name = ($('#jersey-name').val() || '').trim().toUpperCase() || 'YOUR NAME';
                var num = $('#jersey-number').val() || '00';
                $('#jerseyNameSvg').text(name).attr('font-size', Math.max(12, Math.min(20, Math.floor(
                    200 / name.length))));
                $('#jerseyNumSvg').text(num);
            }
            $('#jersey-number').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);
                updateJersey();
            });
            $('#jersey-name').on('input', updateJersey);

            // Avatar preview
            $('#profileImage').on('change', function() {
                var file = this.files[0];
                if (file) {
                    $('#avatarCircle').html($('<img>', {
                        src: URL.createObjectURL(file),
                        alt: 'Avatar preview'
                    }));
                    $('#avatarTitle').text(file.name);
                } else {
                    $('#avatarCircle').html('<i class="fas fa-camera"></i>');
                    $('#avatarTitle').text('Upload your avatar');
                }
            });

            // Payment proof preview
            $('#paymentScreenshot').on('change', function() {
                var file = this.files[0];
                $('#paymentDrop').toggleClass('has-file', !!file);
                if (file) {
                    $('#paymentName').text(file.name);
                    $('#paymentPreview').attr('src', URL.createObjectURL(file)).show();
                    $('#errorMessages').hide();
                } else {
                    $('#paymentName').html(
                        'Tap to upload payment screenshot <span style="color: var(--orange)">*</span>');
                    $('#paymentPreview').hide().attr('src', '');
                }
            });

            function resetForm() {
                $('#registrationForm')[0].reset();
                $('#avatarCircle').html('<i class="fas fa-camera"></i>');
                $('#avatarTitle').text('Upload your avatar');
                $('#catPlayer').prop('checked', true);
                $('#catOwner, #catSponsor').prop('checked', false);
                $('#paymentDrop').removeClass('has-file');
                $('#paymentName').html(
                    'Tap to upload payment screenshot <span style="color: var(--orange)">*</span>');
                $('#paymentPreview').hide().attr('src', '');
                womenCount = 0;
                kidsCount = 0;
                $('#womenParticipate').prop('checked', false);
                $('#womenDetails').empty();
                $('#addWomanBtn').hide();
                $('#kidsParticipate').prop('checked', false);
                $('#kidsDetails').empty();
                $('#addKidBtn').hide();
                $('.field').removeClass('invalid');
                updateJersey();
                updateExtras();
                showStep('basic');
            }

            // ---------- Submit ----------
            $('#registerBtn').on('click', function(e) {
                e.preventDefault();

                for (var i = 0; i < steps.length; i++) {
                    var current = steps[i];
                    if (!validateStep(current)) {
                        if (!$('#' + current).hasClass('active')) {
                            showStep(current);
                            setTimeout(() => validateStep(current), 400);
                        }
                        return;
                    }
                }

                var $btn = $(this);
                $btn.prop('disabled', true).find('span').text('Submitting...');

                var formData = new FormData($('#registrationForm')[0]);
                formData.set('player_roles', $('input[name="roles"]:checked').val() || '');
                formData.set('agreement', $('#agreement').is(':checked') ? 1 : 0);
                formData.set('sponsor', $('#catSponsor').is(':checked') ? 1 : 0);
                formData.set('is_owner', $('#catOwner').is(':checked') ? 1 : 0);

                $.ajax({
                    url: '{{ route('register.registration') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        $('#errorMessages').hide();
                        if (data.success) {
                            resetForm();
                            $('#customerCode').text(data.customer_code);
                            new bootstrap.Modal($('#thankYouModal')[0]).show();
                        }
                    },
                    error: function(err) {
                        var html = 'Something went wrong. Please try again.';
                        if (err.responseJSON && err.responseJSON.message && !err.responseJSON.errors) {
                            html = err.responseJSON.message;
                        } else if (err.status == 422 && err.responseJSON && err.responseJSON.errors) {
                            html = Object.values(err.responseJSON.errors).map(m => m.join(
                                '<br>')).join(
                                '<br>');
                        }
                        $('#errorMessages').html(html).show();
                    },
                    complete: function() {
                        $btn.prop('disabled', false).find('span').text('Complete Registration');
                    }
                });
            });

            // Explicitly close the success modal as well as Bootstrap's
            // data-api, so the enlarged close control remains reliable.
            $('#thankYouModal .btn-close').on('click', function() {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('thankYouModal')).hide();
            });
        });
    </script>
    <div class="site-credit">
        Designed by <a href="https://technofra.com/" target="_blank">Technofra</a>
        <span class="tagline">Web Presence &amp; Branding</span>
    </div>
</body>

</html>
