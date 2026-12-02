<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Academy - Alhazen Academy</title>
    <style>
        /* Reset & Variabel Warna */
        :root {
            --emerald-dark: #032b1e;
            --emerald-mid: #0b5d42;
            --emerald-accent: #10b981;
            --text-primary: #ffffff;
            --text-secondary: rgba(255, 255, 255, 0.78);
            --text-muted: rgba(255, 255, 255, 0.55);
            --glass-bg: rgba(7, 45, 33, 0.55);
            --glass-border: rgba(255, 255, 255, 0.18);
            --glass-active-bg: rgba(22, 133, 96, 0.65);
            --glass-active-border: rgba(52, 211, 153, 0.65);
            --radius-md: 12px;
            --radius-pill: 999px;
            --transition: 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif;
            background-color: #050a08;
            color: var(--text-primary);
            overflow: hidden;
        }

        /* Container Utama (Mobile-First: Full Viewport) */
        .video-survey-container {
            position: relative;
            width: 100vw;
            height: 100dvh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            background: #000;
        }

        /* Layer 1: Video Media */
        .video-stage {
            position: absolute;
            inset: 0;
            z-index: 1;
        }

        .video-media {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            background: #000;
        }

        /* Layer 2: Backdrops */
        .ui-backdrop {
            position: absolute;
            inset: 0;
            z-index: 2;
            pointer-events: none;
            background: linear-gradient(to bottom,
                    rgba(0, 0, 0, 0.55) 0%,
                    rgba(0, 0, 0, 0) 25%,
                    rgba(0, 0, 0, 0) 65%,
                    rgba(0, 0, 0, 0.75) 100%);
        }

        /* Gradient hijau saat pertanyaan muncul (Mobile: dari bawah ke atas) */
        .question-backdrop {
            position: absolute;
            inset: 0;
            z-index: 3;
            pointer-events: none;
            opacity: 0;
            transition: opacity var(--transition);
            background: linear-gradient(to top,
                    rgba(3, 43, 30, 0.96) 0%,
                    rgba(6, 68, 48, 0.85) 45%,
                    rgba(6, 68, 48, 0) 80%);
        }

        .video-survey-container.is-paused .question-backdrop {
            opacity: 1;
        }

        /* Layer 3: Header / Top Bar */
        .top-bar {
            position: relative;
            z-index: 10;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .brand-logo {
            height: 34px;
            width: auto;
            border-radius: 6px;
        }

        .brand-name {
            font-size: 0.85rem;
            font-weight: 600;
            line-height: 1.15;
        }

        .status-badge {
            background: rgba(6, 54, 38, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
            padding: 6px 12px;
            border-radius: var(--radius-pill);
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            color: #d1fae5;
        }

        .video-meta {
            width: 100%;
            order: 3;
            text-align: left;
            margin-top: 2px;
        }

        .video-title {
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .video-subtitle {
            font-size: 0.78rem;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        /* Layer 4: Konten Utama */
        .stage-content {
            position: relative;
            z-index: 10;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 0 16px 20px;
        }

        /* Layer 0: Overlay Mulai (gesture browser untuk autoplay bersuara) */
        .start-overlay {
            position: absolute;
            inset: 0;
            z-index: 20;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            background: rgba(3, 43, 30, 0.72);
            backdrop-filter: blur(6px);
            cursor: pointer;
            transition: opacity var(--transition);
        }

        .start-overlay.is-hidden {
            opacity: 0;
            pointer-events: none;
        }

        .start-logo {
            height: 56px;
            width: auto;
        }

        .start-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 32px;
            border-radius: var(--radius-pill);
            border: 1px solid var(--glass-active-border);
            background: var(--glass-active-bg);
            backdrop-filter: blur(12px);
            color: var(--text-primary);
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .start-btn:hover {
            background: rgba(22, 133, 96, 0.85);
        }

        .start-btn:active {
            transform: scale(0.97);
        }

        /* Subtitle Video */
        .caption-box {
            margin-bottom: 12px;
            transition: opacity var(--transition), transform var(--transition);
        }

        .caption-text {
            font-size: 1.1rem;
            font-weight: 600;
            line-height: 1.35;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.55);
        }

        /* Di mobile, sembunyikan subtitle saat panel pertanyaan muncul agar tidak bertumpuk */
        .video-survey-container.is-paused .caption-box {
            opacity: 0;
            transform: translateY(8px);
            pointer-events: none;
            position: absolute;
        }

        /* Panel Pertanyaan */
        .question-panel {
            width: 100%;
            opacity: 0;
            transform: translateY(24px);
            pointer-events: none;
            transition: opacity var(--transition), transform var(--transition);
        }

        .video-survey-container.is-paused .question-panel:not(.panel-hidden) {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .question-panel.panel-hidden {
            display: none;
        }

        .question-eyebrow {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            color: #a7f3d0;
            margin-bottom: 6px;
        }

        .question-heading {
            font-size: 1.65rem;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 10px;
        }

        .question-desc {
            font-size: 0.85rem;
            line-height: 1.45;
            color: var(--text-secondary);
            margin-bottom: 18px;
        }

        /* Daftar Tombol Pilihan */
        .options-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .option-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: var(--radius-md);
            border: 1px solid var(--glass-border);
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            color: var(--text-primary);
            font-size: 0.95rem;
            font-weight: 500;
            text-align: left;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.15s ease;
        }

        .option-btn:hover {
            background: rgba(16, 102, 74, 0.55);
            border-color: rgba(255, 255, 255, 0.35);
        }

        .option-btn:active {
            transform: scale(0.985);
        }

        .option-btn.is-selected {
            background: var(--glass-active-bg);
            border-color: var(--glass-active-border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .option-key {
            font-weight: 700;
            font-size: 0.9rem;
            color: #d1fae5;
            min-width: 18px;
        }

        /* Input isian singkat */
        .answer-input {
            width: 100%;
            padding: 14px 16px;
            border-radius: var(--radius-md);
            border: 1px solid var(--glass-border);
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            color: var(--text-primary);
            font-size: 0.95rem;
            outline: none;
            margin-bottom: 12px;
        }

        .answer-input::placeholder {
            color: var(--text-muted);
        }

        .answer-input:focus {
            border-color: var(--glass-active-border);
        }

        /* Tombol aksi (Simpan & Lanjut / Kirim) */
        .action-btn {
            width: 100%;
            margin-top: 12px;
            padding: 14px 16px;
            border: 0;
            border-radius: var(--radius-md);
            background: var(--emerald-accent);
            color: var(--emerald-dark);
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: filter 0.2s ease, transform 0.15s ease;
        }

        .action-btn:hover {
            filter: brightness(1.08);
        }

        .action-btn:active {
            transform: scale(0.985);
        }

        .action-btn:disabled {
            background: rgba(255, 255, 255, 0.15);
            color: var(--text-muted);
            cursor: not-allowed;
        }

        .form-error {
            display: none;
            margin-top: 10px;
            font-size: 0.82rem;
            color: #fca5a5;
            text-align: center;
        }

        /* Layer 5: Footer / Controls */
        .bottom-bar {
            position: relative;
            z-index: 10;
            padding: 0 16px 16px;
        }

        .progress-track {
            width: 100%;
            height: 3px;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 2px;
            margin-bottom: 12px;
            overflow: hidden;
            cursor: pointer;
        }

        .progress-fill {
            height: 100%;
            background: var(--emerald-accent);
            border-radius: 2px;
            width: 0%;
        }

        .controls-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.78rem;
            color: var(--text-secondary);
        }

        .controls-left,
        .controls-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .controls-center {
            display: none;
            /* Disembunyikan di layar mobile agar tidak sesak */
        }

        .control-btn {
            background: none;
            border: none;
            color: inherit;
            font: inherit;
            cursor: pointer;
            padding: 2px 4px;
        }

        .control-btn:hover {
            color: var(--text-primary);
        }

        .control-btn svg {
            display: block;
        }

        /* =========================================
        TABLET & DESKTOP (>= 768px)
        Menyesuaikan persis dengan layout Figma
        ========================================= */
        @media (min-width: 768px) {
            /* Desktop: video utuh tanpa crop (letterbox), bar tertutup UI gelap */
            .video-media {
                object-fit: contain;
                object-position: center;
            }

            .top-bar {
                flex-wrap: nowrap;
                padding: 24px 36px;
            }

            .video-meta {
                width: auto;
                order: 0;
                text-align: center;
                margin-top: 0;
            }

            .video-title {
                font-size: 1.5rem;
            }

            .video-subtitle {
                font-size: 0.9rem;
            }

            /* Gradient hijau dari kanan ke kiri */
            .question-backdrop {
                background: linear-gradient(to left,
                        rgba(3, 43, 30, 0.95) 0%,
                        rgba(6, 78, 55, 0.82) 38%,
                        rgba(6, 78, 55, 0) 68%);
            }

            .stage-content {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 0 48px 24px;
            }

            /* Subtitle tetap tampil di kiri bawah pada desktop */
            .caption-box {
                align-self: flex-end;
                max-width: 380px;
                margin-bottom: 16px;
            }

            .caption-text {
                font-size: 1.45rem;
            }

            .video-survey-container.is-paused .caption-box {
                opacity: 1;
                transform: none;
                position: static;
            }

            /* Panel pertanyaan di sisi kanan */
            .question-panel {
                width: 380px;
                margin-left: auto;
                transform: translateX(24px);
            }

            .video-survey-container.is-paused .question-panel:not(.panel-hidden) {
                transform: translateX(0);
            }

            .question-heading {
                font-size: 2.35rem;
            }

            .question-desc {
                font-size: 0.92rem;
                margin-bottom: 24px;
            }

            .option-btn {
                padding: 18px 20px;
                font-size: 1rem;
            }

            .bottom-bar {
                padding: 0 36px 24px;
            }

            .controls-center {
                display: block;
                opacity: 0;
                transition: opacity var(--transition);
            }

            .video-survey-container.is-paused .controls-center {
                opacity: 1;
            }
        }
    </style>
</head>

<body>

    <div class="video-survey-container" id="surveyContainer">

        <!-- Overlay Mulai: klik = gestur browser -> video mulai bersuara -->
        <div class="start-overlay" id="startOverlay">
            <img src="{{ asset('assets/foot-logo-new.webp') }}" alt="Alhazen Academy" class="start-logo">
            <button type="button" class="start-btn" id="startBtn">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <polygon points="6 3 20 12 6 21 6 3" />
                </svg>
                Mulai Tonton
            </button>
        </div>

        <!-- Layer 1: Video Background -->
        <div class="video-stage">
            <video id="video" class="video-media" playsinline preload="metadata"></video>
        </div>

        <!-- Layer 2: Gradient Overlay -->
        <div class="ui-backdrop"></div>
        <div class="question-backdrop"></div>

        <!-- Layer 3: Header / Top Bar -->
        <header class="top-bar">
            <div class="brand">
                <img src="{{ asset('assets/foot-logo-new.webp') }}" alt="Alhazen Academy" class="brand-logo">
            </div>

            <div class="video-meta">
                <h1 class="video-title">Survey Academy</h1>
                <p class="video-subtitle">Kenali pengalaman belajar bersama Alhazen Academy</p>
            </div>

            <div class="status-badge">
                <span id="badgeText">JAWABAN 0/0</span>
            </div>
        </header>

        <!-- Layer 4: Konten Utama (Subtitle & Panel Pertanyaan) -->
        <main class="stage-content">

            <!-- Subtitle Video -->
            <div class="caption-box">
                <p class="caption-text" id="captionText">Tonton video dan jawab pertanyaan yang muncul.</p>
            </div>

            <!-- Panel Pertanyaan Interaktif -->
            <section class="question-panel panel-hidden" id="questionPanel" aria-live="polite">
                <span class="question-eyebrow">SEKARANG GILIRANMU</span>
                <h2 class="question-heading" id="q-text"></h2>
                <p class="question-desc" id="q-desc"></p>

                <div class="options-list" id="q-options" role="radiogroup" aria-label="Pilihan jawaban"></div>

                <input type="text" class="answer-input" id="q-input" maxlength="200" style="display:none"
                    placeholder="Tulis jawabanmu...">

                <button type="button" class="action-btn" id="q-save" disabled>Simpan & Lanjut</button>
            </section>

            <!-- Panel Identitas (muncul setelah semua terjawab + video habis) -->
            <section class="question-panel panel-hidden" id="finalPanel">
                <span class="question-eyebrow">HAMPIR SELESAI</span>
                <h2 class="question-heading">Isi data diri</h2>
                <p class="question-desc">Semua pertanyaan sudah terjawab. Isi data berikut untuk mengirim jawabanmu.
                </p>

                <input type="text" class="answer-input" id="nama" maxlength="100" placeholder="Nama lengkap">
                <input type="text" class="answer-input" id="no_wa" maxlength="20" placeholder="No WhatsApp (08xxxxxx)">
                <button type="button" class="action-btn" id="btn-submit">Kirim Jawaban</button>
                <div class="form-error" id="submit-error"></div>
            </section>

            <!-- Panel Terima Kasih -->
            <section class="question-panel panel-hidden" id="donePanel">
                <span class="question-eyebrow">SELESAI</span>
                <h2 class="question-heading">Terima kasih!</h2>
                <p class="question-desc">Jawaban kamu sudah terkirim. Sampai jumpa di pertemuan berikutnya.</p>
            </section>

        </main>

        <!-- Layer 5: Footer / Video Controls -->
        <footer class="bottom-bar">
            <!-- Progress Bar -->
            <div class="progress-track" id="progressTrack">
                <div class="progress-fill" id="progressFill"></div>
            </div>

            <!-- Baris Kontrol -->
            <div class="controls-row">
                <div class="controls-left">
                    <button type="button" class="control-btn" id="togglePlayBtn" title="Putar / Jeda">▶</button>
                    <span class="time-display" id="timeDisplay">00:00 / 00:00</span>
                    <button type="button" class="control-btn" id="resetBtn" title="Mulai dari awal"
                        style="display:none">Mulai dari awal</button>
                </div>

                <div class="controls-center">
                    <span class="pause-status">Video dijeda • Menunggu jawabanmu</span>
                </div>

                <div class="controls-right">
                    <button type="button" class="control-btn" id="muteBtn" title="Aktifkan / matikan suara"
                        aria-label="Suara"></button>
                    <button type="button" class="control-btn" id="fsBtn" title="Layar penuh" aria-label="Layar penuh">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 3H5a2 2 0 0 0-2 2v3" />
                            <path d="M21 8V5a2 2 0 0 0-2-2h-3" />
                            <path d="M3 16v3a2 2 0 0 0 2 2h3" />
                            <path d="M16 21h3a2 2 0 0 0 2-2v-3" />
                        </svg>
                    </button>
                </div>
            </div>
        </footer>

    </div>

    <script>
        /* ==================================================================
         * KONFIGURASI — ISI SENDIRI
         * ================================================================== */

        // Path file video (asset() di-resolve Blade).
        const VIDEO_SRC = '{{ asset('assets/custom/survey-video/video-test.mp4') }}';

        // URL Apps Script deployment (/exec). Kosongkan = tombol Kirim hanya menampilkan pesan.
        const SUBMIT_URL = 'https://script.google.com/macros/s/AKfycbzFqY4kTCLnR5bETCJeyUAeWaA--Bz1DY_SMSONyKQ2Aswg99uiTkXm2lbNPwu7HlHQ/exec'; // contoh: 'https://script.google.com/macros/s/XXXX/exec'

        // Daftar pertanyaan. detik = waktu video (dalam DETIK) saat video berhenti.
        // tipe: 'pg' (pilihan ganda) atau 'isian'
        // key  = nama payload yang dikirim ke Sheet (samakan dengan key di CONFIG Apps Script)
        const QUESTIONS = [
            {
                id: 'q1',
                key: 'q1',
                detik: 7, // video berhenti di detik ke-7
                tipe: 'isian',
                pertanyaan: 'Sudahkah ayah dan bunda punya rencana untuk kegiatan liburan anak tahun ini?',
                desc: 'Tulis jawabanmu dalam satu kalimat singkat.',
            },
            // {
            //     id: 'q2',
            //     key: 'q2',
            //     detik: 15, // CONTOH: berhenti di detik ke-15
            //     tipe: 'isian',
            //     pertanyaan: 'Pertanyaan isian singkat?',
            //     desc: 'Tulis jawabanmu dalam satu kalimat.',
            // },
            // Tambahkan pertanyaan lain di sini (urut sesuai detik)...
        ];

        /* ==================================================================
         * SCRIPT — tidak perlu diubah kecuali perlu
         * ================================================================== */

        const STORAGE_KEY = 'survey_video_progress'; // sessionStorage: hidup selama tab terbuka (refresh tetap lanjut, tab baru mulai bersih)
        const TOLERANSI = 0.15; // detik longgar agar trigger tidak kelewatan

        const container = document.getElementById('surveyContainer');
        const video = document.getElementById('video');
        const badgeText = document.getElementById('badgeText');
        const questionPanel = document.getElementById('questionPanel');
        const finalPanel = document.getElementById('finalPanel');
        const donePanel = document.getElementById('donePanel');
        const qText = document.getElementById('q-text');
        const qDesc = document.getElementById('q-desc');
        const qOptions = document.getElementById('q-options');
        const qInput = document.getElementById('q-input');
        const qSave = document.getElementById('q-save');
        const progressFill = document.getElementById('progressFill');
        const progressTrack = document.getElementById('progressTrack');
        const timeDisplay = document.getElementById('timeDisplay');
        const togglePlayBtn = document.getElementById('togglePlayBtn');
        const muteBtn = document.getElementById('muteBtn');
        const fsBtn = document.getElementById('fsBtn');
        const resetBtn = document.getElementById('resetBtn');
        const submitError = document.getElementById('submit-error');

        let answers = {}; // {id: jawaban}
        let activeQuestion = null;
        let popupOpen = false;
        let finished = false;

        video.src = VIDEO_SRC;

        /* ---------- state: simpan & pulihkan (localStorage) ---------- */

        function loadState() {
            try {
                const raw = sessionStorage.getItem(STORAGE_KEY);
                return raw ? JSON.parse(raw) : null;
            } catch (e) {
                return null;
            }
        }

        function saveState() {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify({
                t: video.currentTime || 0,
                answers: answers,
            }));
        }

        function clearState() {
            sessionStorage.removeItem(STORAGE_KEY);
        }

        /* ---------- util ---------- */

        function answeredCount() {
            return Object.keys(answers).length;
        }

        function nextQuestion() {
            return QUESTIONS.find(q => answers[q.id] === undefined) || null;
        }

        function formatTime(sec) {
            if (!isFinite(sec) || sec < 0) sec = 0;
            const m = Math.floor(sec / 60);
            const s = Math.floor(sec % 60);
            return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        }

        function updateBadge() {
            badgeText.textContent = 'JAWABAN ' + answeredCount() + '/' + QUESTIONS.length;
        }

        function showPanel(panel) {
            [questionPanel, finalPanel, donePanel].forEach(p => p.classList.add('panel-hidden'));
            panel.classList.remove('panel-hidden');
            container.classList.add('is-paused');
        }

        function hideAllPanels() {
            [questionPanel, finalPanel, donePanel].forEach(p => p.classList.add('panel-hidden'));
            container.classList.remove('is-paused');
        }

        function showFinalIfDone() {
            if (finished) return;
            if (answeredCount() < QUESTIONS.length) return;
            if (!video.ended) return; // tunggu video habis
            finished = true;
            popupOpen = false;
            video.pause();
            showPanel(finalPanel);
        }

        /* ---------- popup pertanyaan ---------- */

        function openPopup(q) {
            activeQuestion = q;
            popupOpen = true;
            video.pause();

            qText.textContent = q.pertanyaan;

            if (q.desc) {
                qDesc.textContent = q.desc;
                qDesc.style.display = '';
            } else {
                qDesc.textContent = '';
                qDesc.style.display = 'none';
            }

            qOptions.innerHTML = '';
            qInput.style.display = 'none';
            qOptions.style.display = 'none';
            qSave.disabled = true;

            if (q.tipe === 'pg') {
                qOptions.style.display = 'flex';
                (q.opsi || []).forEach((label, i) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'option-btn';

                    const key = document.createElement('span');
                    key.className = 'option-key';
                    key.textContent = String.fromCharCode(65 + i);

                    const text = document.createElement('span');
                    text.textContent = label;

                    btn.appendChild(key);
                    btn.appendChild(text);
                    btn.addEventListener('click', () => {
                        qOptions.querySelectorAll('.option-btn').forEach(b => b.classList.remove('is-selected'));
                        btn.classList.add('is-selected');
                        qSave.disabled = false;
                    });
                    qOptions.appendChild(btn);
                });
            } else {
                qInput.style.display = 'block';
                qInput.value = '';
                qInput.oninput = () => { qSave.disabled = qInput.value.trim() === ''; };
            }

            showPanel(questionPanel);
        }

        qSave.addEventListener('click', () => {
            if (!activeQuestion) return;

            let value;
            if (activeQuestion.tipe === 'pg') {
                const selected = qOptions.querySelector('.option-btn.is-selected');
                if (!selected) return;
                value = selected.querySelectorAll('span')[1].textContent;
            } else {
                value = qInput.value.trim();
                if (!value) return;
            }

            answers[activeQuestion.id] = value;
            saveState();
            updateBadge();
            popupOpen = false;
            activeQuestion = null;
            hideAllPanels();

            if (answeredCount() >= QUESTIONS.length && video.ended) {
                finished = true;
                showPanel(finalPanel);
                return;
            }
            video.play();
        });

        /* ---------- jeda otomatis saat tiba waktunya ---------- */

        function checkTrigger() {
            if (popupOpen || finished) return;
            const q = nextQuestion();
            if (!q) return;
            if (video.currentTime >= q.detik - TOLERANSI) {
                openPopup(q);
            }
        }

        video.addEventListener('timeupdate', () => {
            // Progress & waktu
            const dur = video.duration || 0;
            progressFill.style.width = (dur ? (video.currentTime / dur) * 100 : 0) + '%';
            timeDisplay.textContent = formatTime(video.currentTime) + ' / ' + formatTime(dur);

            checkTrigger();
        });

        video.addEventListener('seeked', checkTrigger);

        /* ---------- cegah seek maju melewati pertanyaan belum terjawab ---------- */

        function seekGuard(target) {
            const q = nextQuestion();
            const batas = q ? q.detik : (video.duration || Infinity);
            if (target > batas + TOLERANSI) {
                video.currentTime = batas; // mundur ke batas aman
            } else {
                video.currentTime = target;
            }
        }

        video.addEventListener('seeking', () => {
            if (popupOpen) {
                video.pause();
                return;
            }
            const q = nextQuestion();
            const batas = q ? q.detik : (video.duration || Infinity);
            if (video.currentTime > batas + TOLERANSI) {
                video.currentTime = batas;
            }
        });

        progressTrack.addEventListener('click', (e) => {
            if (!video.duration || popupOpen) return;
            const rect = progressTrack.getBoundingClientRect();
            const ratio = Math.min(Math.max((e.clientX - rect.left) / rect.width, 0), 1);
            seekGuard(ratio * video.duration);
        });

        video.addEventListener('ended', () => {
            showFinalIfDone();
        });

        /* ---------- kontrol bawah ---------- */

        function refreshPlayBtn() {
            togglePlayBtn.innerHTML = video.paused ? '▶' : '❚❚';
        }

        togglePlayBtn.addEventListener('click', () => {
            if (popupOpen || finished) return;
            video.paused ? video.play() : video.pause();
        });

        video.addEventListener('play', refreshPlayBtn);
        video.addEventListener('pause', refreshPlayBtn);

        // Klik video = play/pause
        video.addEventListener('click', () => {
            if (popupOpen || finished) return;
            video.paused ? video.play() : video.pause();
        });

        muteBtn.addEventListener('click', () => {
            video.muted = !video.muted;
            refreshMuteBtn();
        });

        function refreshMuteBtn() {
            muteBtn.innerHTML = video.muted
                ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg>'
                : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg>';
        }

        fsBtn.addEventListener('click', () => {
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else if (container.requestFullscreen) {
                container.requestFullscreen();
            }
        });

        /* ---------- submit final ke Apps Script ---------- */

        document.getElementById('btn-submit').addEventListener('click', async () => {
            const nama = document.getElementById('nama').value.trim();
            const noWa = document.getElementById('no_wa').value.trim();
            submitError.style.display = 'none';

            if (nama.length < 2 || noWa.length < 5) {
                submitError.textContent = 'Isi nama dan No WhatsApp dengan benar.';
                submitError.style.display = 'block';
                return;
            }

            if (!SUBMIT_URL || SUBMIT_URL.indexOf('XXXX') !== -1) {
                // Belum ada endpoint: jawaban hanya disimpan lokal (untuk testing).
                alert('SUBMIT_URL belum diisi. Jawaban tersimpan sementara di browser.');
                return;
            }

            const params = new URLSearchParams();
            params.set('nama', nama);
            params.set('no_wa', noWa);
            QUESTIONS.forEach(q => {
                if (answers[q.id] !== undefined) params.set(q.key || q.id, answers[q.id]);
            });

            const btn = document.getElementById('btn-submit');
            btn.disabled = true;
            btn.textContent = 'Mengirim...';

            try {
                const res = await fetch(SUBMIT_URL, {
                    method: 'POST',
                    body: params, // application/x-www-form-urlencoded (kontrak Apps Script)
                });
                const data = await res.json();
                if (data.result === 'success' || data.ok === true) {
                    clearState();
                    finished = true;
                    showPanel(donePanel);
                } else {
                    throw new Error(data.message || 'Gagal mengirim jawaban.');
                }
            } catch (e) {
                submitError.textContent = e.message || 'Gagal mengirim. Coba lagi.';
                submitError.style.display = 'block';
                btn.disabled = false;
                btn.textContent = 'Kirim Jawaban';
            }
        });

        /* ---------- reset manual ---------- */

        resetBtn.addEventListener('click', () => {
            if (confirm('Hapus jawaban dan mulai video dari awal?')) {
                clearState();
                location.reload();
            }
        });

        /* ---------- overlay Mulai Tonton ---------- */

        const startOverlay = document.getElementById('startOverlay');

        function startSurvey() {
            video.muted = false;
            refreshMuteBtn();
            startOverlay.classList.add('is-hidden');

            Promise.resolve(video.play())
                .then(() => {
                    // GTM: event awal tonton (hanya bila benar-benar mulai)
                    window.dataLayer = window.dataLayer || [];
                    window.dataLayer.push({ event: 'survey_start' });
                })
                .catch(() => {
                    // Gagal diputar (mis. tab background) -> overlay muncul lagi
                    startOverlay.classList.remove('is-hidden');
                });
        }

        startOverlay.addEventListener('click', startSurvey);

        /* ---------- init ---------- */

        (function init() {
            updateBadge();
            refreshPlayBtn();
            refreshMuteBtn();
            localStorage.removeItem(STORAGE_KEY); // sisa state versi lama, tidak dipakai lagi

            const state = loadState();
            if (state && state.answers) {
                answers = state.answers;
                updateBadge();
                resetBtn.style.display = '';
                video.addEventListener('loadedmetadata', () => {
                    if (!state.t) return;
                    const q = nextQuestion();
                    if (q && state.t >= q.detik - TOLERANSI) {
                        // posisi tepat di/di depan pertanyaan belum terjawab -> langsung ke sana,
                        // checkTrigger (seeked/timeupdate) akan memunculkan popup kembali
                        video.currentTime = q.detik;
                    } else {
                        video.currentTime = state.t;
                    }
                }, { once: true });
            }
        })();
    </script>
</body>

</html>
