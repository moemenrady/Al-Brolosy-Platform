<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>قرعة عمرة رمضان المبارك | برعاية وتنظيم شركة البرلسي</title>
    <meta name="description" content="سجل بياناتك الآن في قرعة الفوز برحلة عمرة في شهر رمضان المبارك برعاية وتنظيم شركة البرلسي.">
    <meta property="og:title" content="قرعة عمرة رمضان المبارك | برعاية شركة البرلسي">
    <meta property="og:description" content="فرصة للفوز برحلة عمرة في رمضان برعاية وتنظيم شركة البرلسي. التسجيل متاح لمرة واحدة لكل جهاز.">
    <meta property="og:image" content="{{ asset('albrolosy_logo.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --brand-deep: #24070c;
            --brand-burgundy: #5e1b24;
            --brand-card: #3b0d14;
            --brand-card-dark: #29080e;
            --brand-soft: #4e141d;
            --brand-crimson: #B40000;
            --gold: #d7b64a;
            --gold-light: #f0d77b;
            --gold-muted: rgba(215, 182, 74, 0.25);
            --cream: #f7f3e8;
            --warm-beige: #E4DCC7;
            --text-muted: #d6bfc3;
            --danger: #ef4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--brand-deep);
            background-image: radial-gradient(ellipse at top center, rgba(94, 27, 36, 0.72) 0%, rgba(36, 7, 12, 1) 65%);
            color: var(--cream);
            min-height: 100vh;
            line-height: 1.7;
            position: relative;
            overflow-x: hidden;
        }

        /* Subtle Islamic Geometric Pattern Background */
        .bg-pattern {
            position: fixed;
            inset: 0;
            z-index: 0;
            opacity: 0.065;
            pointer-events: none;
            background-image:
                radial-gradient(var(--gold) 1px, transparent 1px),
                radial-gradient(var(--gold) 1px, transparent 1px);
            background-size: 44px 44px;
            background-position: 0 0, 22px 22px;
        }

        .bg-glow {
            position: fixed;
            top: -190px;
            left: 50%;
            transform: translateX(-50%);
            width: 860px;
            height: 520px;
            background: radial-gradient(circle, rgba(215, 182, 74, 0.16) 0%, rgba(180, 0, 0, 0.12) 40%, rgba(36, 7, 12, 0) 72%);
            z-index: 0;
            pointer-events: none;
        }

        /* Subtle Ramadan Hanging Lanterns & Twinkling Stars */
        .ramadan-decor {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 220px;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .lantern-wrap {
            position: absolute;
            top: -4px;
            transform-origin: top center;
            animation: lantern-sway 5.5s ease-in-out infinite;
            opacity: 0.72;
            filter: drop-shadow(0 6px 18px rgba(215, 182, 74, 0.25));
        }

        .lantern-wrap.left {
            left: max(18px, 5vw);
            animation-delay: -1.2s;
        }

        .lantern-wrap.right {
            right: max(18px, 5vw);
            animation-delay: -3.1s;
        }

        @keyframes lantern-sway {
            0%, 100% { transform: rotate(-2.2deg); }
            50% { transform: rotate(2.2deg); }
        }

        .ramadan-stars {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .star-dot {
            position: absolute;
            width: 3px;
            height: 3px;
            border-radius: 50%;
            background: var(--gold-light);
            opacity: 0.35;
            animation: star-twinkle 4s ease-in-out infinite;
        }

        @keyframes star-twinkle {
            0%, 100% { opacity: 0.18; transform: scale(0.9); }
            50% { opacity: 0.65; transform: scale(1.25); }
        }

        @media (prefers-reduced-motion: reduce) {
            .lantern-wrap,
            .star-dot {
                animation: none !important;
            }
        }

        .page-container {
            position: relative;
            z-index: 1;
            max-width: 820px;
            margin: 0 auto;
            padding: 2rem 1.25rem 3.5rem;
        }

        /* Header / Brand Hero */
        .hero-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .sponsor-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 18px;
            border-radius: 999px;
            background: rgba(94, 27, 36, 0.75);
            border: 1px solid rgba(215, 182, 74, 0.42);
            color: var(--gold-light);
            font-size: 0.88rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
        }

        .logo-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1.25rem;
        }

        .logo-box {
            background: var(--brand-burgundy);
            border: 1px solid rgba(215, 182, 74, 0.38);
            border-radius: 20px;
            padding: 16px 32px;
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .logo-box img {
            height: 64px;
            width: auto;
            object-fit: contain;
            display: block;
        }

        .ramadan-bismillah {
            font-family: 'Amiri', serif;
            color: var(--gold-light);
            font-size: 1.38rem;
            margin-bottom: 0.45rem;
            letter-spacing: 0.5px;
        }

        .ramadan-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 0 auto 0.85rem;
            max-width: 260px;
            color: var(--gold);
            opacity: 0.75;
        }

        .ramadan-divider::before,
        .ramadan-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }

        .hero-title {
            font-size: clamp(1.75rem, 4.5vw, 2.55rem);
            font-weight: 900;
            color: #ffffff;
            line-height: 1.3;
            margin-bottom: 0.75rem;
        }

        .hero-title span {
            color: var(--gold);
        }

        .hero-subtitle {
            color: var(--text-muted);
            font-size: 1rem;
            max-width: 620px;
            margin: 0 auto 1.25rem;
        }

        .meta-badges {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        .meta-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(94, 27, 36, 0.45);
            border: 1px solid rgba(215, 182, 74, 0.22);
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.85rem;
            color: var(--cream);
        }

        .meta-badge i {
            color: var(--gold);
        }

        /* Main Card */
        .main-card {
            background: linear-gradient(180deg, rgba(68, 16, 24, 0.96) 0%, rgba(41, 8, 14, 0.98) 100%);
            border: 1px solid rgba(215, 182, 74, 0.3);
            border-radius: 24px;
            padding: clamp(1.5rem, 4vw, 2.5rem);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
            position: relative;
            overflow: hidden;
        }

        .main-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--brand-crimson), var(--gold), var(--gold-light), var(--gold), var(--brand-crimson));
        }

        .card-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--gold-light);
            margin-bottom: 1.5rem;
            padding-bottom: 0.85rem;
            border-bottom: 1px solid rgba(215, 182, 74, 0.18);
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.15rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--cream);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-label .req {
            color: var(--gold);
        }

        .form-control {
            width: 100%;
            background: rgba(34, 7, 12, 0.85);
            border: 1px solid rgba(215, 182, 74, 0.25);
            border-radius: 12px;
            padding: 0.8rem 1rem;
            color: #ffffff;
            font-family: 'Cairo', sans-serif;
            font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control::placeholder {
            color: #9e7c81;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(215, 182, 74, 0.18);
        }

        select.form-control option {
            background: var(--brand-card);
            color: #ffffff;
        }

        .radio-group {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .radio-card {
            position: relative;
            cursor: pointer;
        }

        .radio-card input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .radio-card-box {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0.75rem;
            border-radius: 12px;
            background: rgba(34, 7, 12, 0.85);
            border: 1px solid rgba(215, 182, 74, 0.22);
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.92rem;
            transition: all 0.2s ease;
        }

        .radio-card input:checked + .radio-card-box {
            background: rgba(94, 27, 36, 0.85);
            border-color: var(--gold);
            color: var(--gold-light);
            box-shadow: 0 0 0 1px var(--gold);
        }

        .terms-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 1rem;
            border-radius: 12px;
            background: rgba(94, 27, 36, 0.38);
            border: 1px solid rgba(215, 182, 74, 0.22);
            font-size: 0.88rem;
            color: var(--text-muted);
            cursor: pointer;
        }

        .terms-box input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 3px;
            accent-color: var(--gold);
            flex-shrink: 0;
        }

        .btn-submit {
            width: 100%;
            padding: 1rem 1.5rem;
            border: 1px solid rgba(240, 215, 123, 0.4);
            border-radius: 14px;
            background: linear-gradient(135deg, #c6a136 0%, #ead078 50%, #c6a136 100%);
            color: #24070c;
            font-family: 'Cairo', sans-serif;
            font-size: 1.08rem;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 28px rgba(215, 182, 74, 0.28);
            transition: transform 0.2s, box-shadow 0.2s, opacity 0.2s;
        }

        .btn-submit:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 14px 34px rgba(215, 182, 74, 0.4);
        }

        .btn-submit:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        /* Alerts */
        .alert-box {
            padding: 1rem 1.15rem;
            border-radius: 12px;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 0.92rem;
        }

        .alert-error {
            background: rgba(180, 0, 0, 0.22);
            border: 1px solid rgba(239, 68, 68, 0.48);
            color: #fecaca;
        }

        .alert-info {
            background: rgba(215, 182, 74, 0.12);
            border: 1px solid rgba(215, 182, 74, 0.35);
            color: var(--gold-light);
        }

        .field-error {
            color: #fca5a5;
            font-size: 0.8rem;
            margin-top: 2px;
        }

        /* Ticket / Already Registered Card */
        .ticket-card {
            text-align: center;
            padding: 1.25rem 0.5rem;
        }

        .ticket-icon {
            width: 76px;
            height: 76px;
            margin: 0 auto 1.25rem;
            border-radius: 50%;
            background: rgba(215, 182, 74, 0.15);
            border: 2px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--gold-light);
            box-shadow: 0 0 24px rgba(215, 182, 74, 0.22);
        }

        .ticket-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 0.5rem;
        }

        .ticket-desc {
            color: var(--text-muted);
            font-size: 0.95rem;
            max-width: 500px;
            margin: 0 auto 1.5rem;
        }

        .ticket-box {
            max-width: 440px;
            margin: 0 auto 1.5rem;
            background: rgba(34, 7, 12, 0.92);
            border: 1.5px dashed var(--gold);
            border-radius: 18px;
            padding: 1.35rem;
        }

        .ticket-code-label {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .ticket-code {
            font-size: 1.85rem;
            font-weight: 900;
            letter-spacing: 2px;
            color: var(--gold-light);
            margin-bottom: 1rem;
            direction: ltr;
        }

        .ticket-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            text-align: right;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 0.9rem;
            font-size: 0.88rem;
        }

        .ticket-detail-label {
            color: var(--text-muted);
            font-size: 0.78rem;
        }

        .ticket-detail-val {
            color: #ffffff;
            font-weight: 700;
        }

        .device-lock-note {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 10px;
            background: rgba(215, 182, 74, 0.1);
            border: 1px solid rgba(215, 182, 74, 0.25);
            color: var(--gold-light);
            font-size: 0.84rem;
        }

        /* Winners Banner */
        .winners-section {
            margin-top: 1.75rem;
            background: rgba(94, 27, 36, 0.42);
            border: 1px solid rgba(215, 182, 74, 0.3);
            border-radius: 18px;
            padding: 1.25rem;
        }

        .winners-title {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--gold-light);
            font-weight: 800;
            font-size: 1.05rem;
            margin-bottom: 0.85rem;
        }

        .winner-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.65rem 0.9rem;
            background: rgba(34, 7, 12, 0.8);
            border-radius: 10px;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .winner-item:last-child {
            margin-bottom: 0;
        }

        /* Footer */
        .page-footer {
            text-align: center;
            margin-top: 2rem;
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .page-footer a {
            color: var(--gold-light);
            text-decoration: none;
            font-weight: 600;
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 640px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .ticket-details {
                grid-template-columns: 1fr;
            }
            .lantern-wrap {
                opacity: 0.42;
                transform: scale(0.75);
            }
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-glow"></div>

    <!-- Subtle Ramadan Twinkling Stars -->
    <div class="ramadan-stars" aria-hidden="true">
        <span class="star-dot" style="top: 8%; left: 14%; animation-delay: 0s;"></span>
        <span class="star-dot" style="top: 15%; left: 82%; animation-delay: 1.2s;"></span>
        <span class="star-dot" style="top: 26%; left: 22%; animation-delay: 2.1s;"></span>
        <span class="star-dot" style="top: 32%; left: 91%; animation-delay: 0.7s;"></span>
        <span class="star-dot" style="top: 19%; left: 64%; animation-delay: 1.8s;"></span>
        <span class="star-dot" style="top: 11%; left: 37%; animation-delay: 2.9s;"></span>
    </div>

    <!-- Subtle Hanging Ramadan Lanterns -->
    <div class="ramadan-decor" aria-hidden="true">
        <div class="lantern-wrap left">
            <svg width="46" height="128" viewBox="0 0 46 128" fill="none" xmlns="http://www.w3.org/2000/svg">
                <line x1="23" y1="0" x2="23" y2="42" stroke="#d7b64a" stroke-width="1.4" stroke-dasharray="2 2"/>
                <circle cx="23" cy="45" r="3.5" stroke="#d7b64a" stroke-width="1.4"/>
                <path d="M15 54C15 50 18.5 48 23 48C27.5 48 31 50 31 54H15Z" fill="#d7b64a" fill-opacity="0.85"/>
                <path d="M11 54H35L39 66L33 96H13L7 66L11 54Z" fill="#5e1b24" fill-opacity="0.85" stroke="#d7b64a" stroke-width="1.5"/>
                <path d="M17 60H29L31 72L27 90H19L15 72L17 60Z" fill="#f0d77b" fill-opacity="0.28"/>
                <circle cx="23" cy="74" r="4" fill="#f0d77b" fill-opacity="0.85"/>
                <path d="M14 96H32L27 104H19L14 96Z" fill="#d7b64a" fill-opacity="0.85"/>
                <line x1="23" y1="104" x2="23" y2="116" stroke="#d7b64a" stroke-width="1.4"/>
                <circle cx="23" cy="119" r="2.5" fill="#f0d77b"/>
            </svg>
        </div>
        <div class="lantern-wrap right">
            <svg width="42" height="112" viewBox="0 0 46 128" fill="none" xmlns="http://www.w3.org/2000/svg">
                <line x1="23" y1="0" x2="23" y2="32" stroke="#d7b64a" stroke-width="1.4" stroke-dasharray="2 2"/>
                <circle cx="23" cy="35" r="3.5" stroke="#d7b64a" stroke-width="1.4"/>
                <path d="M15 44C15 40 18.5 38 23 38C27.5 38 31 40 31 44H15Z" fill="#d7b64a" fill-opacity="0.85"/>
                <path d="M11 44H35L39 56L33 86H13L7 56L11 44Z" fill="#5e1b24" fill-opacity="0.85" stroke="#d7b64a" stroke-width="1.5"/>
                <path d="M17 50H29L31 62L27 80H19L15 62L17 50Z" fill="#f0d77b" fill-opacity="0.28"/>
                <circle cx="23" cy="64" r="4" fill="#f0d77b" fill-opacity="0.85"/>
                <path d="M14 86H32L27 94H19L14 86Z" fill="#d7b64a" fill-opacity="0.85"/>
                <line x1="23" y1="94" x2="23" y2="106" stroke="#d7b64a" stroke-width="1.4"/>
                <circle cx="23" cy="109" r="2.5" fill="#f0d77b"/>
            </svg>
        </div>
    </div>

    <div class="page-container">
        <!-- Header -->
        <header class="hero-header">
            <div class="sponsor-pill">
                <i class="fa-solid fa-moon"></i>
                <span>برعاية وتنظيم شركة البرلسي</span>
            </div>

            <div class="logo-wrapper">
                <div class="logo-box">
                    <img src="{{ asset('albrolosy_logo.png') }}" alt="شعار شركة البرلسي">
                </div>
            </div>

            <div class="ramadan-bismillah">﴿ وَأَتِمُّوا الْحَجَّ وَالْعُمْرَةَ لِلَّهِ ﴾</div>
            <div class="ramadan-divider" aria-hidden="true">
                <i class="fa-solid fa-star-and-crescent" style="font-size: 0.9rem;"></i>
            </div>
            <h1 class="hero-title">قرعة الفوز بـ <span>عمرة رمضان المبارك</span></h1>
            <p class="hero-subtitle">
                مبادرة شركة البرلسي لإتاحة الفرصة لضيوف الرحمن لأداء مناسك العمرة في شهر رمضان المبارك. سجّل بياناتك بدقة للدخول في السحب الرسمي.
            </p>

            <div class="meta-badges">
                <div class="meta-badge">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                    <span>تسجيل واحد فقط لكل جهاز</span>
                </div>
                <div class="meta-badge">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>سحب عشوائي شفاف بالكامل</span>
                </div>
                <div class="meta-badge">
                    <i class="fa-solid fa-users"></i>
                    <span>إجمالي المسجلين: <strong style="color: var(--gold-light);">{{ number_format($totalParticipants) }}</strong></span>
                </div>
            </div>
        </header>

        <!-- Main Card -->
        <div class="main-card">
            @if(session('error'))
                <div class="alert-box alert-error">
                    <i class="fa-solid fa-circle-exclamation" style="margin-top: 4px;"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-box alert-error">
                    <i class="fa-solid fa-triangle-exclamation" style="margin-top: 4px;"></i>
                    <div>
                        <strong>يرجى مراجعة البيانات المدخلة:</strong>
                        <ul style="margin-top: 4px; padding-right: 18px;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div id="ajaxErrorBox" class="alert-box alert-error hidden">
                <i class="fa-solid fa-circle-exclamation" style="margin-top: 4px;"></i>
                <span id="ajaxErrorText"></span>
            </div>

            <!-- Ticket View (Shown if already registered on this device) -->
            <div id="ticketView" class="ticket-card {{ $existingRegistration ? '' : 'hidden' }}">
                <div class="ticket-icon">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h2 class="ticket-title">تم تسجيلك بنجاح في قرعة عمرة رمضان!</h2>
                <p class="ticket-desc">
                    نسأل الله أن يكتب لك زيارة بيته الحرام. احتفظ بكود التسجيل الخاص بك للمتابعة عند إعلان نتيجة السحب من شركة البرلسي.
                </p>

                <div class="ticket-box">
                    <div class="ticket-code-label">كود دخول القرعة</div>
                    <div class="ticket-code" id="ticketCode">{{ $existingRegistration->registration_code ?? session('registered_code') ?? '' }}</div>

                    <div class="ticket-details">
                        <div>
                            <div class="ticket-detail-label">الاسم المسجل</div>
                            <div class="ticket-detail-val" id="ticketName">{{ $existingRegistration->full_name ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="ticket-detail-label">المحافظة</div>
                            <div class="ticket-detail-val" id="ticketGov">{{ $existingRegistration->governorate ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="ticket-detail-label">حالة الطلب</div>
                            <div class="ticket-detail-val" id="ticketStatus" style="color: var(--gold-light);">{{ $existingRegistration->status_label ?? 'مؤهل للقرعة' }}</div>
                        </div>
                        <div>
                            <div class="ticket-detail-label">تاريخ التسجيل</div>
                            <div class="ticket-detail-val" id="ticketDate">{{ $existingRegistration?->created_at?->format('Y-m-d H:i') ?? now()->format('Y-m-d H:i') }}</div>
                        </div>
                    </div>
                </div>

                <div class="device-lock-note">
                    <i class="fa-solid fa-lock"></i>
                    <span>تم ربط التسجيل بهذا الجهاز ولا يمكن التسجيل مرة أخرى.</span>
                </div>
            </div>

            <!-- Closed Notice -->
            @if(!$isActive && !$existingRegistration)
                <div id="closedView" class="ticket-card">
                    <div class="ticket-icon" style="background: rgba(215, 182, 74, 0.14); border-color: var(--gold); color: var(--gold-light);">
                        <i class="fa-solid fa-hourglass-end"></i>
                    </div>
                    <h2 class="ticket-title">تم إغلاق باب التسجيل في القرعة</h2>
                    <p class="ticket-desc">
                        نشكر جميع المشاركين في قرعة عمرة رمضان المبارك برعاية شركة البرلسي. سيتم التواصل مع الفائزين عبر أرقام الهواتف المسجلة.
                    </p>
                </div>
            @endif

            <!-- Registration Form -->
            @if($isActive && !$existingRegistration)
                <div id="formContainer">
                    <div class="card-section-title">
                        <i class="fa-solid fa-kaaba"></i>
                        <span>بيانات المتقدم للقرعة</span>
                    </div>

                    <form id="umrahForm" method="POST" action="{{ route('umrah.store') }}">
                        @csrf
                        <input type="hidden" name="device_token" id="device_token" value="">
                        <input type="hidden" name="device_fingerprint" id="device_fingerprint" value="">

                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label class="form-label" for="full_name">
                                    الاسم الكامل (رباعي كما في البطاقة) <span class="req">*</span>
                                </label>
                                <input type="text" id="full_name" name="full_name" class="form-control"
                                       value="{{ old('full_name') }}" placeholder="مثال: محمد أحمد محمود علي" required minlength="5">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="phone">
                                    رقم الهاتف / واتساب <span class="req">*</span>
                                </label>
                                <input type="tel" id="phone" name="phone" class="form-control" dir="ltr" style="text-align: right;"
                                       value="{{ old('phone') }}" placeholder="01012345678" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="national_id">
                                    الرقم القومي (14 رقم) <span class="req">*</span>
                                </label>
                                <input type="text" id="national_id" name="national_id" class="form-control" dir="ltr" style="text-align: right;"
                                       value="{{ old('national_id') }}" placeholder="14 رقماً" maxlength="14" inputmode="numeric" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="governorate">
                                    المحافظة <span class="req">*</span>
                                </label>
                                <select id="governorate" name="governorate" class="form-control" required>
                                    <option value="">اختر المحافظة...</option>
                                    @foreach($governorates as $gov)
                                        <option value="{{ $gov }}" {{ old('governorate') === $gov ? 'selected' : '' }}>{{ $gov }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="city">
                                    المدينة / المركز
                                </label>
                                <input type="text" id="city" name="city" class="form-control"
                                       value="{{ old('city') }}" placeholder="اختياري">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="age">
                                    السن <span class="req">*</span>
                                </label>
                                <input type="number" id="age" name="age" class="form-control"
                                       value="{{ old('age') }}" min="18" max="95" placeholder="مثال: 35" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    النوع <span class="req">*</span>
                                </label>
                                <div class="radio-group">
                                    <label class="radio-card">
                                        <input type="radio" name="gender" value="male" {{ old('gender', 'male') === 'male' ? 'checked' : '' }} required>
                                        <span class="radio-card-box"><i class="fa-solid fa-mars"></i> ذكر</span>
                                    </label>
                                    <label class="radio-card">
                                        <input type="radio" name="gender" value="female" {{ old('gender') === 'female' ? 'checked' : '' }}>
                                        <span class="radio-card-box"><i class="fa-solid fa-venus"></i> أنثى</span>
                                    </label>
                                </div>
                            </div>

                            <div class="form-group full-width">
                                <label class="form-label">
                                    هل لديك جواز سفر ساري المفعول؟ <span class="req">*</span>
                                </label>
                                <div class="radio-group">
                                    <label class="radio-card">
                                        <input type="radio" name="has_valid_passport" value="1" {{ old('has_valid_passport') === '1' ? 'checked' : '' }} required>
                                        <span class="radio-card-box"><i class="fa-solid fa-passport"></i> نعم، لدي جواز سفر ساري</span>
                                    </label>
                                    <label class="radio-card">
                                        <input type="radio" name="has_valid_passport" value="0" {{ old('has_valid_passport', '0') === '0' ? 'checked' : '' }}>
                                        <span class="radio-card-box"><i class="fa-solid fa-clock"></i> لا، سيتم استخراجه عند الفوز</span>
                                    </label>
                                </div>
                            </div>

                            <div class="form-group full-width">
                                <label class="form-label" for="notes">
                                    ملاحظات إضافية (اختياري)
                                </label>
                                <textarea id="notes" name="notes" rows="2" class="form-control"
                                          placeholder="أي تفاصيل إضافية تود إضافتها...">{{ old('notes') }}</textarea>
                            </div>

                            <div class="form-group full-width">
                                <label class="terms-box">
                                    <input type="checkbox" name="agree_terms" value="1" {{ old('agree_terms') ? 'checked' : '' }} required>
                                    <span>
                                        أقر بصحة جميع البيانات المدخلة أعلاه، وأتفهم أنه يُسمح بالتسجيل <strong>مرة واحدة فقط لكل جهاز</strong>، وأن شركة البرلسي تحتفظ بحق استبعاد أي بيانات غير صحيحة.
                                    </span>
                                </label>
                            </div>

                            <div class="form-group full-width">
                                <button type="submit" id="submitBtn" class="btn-submit">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    <span>تأكيد التسجيل في قرعة عمرة رمضان</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            @endif
        </div>

        <!-- Winners Showcase (shown if any winner has been selected by admin) -->
        @if($winners->isNotEmpty())
            <div class="winners-section">
                <div class="winners-title">
                    <i class="fa-solid fa-trophy"></i>
                    <span>الفائزون بقرعة عمرة رمضان المبارك</span>
                </div>
                @foreach($winners as $winner)
                    <div class="winner-item">
                        <div>
                            <strong style="color: #fff;">{{ $winner->full_name }}</strong>
                            <span style="color: var(--text-muted); font-size: 0.82rem;"> — {{ $winner->governorate }}</span>
                        </div>
                        <span style="color: var(--gold-light); font-weight: 800; direction: ltr;">{{ $winner->registration_code }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <footer class="page-footer">
            <p>جميع الحقوق محفوظة &copy; {{ date('Y') }} <a href="{{ url('/') }}">شركة البرلسي</a> — برعاية وتنظيم إدارة المنصة</p>
        </footer>
    </div>

    <script>
        (function () {
            const TOKEN_KEY = 'albrolosy_umrah_device_token';
            const REG_KEY = 'albrolosy_umrah_registration';

            function generateUuid() {
                if (window.crypto && crypto.randomUUID) {
                    return crypto.randomUUID();
                }
                return 'umr-' + Date.now() + '-' + Math.random().toString(36).substring(2, 12);
            }

            function getDeviceToken() {
                let token = localStorage.getItem(TOKEN_KEY);
                if (!token) {
                    token = generateUuid();
                    localStorage.setItem(TOKEN_KEY, token);
                }
                return token;
            }

            async function computeFingerprint() {
                const raw = [
                    navigator.userAgent || '',
                    navigator.language || '',
                    screen.width + 'x' + screen.height + 'x' + screen.colorDepth,
                    Intl.DateTimeFormat().resolvedOptions().timeZone || '',
                    navigator.hardwareConcurrency || '',
                    navigator.platform || ''
                ].join('|');

                if (window.crypto && crypto.subtle) {
                    const enc = new TextEncoder().encode(raw);
                    const buf = await crypto.subtle.digest('SHA-256', enc);
                    return Array.from(new Uint8Array(buf)).map(b => b.toString(16).padStart(2, '0')).join('');
                }
                let hash = 0;
                for (let i = 0; i < raw.length; i++) {
                    hash = ((hash << 5) - hash) + raw.charCodeAt(i);
                    hash |= 0;
                }
                return 'fp-' + Math.abs(hash).toString(16);
            }

            function showTicket(reg) {
                const formContainer = document.getElementById('formContainer');
                const closedView = document.getElementById('closedView');
                const ticketView = document.getElementById('ticketView');
                const errBox = document.getElementById('ajaxErrorBox');

                if (formContainer) formContainer.classList.add('hidden');
                if (closedView) closedView.classList.add('hidden');
                if (errBox) errBox.classList.add('hidden');

                if (reg) {
                    document.getElementById('ticketCode').textContent = reg.registration_code || '';
                    document.getElementById('ticketName').textContent = reg.full_name || '-';
                    document.getElementById('ticketGov').textContent = reg.governorate || '-';
                    document.getElementById('ticketStatus').textContent = reg.status_label || 'مؤهل للقرعة';
                    document.getElementById('ticketDate').textContent = reg.created_at || '';
                }

                if (ticketView) ticketView.classList.remove('hidden');
            }

            document.addEventListener('DOMContentLoaded', async function () {
                const token = getDeviceToken();
                const fp = await computeFingerprint();

                const tokenInput = document.getElementById('device_token');
                const fpInput = document.getElementById('device_fingerprint');
                if (tokenInput) tokenInput.value = token;
                if (fpInput) fpInput.value = fp;

                // Check server-side if this device already registered (catches cleared cookies/localStorage)
                const alreadyServerRendered = !document.getElementById('ticketView').classList.contains('hidden');
                if (!alreadyServerRendered) {
                    try {
                        const res = await fetch('{{ route("umrah.check-device") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({ device_token: token, device_fingerprint: fp })
                        });
                        const data = await res.json();
                        if (data.registered && data.registration) {
                            localStorage.setItem(REG_KEY, JSON.stringify(data.registration));
                            showTicket(data.registration);
                            return;
                        } else {
                            // Clear stale local cache if admin removed the entry
                            localStorage.removeItem(REG_KEY);
                        }
                    } catch (e) {
                        const cached = localStorage.getItem(REG_KEY);
                        if (cached) {
                            try { showTicket(JSON.parse(cached)); } catch (_) {}
                        }
                    }
                }

                const form = document.getElementById('umrahForm');
                if (form) {
                    form.addEventListener('submit', async function (e) {
                        e.preventDefault();
                        const submitBtn = document.getElementById('submitBtn');
                        const errBox = document.getElementById('ajaxErrorBox');
                        const errText = document.getElementById('ajaxErrorText');

                        errBox.classList.add('hidden');
                        submitBtn.disabled = true;
                        const origHtml = submitBtn.innerHTML;
                        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>جاري تسجيل بياناتك...</span>';

                        try {
                            const formData = new FormData(form);
                            const res = await fetch(form.action, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: formData
                            });

                            const data = await res.json();

                            if (res.ok && data.success) {
                                if (data.device_token) {
                                    localStorage.setItem(TOKEN_KEY, data.device_token);
                                }
                                if (data.registration) {
                                    localStorage.setItem(REG_KEY, JSON.stringify(data.registration));
                                    showTicket(data.registration);
                                }
                            } else {
                                if (data.existing_registration) {
                                    localStorage.setItem(REG_KEY, JSON.stringify(data.existing_registration));
                                    showTicket(data.existing_registration);
                                    return;
                                }
                                let msg = data.message || 'حدث خطأ أثناء التسجيل، يرجى المحاولة مرة أخرى.';
                                if (data.errors) {
                                    const firstKey = Object.keys(data.errors)[0];
                                    if (firstKey && data.errors[firstKey].length) {
                                        msg = data.errors[firstKey][0];
                                    }
                                }
                                errText.textContent = msg;
                                errBox.classList.remove('hidden');
                                errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        } catch (err) {
                            errText.textContent = 'تعذر الاتصال بالخادم، يرجى التحقق من الإنترنت والمحاولة مرة أخرى.';
                            errBox.classList.remove('hidden');
                        } finally {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = origHtml;
                        }
                    });
                }
            });
        })();
    </script>
</body>
</html>
