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
                                                {{-- <div class="field mb-0">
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
                                                </div> --}}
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
