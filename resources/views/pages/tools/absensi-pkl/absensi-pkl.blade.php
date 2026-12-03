<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Absensi PKL — Alhazen Academy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="icon" href="{{ asset('assets/logo-new.webp') }}" type="image/x-icon">
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <style>
        :root {
            --bg-page: #f4f3ef;
            --bg-surface: #ffffff;
            --bg-muted: #f1f0eb;

            --text-primary: #162621;
            --text-secondary: #66706c;
            --text-muted: #98a29e;

            --brand-emerald: #05825d;
            --brand-emerald-dark: #007653;
            --brand-emerald-hover: #005e42;
            --brand-emerald-border: #1e8767;
            --brand-emerald-tint: #eefaf4;
            --brand-emerald-soft: #a7f3d0;
            --brand-yellow: #eab308;

            --amber-text: #9a3412;
            --amber-bg: #fff7ed;
            --amber-border: #fed7aa;

            --rose-text: #9f1239;
            --rose-bg: #fff1f2;
            --rose-border: #fecdd3;

            --border-hairline: #e4e3dd;
            --border-card: #e7e6e1;
            --border-input: #d8dedb;

            --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;

            --radius-card: 14px;
            --radius-control: 8px;
            --radius-pill: 999px;
            --transition-fast: 140ms ease-out;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            margin: 0;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            font-family: var(--font-body);
            font-size: 14.5px;
            line-height: 1.5;
            color: var(--text-primary);
            background-color: var(--bg-page);
        }

        h1,
        h2,
        h3 {
            margin: 0;
            letter-spacing: -0.025em;
        }

        p {
            margin: 0;
        }

        .mono {
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
            color: inherit;
        }

        button {
            cursor: pointer;
        }

        :focus-visible {
            outline: 2px solid var(--brand-emerald);
            outline-offset: 2px;
        }

        /* Ini Buat Design Top Navbar */
        .topbar {
            background-color: var(--bg-page);
        }

        .topbar-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 14px 36px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: relative;
        }

        .topbar-inner::after {
            content: '';
            position: absolute;
            left: 36px;
            right: 36px;
            bottom: 0;
            height: 1px;
            background-color: var(--border-hairline);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .brand-logo-img {
            height: 38px;
            width: auto;
            display: block;
        }

        /* Ini Buat M ain Split Layout */
        .page-shell {
            flex: 1;
            width: 100%;
            background-color: var(--bg-page);
            background-image:
                linear-gradient(to right, rgba(22, 38, 33, 0.045) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(22, 38, 33, 0.045) 1px, transparent 1px);
            background-size: 46px 46px;
            background-position: center top;
        }

        .split-layout {
            max-width: 1280px;
            margin: 0 auto;
            padding: 28px 36px 32px;
            display: grid;
            grid-template-columns: minmax(280px, 400px) minmax(0, 580px);
            justify-content: space-between;
            align-items: start;
            gap: 44px;
        }

        /* Left Column: Hero + Illustration */
        .hero-column {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 28px;
            padding-top: 12px;
        }

        .hero-accent {
            width: 32px;
            height: 3.5px;
            border-radius: var(--radius-pill);
            background-color: var(--brand-yellow);
            margin-bottom: 14px;
        }

        .hero-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--brand-emerald);
            margin-bottom: 10px;
        }

        .hero-title {
            font-size: 44px;
            font-weight: 800;
            line-height: 1.07;
            color: var(--text-primary);
            margin-bottom: 12px;
        }

        .hero-subtitle {
            font-size: 14.5px;
            line-height: 1.55;
            color: var(--text-secondary);
            max-width: 30ch;
        }

        .hero-illustration {
            width: 100%;
        }

        .hero-illustration-img {
            width: 295px;
            max-width: 100%;
            height: auto;
            display: block;
        }

        /* Right Column: Form Card */
        .form-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-card);
            border-radius: var(--radius-card);
            box-shadow: 0 2px 14px rgba(22, 38, 33, 0.03);
            padding: 26px 32px 28px;
        }

        .card-header {
            margin-bottom: 16px;
        }

        .card-header h2 {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 3px;
        }

        .card-subtitle {
            font-size: 12.5px;
            color: var(--text-secondary);
        }

        /* Form Elements */
        .attendance-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin: 0;
            padding: 0;
            border: 0;
        }

        .field-group label,
        .field-group legend {
            font-size: 12.5px;
            font-weight: 600;
            color: #36413d;
            padding: 0;
        }

        .label-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
        }

        .char-count {
            font-size: 11.5px;
            color: var(--text-muted);
        }

        /* Hari / tanggal composite picker */
        .date-display-wrap {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 14px;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-input);
            border-radius: var(--radius-control);
            cursor: pointer;
            transition: box-shadow var(--transition-fast), border-color var(--transition-fast);
        }

        .date-display-wrap:hover {
            border-color: #b5c2bc;
        }

        .date-display-wrap:focus-within {
            border-color: var(--brand-emerald);
            box-shadow: 0 0 0 3px rgba(5, 130, 93, 0.12);
        }

        .date-display-text {
            font-size: 13.5px;
            font-weight: 500;
            color: var(--text-primary);
        }

        .date-native-input {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }

        .date-icon {
            color: var(--brand-emerald);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        input[type="text"],
        input[type="url"],
        input[type="search"],
        select,
        textarea {
            width: 100%;
            padding: 11px 14px;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-input);
            border-radius: var(--radius-control);
            font-size: 13.5px;
            line-height: 1.5;
            color: var(--text-primary);
            transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
        }

        textarea {
            resize: vertical;
            min-height: 88px;
        }

        input::placeholder,
        textarea::placeholder {
            color: var(--text-muted);
        }

        input:hover,
        select:hover,
        textarea:hover {
            border-color: #b5c2bc;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--brand-emerald);
            box-shadow: 0 0 0 3px rgba(5, 130, 93, 0.12);
        }

        input.is-invalid,
        textarea.is-invalid {
            border-color: #e11d48;
        }

        .field-helper {
            font-size: 11.5px;
            color: var(--text-secondary);
        }

        .field-error {
            font-size: 12px;
            color: var(--rose-text);
        }

        .field-error:empty {
            display: none;
        }

        .field-hint {
            font-size: 12.5px;
            color: var(--text-secondary);
            line-height: 1.5;
        }

        /* Radio Pills (Hadir / Izin / Sakit) */
        .radio-pills {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .radio-pill {
            position: relative;
            display: block;
            cursor: pointer;
        }

        .radio-pill input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
            pointer-events: none;
        }

        .pill-face {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px 13px;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-input);
            border-radius: var(--radius-control);
            transition: border-color var(--transition-fast), background-color var(--transition-fast);
        }

        .radio-pill:hover .pill-face {
            border-color: #b4c8be;
            background-color: #fafdfb;
        }

        .radio-pill input:focus-visible+.pill-face {
            outline: 2px solid var(--brand-emerald);
            outline-offset: 2px;
        }

        .pill-dot {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            border: 1.5px solid #cbd5e1;
            background-color: #ffffff;
            position: relative;
            flex-shrink: 0;
            transition: border-color var(--transition-fast);
        }

        .pill-label {
            font-size: 13.5px;
            font-weight: 500;
            color: var(--text-secondary);
        }

        .radio-pill input:checked+.pill-face {
            background-color: var(--brand-emerald-tint);
            border: 1.5px solid var(--brand-emerald-border);
        }

        .radio-pill input:checked+.pill-face .pill-dot {
            border-color: var(--brand-emerald-dark);
        }

        .radio-pill input:checked+.pill-face .pill-dot::after {
            content: '';
            position: absolute;
            inset: 3px;
            border-radius: 50%;
            background-color: var(--brand-emerald-dark);
        }

        .radio-pill input:checked+.pill-face .pill-label {
            font-weight: 600;
            color: var(--brand-emerald-dark);
        }

        /* Primary Submit Button */
        .btn-submit {
            width: 100%;
            height: 46px;
            margin-top: 2px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background-color: var(--brand-emerald-dark);
            color: #ffffff;
            border: none;
            border-radius: var(--radius-control);
            font-size: 13.5px;
            font-weight: 600;
            transition: background-color var(--transition-fast), transform var(--transition-fast), opacity var(--transition-fast);
        }

        .btn-submit:hover:not(:disabled) {
            background-color: var(--brand-emerald-hover);
        }

        .btn-submit:active:not(:disabled) {
            transform: translateY(1px);
        }

        .btn-submit:disabled {
            opacity: 0.68;
            cursor: not-allowed;
        }

        .btn-spinner {
            display: none;
            width: 15px;
            height: 15px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        .btn-submit.is-loading .btn-spinner {
            display: inline-block;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Feedback Banner */
        .feedback-banner {
            padding: 11px 14px;
            border-radius: var(--radius-control);
            font-size: 13px;
            line-height: 1.45;
            border: 1px solid var(--border-hairline);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .feedback-banner[hidden] {
            display: none;
        }

        .feedback-banner.success {
            background-color: var(--brand-emerald-tint);
            border-color: var(--brand-emerald-soft);
            color: var(--brand-emerald-dark);
        }

        .feedback-banner.warning {
            background-color: var(--amber-bg);
            border-color: var(--amber-border);
            color: var(--amber-text);
        }

        .feedback-banner.error {
            background-color: var(--rose-bg);
            border-color: var(--rose-border);
            color: var(--rose-text);
        }

        .feedback-action {
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid currentColor;
            background: transparent;
            font-size: 12px;
            font-weight: 600;
            color: inherit;
        }

        .feedback-action:hover {
            background-color: rgba(255, 255, 255, 0.55);
        }

        /* Footer */
        .site-footer {
            margin-top: auto;
            background-color: var(--bg-page);
        }

        .footer-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 14px 36px 18px;
            position: relative;
            font-size: 11.5px;
            color: var(--text-secondary);
        }

        .footer-inner::before {
            content: '';
            position: absolute;
            left: 36px;
            right: 36px;
            top: 0;
            height: 1px;
            background-color: var(--border-hairline);
        }

        /* Modals */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 50;
            background-color: rgba(15, 23, 42, 0.48);
            backdrop-filter: blur(3px);
            display: grid;
            place-items: center;
            padding: 20px;
        }

        .modal-backdrop[hidden] {
            display: none;
        }

        .modal-surface {
            width: 100%;
            max-width: 650px;
            max-height: 90dvh;
            overflow-y: auto;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-card);
            border-radius: var(--radius-card);
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.18);
        }

        .modal-surface-wide {
            max-width: 880px;
        }

        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-hairline);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .modal-header h2 {
            font-size: 18.5px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .modal-header p {
            font-size: 13.5px;
            color: var(--text-secondary);
            max-width: 58ch;
        }

        .icon-close {
            padding: 6px;
            background: transparent;
            border: 1px solid var(--border-hairline);
            border-radius: 8px;
            color: var(--text-secondary);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .icon-close:hover {
            background-color: var(--bg-muted);
            color: var(--text-primary);
        }

        .modal-body {
            padding: 22px 24px 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .modal-actions-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-modal-primary,
        .btn-modal-secondary,
        .btn-modal-ghost,
        .btn-outline-sm {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 15px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: background-color var(--transition-fast), border-color var(--transition-fast);
        }

        .btn-modal-primary {
            background-color: var(--brand-emerald-dark);
            color: #ffffff;
            border: 1px solid var(--brand-emerald-dark);
        }

        .btn-modal-primary:hover:not(:disabled) {
            background-color: var(--brand-emerald-hover);
        }

        .btn-modal-secondary {
            background-color: var(--brand-emerald-tint);
            color: var(--brand-emerald-dark);
            border: 1px solid var(--brand-emerald-soft);
        }

        .btn-modal-secondary:hover:not(:disabled) {
            background-color: #d6f5e5;
        }

        .btn-modal-secondary:disabled,
        .btn-outline-sm:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-modal-ghost {
            background-color: transparent;
            color: var(--text-secondary);
            border: 1px solid transparent;
        }

        .btn-modal-ghost:hover {
            background-color: var(--bg-muted);
            color: var(--text-primary);
        }

        .btn-outline-sm {
            background-color: var(--bg-surface);
            color: var(--text-primary);
            border: 1px solid var(--border-input);
        }

        .btn-outline-sm:hover:not(:disabled) {
            background-color: var(--bg-muted);
        }

        .divider {
            border: 0;
            border-top: 1px solid var(--border-hairline);
            margin: 2px 0;
        }

        .setup-guide {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .guide-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .guide-header h3 {
            font-size: 15px;
            font-weight: 700;
        }

        .guide-steps {
            margin: 0;
            padding-left: 20px;
            font-size: 13.5px;
            color: var(--text-secondary);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .inline-code {
            font-family: var(--font-mono);
            font-size: 12px;
            padding: 2px 5px;
            background-color: var(--bg-muted);
            border: 1px solid var(--border-hairline);
            border-radius: 4px;
            color: var(--text-primary);
        }

        .code-preview {
            margin: 0;
            padding: 14px;
            background-color: #0b1220;
            color: #e5e7eb;
            border-radius: 8px;
            font-family: var(--font-mono);
            font-size: 12px;
            line-height: 1.55;
            overflow-x: auto;
            max-height: 210px;
        }

        /* Responsive */
        @media (max-width: 960px) {
            .split-layout {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .hero-column {
                padding-top: 0;
                padding-bottom: 0;
            }

            .hero-title {
                font-size: 36px;
            }

            .hero-illustration {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .topbar-inner {
                padding: 14px 16px;
            }

            .topbar-inner::after {
                left: 16px;
                right: 16px;
            }

            .brand-logo-img {
                height: 36px;
            }

            .split-layout {
                padding: 26px 16px 40px;
            }

            .hero-title {
                font-size: 31px;
            }

            .form-card {
                padding: 22px 18px 24px;
            }

            .radio-pills {
                grid-template-columns: 1fr;
            }

            .footer-inner {
                padding: 18px 16px 24px;
            }

            .footer-inner::before {
                left: 16px;
                right: 16px;
            }
        }
    </style>
</head>

<body>
    <!-- Top Header -->
    <header class="topbar">
        <div class="topbar-inner">
            <a href="#" class="brand" aria-label="Alhazen Academy">
                <img src="data:image/png;base64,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"
                    alt="Alhazen Academy" class="brand-logo-img" />
            </a>
        </div>
    </header>

    <!-- Main Two-Column Content -->
    <main class="page-shell">
        <div class="split-layout">
            <!-- Kolom Kiri: Hero + Ilustrasi -->
            <section class="hero-column" aria-labelledby="hero-title">
                <div class="hero-copy">
                    <div class="hero-accent" aria-hidden="true"></div>
                    <p class="hero-eyebrow">ABSENSI KEHADIRAN</p>
                    <h1 id="hero-title" class="hero-title">Catat<br />kehadiranmu.</h1>
                    <p class="hero-subtitle">Isi absen dan ceritakan kegiatan PKL-mu hari ini.</p>
                </div>

                <div class="hero-illustration">
                    <img src="data:image/png;base64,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"
                        alt="Ilustrasi siswa Kazeners sedang mengerjakan PKL" class="hero-illustration-img" />
                </div>
            </section>

            <!-- Kolom Kanan: Kartu Form Absensi -->
            <section class="form-card" aria-labelledby="card-heading">
                <div class="card-header">
                    <h2 id="card-heading">Absen hari ini</h2>
                    <p class="card-subtitle">Semua kolom wajib diisi.</p>
                </div>

                <form id="attendance-form" class="attendance-form" novalidate>
                    <!-- Hari / tanggal -->
                    <div class="field-group">
                        <label for="tanggal">Hari / tanggal</label>
                        <div class="date-display-wrap" id="date-picker-trigger">
                            <span class="date-display-text" id="date-display-text">--</span>
                            <input type="date" id="tanggal" name="tanggal" class="date-native-input"
                                aria-label="Pilih hari dan tanggal" required />
                            <span class="date-icon" aria-hidden="true">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2.5" />
                                    <path d="M16 2v4" />
                                    <path d="M8 2v4" />
                                    <path d="M3 10h18" />
                                    <circle cx="8" cy="14" r="1" fill="currentColor" stroke="none" />
                                    <circle cx="12" cy="14" r="1" fill="currentColor" stroke="none" />
                                    <circle cx="16" cy="14" r="1" fill="currentColor" stroke="none" />
                                    <circle cx="8" cy="18" r="1" fill="currentColor" stroke="none" />
                                    <circle cx="12" cy="18" r="1" fill="currentColor" stroke="none" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Nama lengkap -->
                    <div class="field-group">
                        <label for="nama">Nama lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkapmu"
                            autocomplete="name" maxlength="100" required />
                        <p class="field-error" id="error-nama" role="alert"></p>
                    </div>

                    <!-- Kehadiran (Hadir / Izin / Sakit) -->
                    <fieldset class="field-group">
                        <legend>Kehadiran</legend>
                        <div class="radio-pills" role="radiogroup" aria-label="Kehadiran">
                            <label class="radio-pill">
                                <input type="radio" name="kehadiran" value="Hadir" checked />
                                <span class="pill-face">
                                    <span class="pill-dot" aria-hidden="true"></span>
                                    <span class="pill-label">Hadir</span>
                                </span>
                            </label>

                            <label class="radio-pill">
                                <input type="radio" name="kehadiran" value="Izin" />
                                <span class="pill-face">
                                    <span class="pill-dot" aria-hidden="true"></span>
                                    <span class="pill-label">Izin</span>
                                </span>
                            </label>

                            <label class="radio-pill">
                                <input type="radio" name="kehadiran" value="Sakit" />
                                <span class="pill-face">
                                    <span class="pill-dot" aria-hidden="true"></span>
                                    <span class="pill-label">Sakit</span>
                                </span>
                            </label>
                        </div>
                    </fieldset>

                    <!-- Yang dikerjakan hari ini -->
                    <div class="field-group">
                        <div class="label-row">
                            <label for="kegiatan" id="kegiatan-label">Yang dikerjakan hari ini</label>
                            <span class="char-count mono" id="char-count">0 / 500</span>
                        </div>
                        <textarea id="kegiatan" name="kegiatan" rows="3" maxlength="500"
                            placeholder="Contoh: Membuat desain halaman website dan mengikuti evaluasi bersama pembimbing."
                            required></textarea>
                        <p class="field-helper" id="kegiatan-helper">Tuliskan kegiatan secara singkat dan jelas.</p>
                        <p class="field-error" id="error-kegiatan" role="alert"></p>
                    </div>

                    <div id="form-feedback" class="feedback-banner" role="status" aria-live="polite" hidden></div>

                    <button type="submit" id="submit-btn" class="btn-submit">
                        <span class="btn-spinner" aria-hidden="true"></span>
                        <span class="btn-label">Kirim absen</span>
                    </button>
                </form>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="footer-inner">
            <p>&copy; 2026 Alhazen Academy &middot; Absensi &amp; kegiatan PKL</p>
        </div>
    </footer>

    <!-- Modal Pengaturan Google Spreadsheet (dibuka otomatis jika URL belum terpasang atau lewat ?setup=1) -->
    <div id="config-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modal-title" hidden>
        <div class="modal-surface">
            <div class="modal-header">
                <div>
                    <h2 id="modal-title">Hubungkan ke Google Spreadsheet</h2>
                    <p>Sambungkan form ini ke Google Spreadsheet yang sudah Anda buat menggunakan Google Apps Script.
                    </p>
                </div>
                <button type="button" id="close-config-btn" class="icon-close" aria-label="Tutup pengaturan">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <div class="modal-body">
                <div class="field-group">
                    <label for="sheet-url-input">URL Web App Google Apps Script</label>
                    <input type="url" id="sheet-url-input" placeholder="https://script.google.com/macros/s/.../exec" />
                    <p class="field-hint">URL disimpan di browser ini (<code class="inline-code">localStorage</code>)
                        atau dapat ditanam permanen di <code class="inline-code">DEFAULT_SHEET_WEBAPP_URL</code> pada
                        <code class="inline-code">app.js</code>.</p>
                </div>

                <div class="modal-actions-row">
                    <button type="button" id="save-url-btn" class="btn-modal-primary">Simpan URL</button>
                    <button type="button" id="test-url-btn" class="btn-modal-secondary">Uji Koneksi</button>
                    <button type="button" id="clear-url-btn" class="btn-modal-ghost">Putuskan</button>
                </div>

                <div id="modal-feedback" class="feedback-banner" role="status" aria-live="polite" hidden></div>

                <hr class="divider" />

                <div class="setup-guide">
                    <div class="guide-header">
                        <h3>Cara Hubungkan ke Spreadsheet yang Sudah Dibuat</h3>
                        <button type="button" id="copy-gas-btn" class="btn-outline-sm">Salin Kode Apps Script</button>
                    </div>
                    <ol class="guide-steps">
                        <li>Buka Google Spreadsheet yang sudah Anda buat.</li>
                        <li>Buka menu <strong>Extensions &gt; Apps Script</strong>, hapus kode bawaan, lalu tempel kode
                            di bawah ini.</li>
                        <li>Klik <strong>Deploy &gt; New deployment</strong>, pilih jenis <strong>Web app</strong>,
                            setel <em>Execute as</em> ke <strong>Me</strong> dan <em>Who has access</em> ke
                            <strong>Anyone</strong>.</li>
                        <li>Salin <strong>Web app URL</strong> yang muncul, tempel di kolom input di atas, lalu klik
                            <strong>Simpan URL</strong>.</li>
                    </ol>

                    <pre class="code-preview"><code id="gas-code-preview"></code></pre>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
        'use strict';

        // Opsional: tempel URL Web App Google Apps Script Anda di sini jika ingin aktif permanen untuk semua pengguna.
        const DEFAULT_SHEET_WEBAPP_URL = 'https://script.google.com/macros/s/AKfycbxdFE6N3_ATUJvLFPkQCbJLqamtjH_GHrS2L062yosWPniWTR85ylPWwBldBO96_BObdg/exec';

        const STORAGE_URL_KEY = 'pkl_sheet_webapp_url_v1';
        const STORAGE_LAST_NAME_KEY = 'pkl_last_nama_v1';

        const DAY_NAMES_ID = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const MONTH_NAMES_ID = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const GAS_SOURCE_CODE = `const SHEET_NAME = 'Absensi PKL';
        const SPREADSHEET_ID = '';
            const HEADERS = ['Timestamp', 'Hari', 'Tanggal', 'Nama', 'Kehadiran', 'Pekerjaan'];

            function getOrCreateSheet_() {
            const ss = SPREADSHEET_ID
                ? SpreadsheetApp.openById(SPREADSHEET_ID)
                : SpreadsheetApp.getActiveSpreadsheet();

            if (!ss) {
                throw new Error('Spreadsheet tidak ditemukan. Pastikan Apps Script dibuka dari Extensions > Apps Script di dalam Google Spreadsheet Anda, atau isi SPREADSHEET_ID.');
            }

            let sheet = ss.getSheetByName(SHEET_NAME);
            if (!sheet) {
                sheet = ss.insertSheet(SHEET_NAME);
            }
            if (sheet.getLastRow() === 0) {
                sheet.appendRow(HEADERS);
                const headerRange = sheet.getRange(1, 1, 1, HEADERS.length);
                headerRange
                .setFontWeight('bold')
                .setBackground('#007653')
                .setFontColor('#ffffff');
                sheet.setFrozenRows(1);
                sheet.setColumnWidth(1, 165);
                sheet.setColumnWidth(2, 100);
                sheet.setColumnWidth(3, 120);
                sheet.setColumnWidth(4, 200);
                sheet.setColumnWidth(5, 110);
                sheet.setColumnWidth(6, 380);
            }
            return sheet;
            }

            function setupTabel() {
            const sheet = getOrCreateSheet_();
            Logger.log('Tabel siap di tab: ' + sheet.getName());
            }

            function jsonResponse_(obj) {
            return ContentService
                .createTextOutput(JSON.stringify(obj))
                .setMimeType(ContentService.MimeType.JSON);
            }

            function doPost(e) {
            try {
                let data = {};
                if (e && e.postData && e.postData.contents) {
                data = JSON.parse(e.postData.contents);
                } else if (e && e.parameter) {
                data = e.parameter;
                }

                const hari = String(data.hari || '').trim();
                const tanggal = String(data.tanggal || '').trim();
                const nama = String(data.nama || '').trim();
                const kehadiran = String(data.kehadiran || '').trim();
                const pekerjaan = String(data.pekerjaan || data.kegiatan || '').trim();
                const timestamp = String(data.timestamp || new Date().toISOString());

                if (!hari || !nama || !kehadiran || !pekerjaan) {
                return jsonResponse_({
                    status: 'error',
                    message: 'Field hari, nama, kehadiran, dan pekerjaan wajib diisi.'
                });
                }

                const sheet = getOrCreateSheet_();
                sheet.appendRow([timestamp, hari, tanggal, nama, kehadiran, pekerjaan]);

                return jsonResponse_({
                status: 'ok',
                message: 'Data absensi berhasil ditambahkan ke Spreadsheet.'
                });
            } catch (err) {
                return jsonResponse_({
                status: 'error',
                message: err && err.message ? err.message : 'Terjadi kesalahan Apps Script.'
                });
            }
            }

            function doGet(e) {
            try {
                const sheet = getOrCreateSheet_();
                const action = (e && e.parameter && e.parameter.action) ? e.parameter.action : 'list';

                if (action === 'ping') {
                return jsonResponse_({
                    status: 'ok',
                    sheetName: sheet.getName(),
                    totalRows: Math.max(0, sheet.getLastRow() - 1)
                });
                }

                const lastRow = sheet.getLastRow();
                if (lastRow <= 1) {
                return jsonResponse_({ status: 'ok', entries: [] });
                }

                const startRow = Math.max(2, lastRow - 99);
                const numRows = lastRow - startRow + 1;
                const values = sheet.getRange(startRow, 1, numRows, HEADERS.length).getDisplayValues();

                const entries = values.reverse().map(function (row, idx) {
                return {
                    id: 'sheet-' + (lastRow - idx),
                    timestamp: row[0],
                    hari: row[1],
                    tanggal: row[2],
                    nama: row[3],
                    kehadiran: row[4],
                    pekerjaan: row[5],
                    synced: true
                };
                });

                return jsonResponse_({ status: 'ok', entries: entries });
            } catch (err) {
                return jsonResponse_({
                status: 'error',
                message: err && err.message ? err.message : 'Gagal membaca data Spreadsheet.'
                });
            }
        }`;

        // DOM References
        const form = document.getElementById('attendance-form');
        const tanggalInput = document.getElementById('tanggal');
        const dateDisplayText = document.getElementById('date-display-text');
        const datePickerTrigger = document.getElementById('date-picker-trigger');
        const namaInput = document.getElementById('nama');
        const kegiatanInput = document.getElementById('kegiatan');
        const kegiatanLabel = document.getElementById('kegiatan-label');
        const kegiatanHelper = document.getElementById('kegiatan-helper');
        const charCountEl = document.getElementById('char-count');
        const errorNamaEl = document.getElementById('error-nama');
        const errorKegiatanEl = document.getElementById('error-kegiatan');
        const formFeedbackEl = document.getElementById('form-feedback');
        const submitBtn = document.getElementById('submit-btn');
        const submitLabel = submitBtn.querySelector('.btn-label');

        // Config Modal References
        const configModal = document.getElementById('config-modal');
        const closeConfigBtn = document.getElementById('close-config-btn');
        const sheetUrlInput = document.getElementById('sheet-url-input');
        const saveUrlBtn = document.getElementById('save-url-btn');
        const testUrlBtn = document.getElementById('test-url-btn');
        const clearUrlBtn = document.getElementById('clear-url-btn');
        const modalFeedbackEl = document.getElementById('modal-feedback');
        const copyGasBtn = document.getElementById('copy-gas-btn');
        const gasCodePreview = document.getElementById('gas-code-preview');

        // Utilities
        function getLocalDateIso(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function getDayNameFromIso(isoDate) {
            if (!isoDate || !/^\d{4}-\d{2}-\d{2}$/.test(isoDate)) {
            return DAY_NAMES_ID[new Date().getDay()];
            }
            const [y, m, d] = isoDate.split('-').map(Number);
            const dt = new Date(y, m - 1, d);
            return DAY_NAMES_ID[dt.getDay()] || '-';
        }

        function formatIndoDate(isoDate) {
            if (!isoDate || !/^\d{4}-\d{2}-\d{2}$/.test(isoDate)) {
            return isoDate || '-';
            }
            const [y, m, d] = isoDate.split('-').map(Number);
            return `${d} ${MONTH_NAMES_ID[m - 1] || m} ${y}`;
        }

        function formatFullHariTanggal(isoDate) {
            const dayName = getDayNameFromIso(isoDate);
            return `${dayName}, ${formatIndoDate(isoDate)}`;
        }

        function getSheetUrl() {
            const defaultUrl = DEFAULT_SHEET_WEBAPP_URL.trim();
            if (defaultUrl) return defaultUrl;
            return (localStorage.getItem(STORAGE_URL_KEY) || '').trim();
        }

        function showFeedback(targetEl, type, message, actionConfig) {
            targetEl.className = `feedback-banner ${type}`;
            targetEl.innerHTML = '';

            const msgSpan = document.createElement('span');
            msgSpan.textContent = message;
            targetEl.appendChild(msgSpan);

            if (actionConfig && actionConfig.label && typeof actionConfig.onClick === 'function') {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'feedback-action';
            btn.textContent = actionConfig.label;
            btn.addEventListener('click', actionConfig.onClick);
            targetEl.appendChild(btn);
            }

            targetEl.hidden = false;
        }

        function hideFeedback(targetEl) {
            targetEl.hidden = true;
            targetEl.innerHTML = '';
        }

        // Date Display Sync
        function updateDateDisplay() {
            const val = tanggalInput.value || getLocalDateIso(new Date());
            tanggalInput.value = val;
            dateDisplayText.textContent = formatFullHariTanggal(val);
        }

        datePickerTrigger.addEventListener('click', () => {
            if (typeof tanggalInput.showPicker === 'function') {
            try {
                tanggalInput.showPicker();
            } catch {
                // Fallback: native input overlay handles click directly
            }
            }
        });

        function updateKegiatanPromptByStatus() {
            const selected = form.querySelector('input[name="kehadiran"]:checked');
            const status = selected ? selected.value : 'Hadir';
            if (status === 'Izin') {
            kegiatanLabel.textContent = 'Alasan izin';
            kegiatanInput.placeholder = 'Contoh: Mengurus keperluan administrasi sekolah atau acara keluarga.';
            kegiatanHelper.textContent = 'Tuliskan alasan izin secara singkat dan jelas.';
            } else if (status === 'Sakit') {
            kegiatanLabel.textContent = 'Keterangan kondisi';
            kegiatanInput.placeholder = 'Contoh: Istirahat karena demam, surat keterangan menyusul.';
            kegiatanHelper.textContent = 'Tuliskan keterangan sakit secara singkat.';
            } else {
            kegiatanLabel.textContent = 'Yang dikerjakan hari ini';
            kegiatanInput.placeholder = 'Contoh: Membuat desain halaman website dan mengikuti evaluasi bersama pembimbing.';
            kegiatanHelper.textContent = 'Tuliskan kegiatan secara singkat dan jelas.';
            }
        }

        function updateCharCount() {
            const len = kegiatanInput.value.length;
            charCountEl.textContent = `${len} / 500`;
        }

        // Spreadsheet Network Integration
        async function postEntryToSheet(entry, url) {
            const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'text/plain;charset=utf-8'
            },
            body: JSON.stringify({
                timestamp: entry.timestamp,
                hari: entry.hari,
                tanggal: entry.tanggal,
                nama: entry.nama,
                kehadiran: entry.kehadiran,
                pekerjaan: entry.pekerjaan
            })
            });

            if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();
            if (result.status !== 'ok') {
            throw new Error(result.message || 'Apps Script mengembalikan error.');
            }
            return result;
        }

        function validateForm() {
            let valid = true;
            errorNamaEl.textContent = '';
            errorKegiatanEl.textContent = '';
            namaInput.classList.remove('is-invalid');
            kegiatanInput.classList.remove('is-invalid');

            const nama = namaInput.value.trim();
            const kegiatan = kegiatanInput.value.trim();

            if (nama.length < 2) {
            errorNamaEl.textContent = 'Masukkan nama lengkap minimal 2 karakter.';
            namaInput.classList.add('is-invalid');
            valid = false;
            }

            if (kegiatan.length < 5) {
            errorKegiatanEl.textContent = 'Tuliskan kegiatan atau keterangan minimal 5 karakter.';
            kegiatanInput.classList.add('is-invalid');
            valid = false;
            }

            return valid;
        }

        // Submit Handler
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideFeedback(formFeedbackEl);

            if (!validateForm()) return;

            const sheetUrl = getSheetUrl();
            if (!sheetUrl) {
            showFeedback(
                formFeedbackEl,
                'warning',
                'Spreadsheet belum terhubung. Pasang URL Google Apps Script terlebih dahulu.',
                { label: 'Hubungkan Spreadsheet', onClick: openConfigModal }
            );
            return;
            }

            const selectedDate = tanggalInput.value || getLocalDateIso(new Date());
            const selectedStatus = form.querySelector('input[name="kehadiran"]:checked');
            const newEntry = {
            timestamp: new Date().toLocaleString('sv-SE', { timeZone: 'Asia/Jakarta' }),
            hari: getDayNameFromIso(selectedDate),
            tanggal: selectedDate,
            nama: namaInput.value.trim(),
            kehadiran: selectedStatus ? selectedStatus.value : 'Hadir',
            pekerjaan: kegiatanInput.value.trim()
            };

            localStorage.setItem(STORAGE_LAST_NAME_KEY, newEntry.nama);

            submitBtn.disabled = true;
            submitBtn.classList.add('is-loading');
            submitLabel.textContent = 'Mengirim absen...';

            try {
            await postEntryToSheet(newEntry, sheetUrl);
            showFeedback(formFeedbackEl, 'success', 'Absensi berhasil dicatat dan langsung masuk ke Google Spreadsheet.');
            kegiatanInput.value = '';
            updateCharCount();
            } catch (err) {
            showFeedback(
                formFeedbackEl,
                'error',
                `Gagal mengirim ke Spreadsheet (${err.message}). Periksa koneksi internet Anda lalu coba kirim ulang.`
            );
            } finally {
            submitBtn.disabled = false;
            submitBtn.classList.remove('is-loading');
            submitLabel.textContent = 'Kirim absen';
            }
        });

        // Form Reactivity
        tanggalInput.addEventListener('change', updateDateDisplay);
        kegiatanInput.addEventListener('input', updateCharCount);
        form.querySelectorAll('input[name="kehadiran"]').forEach((radio) => {
            radio.addEventListener('change', updateKegiatanPromptByStatus);
        });

        // Config Modal Logic
        function openConfigModal() {
            sheetUrlInput.value = getSheetUrl();
            hideFeedback(modalFeedbackEl);
            configModal.hidden = false;
            sheetUrlInput.focus();
        }

        function closeConfigModal() {
            configModal.hidden = true;
        }

        closeConfigBtn.addEventListener('click', closeConfigModal);
        configModal.addEventListener('click', (e) => {
            if (e.target === configModal) closeConfigModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !configModal.hidden) closeConfigModal();
        });

        saveUrlBtn.addEventListener('click', () => {
            const val = sheetUrlInput.value.trim();
            if (!val) {
            showFeedback(modalFeedbackEl, 'warning', 'Masukkan URL Web App Google Apps Script terlebih dahulu.');
            return;
            }
            if (!val.startsWith('https://script.google.com/')) {
            showFeedback(modalFeedbackEl, 'warning', 'URL harus berupa Web App Google Apps Script (https://script.google.com/...).');
            return;
            }
            localStorage.setItem(STORAGE_URL_KEY, val);
            showFeedback(modalFeedbackEl, 'success', 'URL Google Spreadsheet disimpan. Form siap mengirim data.');
        });

        testUrlBtn.addEventListener('click', async () => {
            const val = sheetUrlInput.value.trim();
            if (!val) {
            showFeedback(modalFeedbackEl, 'warning', 'Masukkan URL Web App sebelum menguji koneksi.');
            return;
            }

            testUrlBtn.disabled = true;
            testUrlBtn.textContent = 'Menguji...';

            try {
            const separator = val.includes('?') ? '&' : '?';
            const response = await fetch(`${val}${separator}action=ping`);
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const data = await response.json();
            if (data.status !== 'ok') throw new Error(data.message || 'Respons Apps Script gagal.');
            showFeedback(
                modalFeedbackEl,
                'success',
                `Koneksi berhasil ke sheet "${data.sheetName}" (${data.totalRows} baris tercatat).`
            );
            } catch (err) {
            showFeedback(
                modalFeedbackEl,
                'error',
                `Uji koneksi gagal (${err.message}). Pastikan Deploy Web App disetel ke "Anyone" dan halaman dibuka lewat localhost/HTTPS.`
            );
            } finally {
            testUrlBtn.disabled = false;
            testUrlBtn.textContent = 'Uji Koneksi';
            }
        });

        clearUrlBtn.addEventListener('click', () => {
            localStorage.removeItem(STORAGE_URL_KEY);
            sheetUrlInput.value = '';
            showFeedback(modalFeedbackEl, 'warning', 'Koneksi Spreadsheet diputus.');
        });

        copyGasBtn.addEventListener('click', async () => {
            try {
            await navigator.clipboard.writeText(GAS_SOURCE_CODE);
            copyGasBtn.textContent = 'Tersalin';
            setTimeout(() => {
                copyGasBtn.textContent = 'Salin Kode Apps Script';
            }, 1800);
            } catch {
            showFeedback(modalFeedbackEl, 'warning', 'Gagal menyalin otomatis. Silakan salin manual dari kotak kode di bawah.');
            }
        });

        // Init
        gasCodePreview.textContent = GAS_SOURCE_CODE;
        tanggalInput.value = getLocalDateIso(new Date());
        updateDateDisplay();
        const savedName = localStorage.getItem(STORAGE_LAST_NAME_KEY);
        if (savedName) {
            namaInput.value = savedName;
        }
        updateKegiatanPromptByStatus();
        updateCharCount();

        // Jika URL dibuka dengan ?setup=1, tampilkan modal pengaturan untuk admin
        if (new URLSearchParams(window.location.search).get('setup') === '1') {
            openConfigModal();
        }
    })();
    </script>
</body>

</html>