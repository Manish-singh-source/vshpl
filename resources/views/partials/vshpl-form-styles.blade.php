    <style>
        :root {
            --bg: #060a13;
            --panel: rgba(9, 14, 27, 0.82);
            --panel-2: rgba(3, 10, 7, 0.55);
            --line: rgba(255, 255, 255, 0.12);
            --text: #f4f6fb;
            --muted: #9aa6bf;
            --gold: #ffcc00;
            --orange: #ff5a1f;
            --turf: #1fd17a;
            --danger: #ff4d6d;
            --grad: linear-gradient(100deg, #ff5a1f 0%, #ff9a1f 55%, #ffcc00 100%);
            --display: 'Bebas Neue', 'Barlow', sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Barlow', 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            overflow-x: hidden;
        }

        /* ---------- Stadium backdrop ---------- */
        .hero-video {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
            pointer-events: none;
        }

        .stadium-overlay {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background:
                radial-gradient(ellipse 60% 45% at 12% -5%, rgba(255, 236, 170, 0.22), transparent 70%),
                radial-gradient(ellipse 60% 45% at 88% -5%, rgba(255, 236, 170, 0.22), transparent 70%),
                linear-gradient(180deg, rgba(6, 10, 19, 0.55) 0%, rgba(6, 10, 19, 0.82) 55%, rgba(6, 10, 19, 0.96) 100%);
        }

        .page {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            padding: 1.25rem 0 4.5rem;
        }

        /* ---------- Top bar ---------- */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .form-logo {
            display: block;
            width: 104px;
            height: auto;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.5));
        }

        .brand-heading {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            text-align: left;
        }

        .brand-copy {
            min-width: 0;
        }

        .live-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 999px;
            background: rgba(31, 209, 122, 0.12);
            border: 1px solid rgba(31, 209, 122, 0.45);
            color: #b8ffd9;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .live-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--turf);
            box-shadow: 0 0 0 0 rgba(31, 209, 122, 0.7);
            animation: pulse 1.6s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(31, 209, 122, 0.7);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(31, 209, 122, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(31, 209, 122, 0);
            }
        }

        /* ---------- Form card: scoreboard frame ---------- */
        .form-card {
            position: relative;
            background: #07101d;
            border: 2px solid rgba(255, 204, 0, 0.35);
            border-radius: 22px;
            box-shadow: 0 0 0 6px rgba(7, 16, 29, 0.75), 0 30px 80px rgba(0, 0, 0, 0.6);
            overflow: hidden;
        }

        /* ---------- Broadcast-style header ---------- */
        .card-head {
            position: relative;
            padding: 1.7rem 2rem 0;
            text-align: center;
            background:
                radial-gradient(ellipse 70% 90% at 50% 0%, rgba(255, 140, 31, 0.28), transparent 70%),
                linear-gradient(180deg, #101b31, #07101d);
            overflow: hidden;
        }

        .head-mark {
            position: absolute;
            top: 50%;
            font-size: 7rem;
            color: rgba(255, 255, 255, 0.04);
            pointer-events: none;
        }

        .head-mark.left {
            left: -1.5rem;
            transform: translateY(-50%) rotate(-25deg);
        }

        .head-mark.right {
            right: -1.5rem;
            transform: translateY(-50%) rotate(25deg) scaleX(-1);
        }

        .card-head h1 {
            position: relative;
            font-family: var(--display);
            font-size: clamp(2rem, 6.2vw, 3.1rem);
            line-height: 0.95;
            letter-spacing: 1.5px;
            margin: 0;
            color: #fff;
            text-shadow: 0 6px 24px rgba(0, 0, 0, 0.6);
        }

        .card-head h1 .version {
            background: var(--grad);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            padding-left: 4px;
        }

        /* Skewed TV-graphic strip under the title */
        .title-strip {
            display: inline-flex;
            margin-top: 0.9rem;
            transform: skewX(-14deg);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.45);
        }

        .title-strip span {
            padding: 0.3rem 1.1rem;
            font-family: var(--display);
            font-size: 1.25rem;
            letter-spacing: 2px;
        }

        .title-strip .a {
            background: var(--grad);
            color: #111;
        }

        .title-strip .b {
            background: #fff;
            color: #0b1222;
        }

        /* ---------- Category selection ---------- */
        .category-select {
            position: relative;
            margin: 1.2rem auto 0;
            text-align: left;
        }

        .category-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 0.6rem;
        }

        .category-title {
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #fff;
        }

        .category-title .req {
            color: var(--orange);
        }

        .category-hint {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.6rem;
        }

        .category-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.85rem 0.9rem;
            border-radius: 10px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.04);
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
            margin: 0;
        }

        .category-card:hover {
            border-color: rgba(255, 204, 0, 0.5);
        }

        .category-card input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .category-card .cat-box {
            flex-shrink: 0;
            display: grid;
            place-items: center;
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 2px solid rgba(255, 255, 255, 0.55);
            font-size: 0.65rem;
            color: transparent;
            transition: all 0.2s;
        }

        .category-card .cat-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .category-card .cat-text small {
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #c9d1e3;
        }

        .category-card .cat-text strong {
            font-size: 0.85rem;
            font-weight: 800;
            text-transform: uppercase;
            color: #fff;
        }

        .category-card:has(input:checked) {
            border-color: var(--gold);
            background: rgba(255, 204, 0, 0.08);
        }

        .category-card input:checked+.cat-box {
            background: var(--gold);
            border-color: var(--gold);
            color: #111;
        }

        .category-card input:checked~.cat-text strong {
            color: var(--gold);
        }

        .category-card input:focus-visible+.cat-box {
            outline: 2px solid var(--gold);
            outline-offset: 2px;
        }

        /* ---------- Declaration terms note ---------- */
        .terms-note {
            margin-bottom: 1rem;
            padding: 0.9rem 1.1rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 204, 0, 0.45);
            border-left: 4px solid var(--gold);
            background: rgba(255, 204, 0, 0.07);
        }

        .terms-note-title {
            font-weight: 800;
            font-size: 0.78rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 0.45rem;
        }

        .terms-note-title i {
            margin-right: 4px;
        }

        .terms-note ul {
            margin: 0;
            padding-left: 1.1rem;
            color: #e6ebf5;
            font-size: 0.9rem;
        }

        .terms-note li+li {
            margin-top: 0.25rem;
        }

        .terms-note strong {
            color: #fff;
        }

        /* Scrolling match ticker */
        .ticker {
            display: flex;
            margin: 1.4rem -2rem 0;
            background: #0b1426;
            border-top: 2px solid var(--gold);
            overflow: hidden;
            white-space: nowrap;
        }

        .ticker .ticker-label {
            flex-shrink: 0;
            position: relative;
            z-index: 1;
            background: var(--orange);
            color: #fff;
            font-family: var(--display);
            font-size: 1.05rem;
            letter-spacing: 1.5px;
            padding: 0.35rem 0.9rem;
            box-shadow: 8px 0 14px rgba(0, 0, 0, 0.5);
        }

        .ticker-track {
            display: inline-flex;
            align-items: center;
            gap: 2.5rem;
            padding-left: 2rem;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #dfe5f2;
            animation: ticker 30s linear infinite;
        }

        .ticker-track i {
            color: var(--gold);
            margin-right: 6px;
        }

        @keyframes ticker {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        /* ---------- Body: mown cricket outfield ---------- */
        .card-body-inner {
            position: relative;
            padding: 1.9rem 2rem 2rem;
            background:
                linear-gradient(180deg, rgba(4, 12, 8, 0.5), rgba(4, 12, 8, 0.78)),
                repeating-linear-gradient(90deg, #14562f 0 70px, #104a28 70px 140px);
        }

        /* Boundary marking */
        .card-body-inner::before {
            content: '';
            position: absolute;
            inset: 10px;
            border: 2px solid rgba(255, 255, 255, 0.09);
            border-radius: 16px;
            pointer-events: none;
        }

        /* ---------- Progress: ball travelling down the pitch ---------- */
        .pitch {
            position: relative;
            height: 34px;
            margin: 0 0 0.75rem;
            border-radius: 6px;
            background:
                repeating-linear-gradient(90deg, rgba(0, 0, 0, 0.04) 0 3px, transparent 3px 9px),
                linear-gradient(180deg, #dcc38b, #c3a468);
            box-shadow: inset 0 0 0 2px rgba(0, 0, 0, 0.08), 0 6px 16px rgba(0, 0, 0, 0.4);
        }

        .crease {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 3px;
            background: rgba(255, 255, 255, 0.95);
        }

        .crease.c1 {
            left: 16.66%;
        }

        .crease.c2 {
            left: 83.33%;
        }

        .stumps {
            position: absolute;
            top: 50%;
            transform: translate(-50%, -62%);
            width: 18px;
            height: 42px;
            filter: drop-shadow(0 3px 3px rgba(0, 0, 0, 0.4));
        }

        .stumps.s1 {
            left: 7%;
        }

        .stumps.s2 {
            left: 93%;
        }

        .ball-trail {
            position: absolute;
            top: 50%;
            left: 16.66%;
            width: 0;
            height: 4px;
            margin-top: -2px;
            border-radius: 4px;
            background: linear-gradient(90deg, rgba(200, 16, 46, 0), rgba(200, 16, 46, 0.7));
            transition: width 0.6s ease;
        }

        .cricket-ball {
            --rot: 0deg;
            position: absolute;
            top: 50%;
            left: 16.66%;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 30%, #ff7a6b, #c8102e 55%, #6e0918);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.45);
            transform: translate(-50%, -50%) rotate(var(--rot));
            transition: left 0.6s cubic-bezier(0.5, 1.35, 0.5, 1), transform 0.6s ease;
            z-index: 2;
        }

        .cricket-ball::before {
            content: '';
            position: absolute;
            top: 1px;
            bottom: 1px;
            left: 50%;
            width: 7px;
            transform: translateX(-50%);
            border-left: 1.5px dotted rgba(255, 255, 255, 0.9);
            border-right: 1.5px dotted rgba(255, 255, 255, 0.9);
        }

        .stepper {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0 0 1.9rem;
            border: 0;
        }

        .stepper li {
            flex: 1;
            text-align: center;
        }

        .stepper .step {
            background: none;
            border: 0;
            padding: 0;
            color: #b9c6bf;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            font-size: 0.76rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            cursor: pointer;
        }

        .stepper .step .num {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-family: var(--display);
            font-size: 1.1rem;
            background: #0b1426;
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: #b9c6bf;
            transition: all 0.3s ease;
        }

        .stepper .step.active {
            color: #fff;
        }

        .stepper .step.active .num {
            background: var(--grad);
            border-color: transparent;
            color: #111;
            box-shadow: 0 0 0 4px rgba(255, 140, 31, 0.25);
        }

        .stepper .step.done .num {
            background: var(--turf);
            border-color: transparent;
            color: #04210f;
        }

        .stepper .step.done .num span {
            display: none;
        }

        .stepper .step .num i {
            display: none;
        }

        .stepper .step.done .num i {
            display: inline;
        }

        /* ---------- Section titles: TV lower-third ---------- */
        .section-title {
            display: flex;
            width: fit-content;
            margin: 0 0 1.3rem 6px;
            font-family: var(--display);
            font-size: 1.35rem;
            font-weight: 400;
            letter-spacing: 1.2px;
            transform: skewX(-12deg);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.35);
        }

        .section-title>span {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0.28rem 0.95rem;
        }

        .section-title .over {
            background: var(--grad);
            color: #111;
        }

        .section-title .name {
            background: rgba(255, 255, 255, 0.96);
            color: #0b1222;
        }

        .section-title .name i {
            color: var(--orange);
            font-size: 0.95rem;
        }

        /* ---------- Stadium floodlights ---------- */
        .floodlight {
            position: fixed;
            top: 14px;
            width: 86px;
            z-index: 1;
            pointer-events: none;
            opacity: 0.9;
            filter: drop-shadow(0 0 22px rgba(255, 240, 190, 0.55));
        }

        .floodlight.fl-left {
            left: 2.5%;
        }

        .floodlight.fl-right {
            right: 2.5%;
        }

        @media (max-width: 991px) {
            .floodlight {
                display: none;
            }
        }

        .field {
            margin-bottom: 1.15rem;
        }

        .field-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: #d3e2d9;
            margin-bottom: 0.45rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.6);
        }

        .field-label .req {
            color: var(--orange);
        }

        .field-label .opt {
            color: rgba(154, 166, 191, 0.6);
            text-transform: none;
            letter-spacing: 0;
            font-weight: 500;
        }

        .input-icon {
            position: relative;
        }

        .input-icon>i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 0.95rem;
            pointer-events: none;
            transition: color 0.2s;
        }

        .form-card .form-control {
            background: var(--panel-2);
            border: 1.5px solid var(--line);
            border-radius: 12px;
            color: #fff;
            padding: 0.8rem 1rem;
            font-size: 1rem;
            font-weight: 500;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }

        .input-icon .form-control {
            padding-left: 2.7rem;
        }

        .form-card .form-control::placeholder {
            color: rgba(154, 166, 191, 0.65);
        }

        .form-card .form-control:focus {
            background: rgba(255, 255, 255, 0.07);
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(255, 204, 0, 0.14);
            color: #fff;
        }

        /* Guests & Jerseys uses native selects; keep both the closed control and
           the opened option list readable on the dark form card. */
        #extras select.form-control {
            background-color: #182735;
            color: #ffffff;
            color-scheme: dark;
            border-color: rgba(255, 255, 255, 0.22);
            cursor: pointer;
        }

        #extras select.form-control option {
            background-color: #182735;
            color: #ffffff;
        }

        #extras select.form-control:focus {
            background-color: #1d3040;
            color: #ffffff;
            border-color: var(--gold);
        }

        .input-icon:focus-within>i {
            color: var(--gold);
        }

        .hint {
            display: block;
            margin-top: 0.4rem;
            font-size: 0.8rem;
            color: var(--muted);
        }

        .field-error {
            display: none;
            margin-top: 0.4rem;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--danger);
        }

        .field-error::before {
            content: '\f06a';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-right: 6px;
        }

        .field.invalid .field-error {
            display: block;
        }

        .field.invalid .form-control,
        .field.invalid .chip label,
        .field.invalid .dropzone,
        .field.invalid .check-tile label {
            border-color: rgba(255, 77, 109, 0.75);
        }

        .field.invalid {
            animation: shake 0.35s;
        }

        @keyframes shake {

            20%,
            60% {
                transform: translateX(-4px);
            }

            40%,
            80% {
                transform: translateX(4px);
            }
        }

        /* ---------- Choice chips (radio tiles) ---------- */
        .chip-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
            gap: 10px;
        }

        .chip-group.compact {
            grid-template-columns: repeat(auto-fit, minmax(54px, 1fr));
        }

        .chip {
            position: relative;
        }

        .chip input {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            margin: 0;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }

        .chip label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 100%;
            padding: 0.85rem 0.5rem;
            border: 1.5px solid var(--line);
            border-radius: 14px;
            background: var(--panel-2);
            color: #dfe5f2;
            font-weight: 700;
            font-size: 0.92rem;
            text-align: center;
            transition: all 0.2s ease;
        }

        .chip-group.compact .chip label {
            padding: 0.7rem 0.25rem;
            font-family: var(--display);
            font-size: 1.35rem;
            letter-spacing: 1px;
            font-weight: 400;
        }

        .chip label i {
            font-size: 1.35rem;
            color: var(--muted);
            transition: color 0.2s, transform 0.2s;
        }

        .chip:hover label {
            border-color: rgba(255, 204, 0, 0.45);
            background: rgba(255, 255, 255, 0.07);
        }

        .chip input:checked+label {
            border-color: var(--gold);
            background: linear-gradient(160deg, rgba(255, 90, 31, 0.28), rgba(255, 204, 0, 0.12));
            color: #fff;
            box-shadow: 0 0 0 3px rgba(255, 204, 0, 0.13), 0 10px 22px rgba(255, 90, 31, 0.2);
        }

        .chip input:checked+label i {
            color: var(--gold);
            transform: scale(1.12);
        }

        .chip input:focus-visible+label {
            outline: 2px solid var(--gold);
            outline-offset: 2px;
        }

        /* ---------- Avatar upload ---------- */
        .avatar-upload {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.85rem;
            border: 1.5px dashed var(--line);
            border-radius: 14px;
            background: var(--panel-2);
            position: relative;
        }

        .avatar-upload input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
        }

        .avatar-circle {
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: linear-gradient(160deg, #1b2640, #0d1426);
            border: 2px solid var(--gold);
            color: var(--gold);
            font-size: 1.4rem;
            overflow: hidden;
        }

        .avatar-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-upload strong {
            display: block;
            font-weight: 700;
        }

        .avatar-upload span {
            font-size: 0.82rem;
            color: var(--muted);
        }

        .avatar-upload:hover {
            border-color: rgba(255, 204, 0, 0.5);
        }

        /* ---------- Jersey preview ---------- */
        .jersey-card {
            height: 100%;
            min-height: 230px;
            border-radius: 18px;
            border: 1px solid var(--line);
            background:
                radial-gradient(circle at 50% 30%, rgba(255, 204, 0, 0.12), transparent 60%),
                repeating-linear-gradient(90deg, rgba(31, 209, 122, 0.06) 0 18px, rgba(31, 209, 122, 0.02) 18px 36px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .jersey-card .tag {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 0.4rem;
        }

        .jersey-svg {
            width: 100%;
            max-width: 190px;
            filter: drop-shadow(0 14px 22px rgba(0, 0, 0, 0.5));
        }

        .jersey-svg text {
            font-family: 'Bebas Neue', sans-serif;
            fill: #fff;
            letter-spacing: 1px;
        }

        /* ---------- Check tiles ---------- */
        .check-tile {
            position: relative;
            margin-bottom: 0.7rem;
        }

        .check-tile input {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
        }

        .check-tile label {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.85rem 1rem;
            border: 1.5px solid var(--line);
            border-radius: 14px;
            background: var(--panel-2);
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .check-tile .box {
            width: 24px;
            height: 24px;
            flex-shrink: 0;
            border-radius: 7px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            display: grid;
            place-items: center;
            color: transparent;
            font-size: 0.75rem;
            transition: all 0.2s;
        }

        .check-tile .sub {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--muted);
        }

        .check-tile input:checked+label {
            border-color: var(--turf);
            background: rgba(31, 209, 122, 0.08);
        }

        .check-tile input:checked+label .box {
            background: var(--turf);
            border-color: var(--turf);
            color: #04210f;
        }

        .check-tile input:focus-visible+label {
            outline: 2px solid var(--gold);
            outline-offset: 2px;
        }

        /* ---------- Payment ---------- */
        .payment-box {
            border-radius: 18px;
            border: 1px solid rgba(255, 204, 0, 0.35);
            background: linear-gradient(160deg, rgba(255, 204, 0, 0.08), rgba(255, 90, 31, 0.05));
            padding: 1.25rem;
            margin: 1.4rem 0 0.5rem;
        }

        .pay-step {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin-bottom: 0.9rem;
        }

        .pay-step .badge-num {
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--gold);
            color: #111;
            display: grid;
            place-items: center;
            font-family: var(--display);
            font-size: 1.15rem;
        }

        .pay-step strong {
            display: block;
            font-size: 1rem;
        }

        .pay-step span {
            color: var(--muted);
            font-size: 0.86rem;
        }

        .qr-wrap {
            display: flex;
            gap: 1rem;
            align-items: center;
            margin-bottom: 1.4rem;
        }

        .qr-wrap img {
            width: 150px;
            border-radius: 12px;
            background: #fff;
            padding: 6px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.4);
        }

        .dropzone {
            position: relative;
            border: 2px dashed rgba(255, 255, 255, 0.22);
            border-radius: 14px;
            padding: 1.2rem;
            text-align: center;
            background: rgba(0, 0, 0, 0.2);
            transition: all 0.2s;
        }

        .dropzone:hover,
        .dropzone.has-file {
            border-color: var(--turf);
            background: rgba(31, 209, 122, 0.06);
        }

        .dropzone input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
        }

        .dropzone i {
            font-size: 1.6rem;
            color: var(--gold);
            margin-bottom: 0.35rem;
        }

        .dropzone .dz-title {
            font-weight: 700;
        }

        .dropzone .dz-sub {
            font-size: 0.8rem;
            color: var(--muted);
        }

        .payment-preview {
            display: none;
            margin: 0.8rem auto 0;
            max-width: 150px;
            max-height: 210px;
            border-radius: 10px;
            border: 2px solid var(--turf);
        }

        /* ---------- Buttons ---------- */
        .btn-play,
        .btn-ghost {
            font-family: var(--display);
            font-size: 1.3rem;
            letter-spacing: 1.5px;
            border: 0;
            padding: 0.7rem 1.6rem;
            clip-path: polygon(12px 0, 100% 0, calc(100% - 12px) 100%, 0 100%);
            transition: transform 0.15s ease, filter 0.2s ease, box-shadow 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-play {
            background: var(--grad);
            color: #111;
        }

        .btn-play:hover {
            filter: brightness(1.08);
            transform: translateY(-2px);
            color: #111;
        }

        .btn-play:disabled {
            filter: grayscale(0.4) brightness(0.8);
            transform: none;
            cursor: progress;
        }

        .btn-ghost {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
        }

        .btn-gold {
            width: 100%;
            margin-top: 0.75rem;
            font-size: 1.15rem;
        }

        .btn-submit {
            width: 100%;
            font-size: 1.6rem;
            padding: 0.85rem 1.6rem;
        }

        .step-actions {
            display: flex;
            gap: 12px;
            justify-content: space-between;
            margin-top: 1.5rem;
        }

        .step-actions .btn-play {
            margin-left: auto;
        }

        .server-errors {
            display: none;
            border-radius: 12px;
            border: 1px solid rgba(255, 77, 109, 0.5);
            background: rgba(255, 77, 109, 0.12);
            color: #ffd0d9;
            padding: 0.8rem 1rem;
            margin-top: 1rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .card-foot {
            border-top: 1px solid var(--line);
            padding: 1.1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            background: rgba(0, 0, 0, 0.25);
        }

        .card-foot span {
            color: var(--muted);
            font-size: 0.9rem;
        }

        .card-foot a {
            color: var(--gold);
            font-weight: 700;
            text-decoration: none;
            letter-spacing: 0.5px;
        }

        .card-foot a:hover {
            text-decoration: underline;
        }

        /* ---------- Success modal ---------- */
        .modal-content.squad {
            background: #0b1222;
            color: var(--text);
            border: 1px solid var(--line);
            border-radius: 22px;
            overflow: hidden;
        }

        .squad .modal-body {
            padding: 2.2rem 1.75rem 1.75rem;
            text-align: center;
            background: radial-gradient(circle at 50% 0%, rgba(255, 204, 0, 0.18), transparent 60%);
        }

        .squad .trophy {
            width: 78px;
            height: 78px;
            margin: 0 auto 1rem;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--grad);
            color: #111;
            font-size: 2rem;
            box-shadow: 0 0 0 8px rgba(255, 140, 31, 0.15);
        }

        .squad h3 {
            font-family: var(--display);
            font-size: 2.3rem;
            letter-spacing: 1px;
            margin: 0;
        }

        .squad p {
            color: var(--muted);
            margin: 0.4rem 0 1.2rem;
        }

        .ticket {
            border: 2px dashed rgba(255, 204, 0, 0.6);
            border-radius: 14px;
            padding: 0.9rem;
            background: rgba(255, 204, 0, 0.06);
        }

        .ticket small {
            display: block;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--muted);
            font-size: 0.72rem;
        }

        .ticket b {
            font-family: var(--display);
            font-size: 2.2rem;
            letter-spacing: 3px;
            color: var(--gold);
        }

        .squad .btn-close {
            position: absolute;
            top: 14px;
            right: 14px;
            filter: invert(1);
            z-index: 10;
            width: 2rem;
            height: 2rem;
            padding: 0.65rem;
            opacity: 0.8;
            cursor: pointer;
            pointer-events: auto;
        }

        /* ---------- Credit ---------- */
        .site-credit {
            position: fixed;
            right: 12px;
            bottom: 10px;
            z-index: 20;
            font-size: 12px;
            color: #1f2a44;
            background: rgba(255, 255, 255, 0.85);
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
            letter-spacing: .7px;
            text-transform: uppercase;
            background: linear-gradient(90deg, #036 0%, #00d0ff 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 576px) {
            .card-head {
                padding: 1.6rem 1.1rem 0;
            }

            .ticker {
                margin: 1.2rem -1.1rem 0;
            }

            .title-strip span {
                font-size: 1.05rem;
                padding: 0.28rem 0.8rem;
            }

            .section-title {
                font-size: 1.15rem;
            }

            .stumps {
                width: 14px;
                height: 34px;
            }

            .card-body-inner {
                padding: 1.4rem 1.1rem 1.5rem;
            }

            .card-foot {
                padding: 1rem 1.1rem;
            }

            .stepper .step .label {
                font-size: 0.66rem;
            }

            .qr-wrap {
                flex-direction: column;
                text-align: center;
            }

            .qr-wrap img {
                width: 180px;
            }

            .chip-group {
                grid-template-columns: repeat(2, 1fr);
            }

            .chip-group.compact {
                grid-template-columns: repeat(3, 1fr);
            }

            .chip-group.wings {
                grid-template-columns: repeat(5, 1fr);
            }

            .site-credit {
                font-size: 11px;
                right: 8px;
                bottom: 8px;
            }

            .form-logo {
                width: 70px;
            }

            .brand-heading { gap: .65rem; }

            .category-grid {
                gap: 0.4rem;
            }

            .category-card {
                padding: 0.65rem 0.5rem;
                gap: 0.4rem;
            }

            .category-card .cat-text small {
                font-size: 0.58rem;
            }

            .category-card .cat-text strong {
                font-size: 0.72rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
