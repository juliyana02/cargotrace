<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy-950: #061429; --navy-800: #0e2a52;
            --accent: #1f78b4; --accent-dark: #175e8e; --accent-light: #6fc3f2;
            --text: #14233a; --muted: #6a788d; --line: #dfe5ee; --red: #d64545;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        body { font-family: "Inter", "Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif; color: var(--text); background: #fff; -webkit-font-smoothing: antialiased; }
        .shell { display: grid; grid-template-columns: 1.1fr 1fr; min-height: 100vh; }

        .hero {
            position: relative; overflow: hidden; color: #fff; padding: 48px 64px;
            background: radial-gradient(900px 520px at 12% -5%, rgba(47,143,208,.35), transparent 60%),
                        radial-gradient(700px 480px at 110% 110%, rgba(31,120,180,.30), transparent 55%),
                        linear-gradient(160deg, var(--navy-800), var(--navy-950));
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .hero::before {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px);
            background-size: 44px 44px;
            -webkit-mask-image: radial-gradient(circle at 30% 40%, #000 0%, transparent 72%);
            mask-image: radial-gradient(circle at 30% 40%, #000 0%, transparent 72%);
        }
        .hero > * { position: relative; z-index: 1; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-logo { width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #2a8fd0, #1f78b4); display: grid; place-items: center; box-shadow: 0 8px 20px rgba(31,120,180,.45); color: #fff; }
        .brand-name { font-size: 22px; font-weight: 700; }
        .hero-main { max-width: 560px; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); border-radius: 999px; padding: 6px 14px; font-size: 12.5px; font-weight: 600; color: #cfe6f7; margin-bottom: 22px; }
        .eyebrow i { width: 8px; height: 8px; border-radius: 50%; background: #3ddc97; box-shadow: 0 0 0 4px rgba(61,220,151,.2); }
        .hero h2 { font-size: 38px; line-height: 1.15; font-weight: 800; letter-spacing: -.5px; }
        .hero h2 span { color: var(--accent-light); }
        .hero p { margin-top: 16px; color: #b9c8de; font-size: 16px; line-height: 1.65; max-width: 480px; }

        .roles { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-top: 26px; max-width: 540px; }
        .role-card { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); border-radius: 14px; padding: 14px; }
        .role-card svg { color: var(--accent-light); }
        .role-card strong { display: block; margin-top: 8px; font-size: 14px; }
        .role-card span { display: block; margin-top: 2px; font-size: 12px; color: #9fb3cf; line-height: 1.45; }

        .route-card { margin-top: 26px; max-width: 540px; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); border-radius: 18px; padding: 16px 20px; }
        .route-top { display: flex; justify-content: space-between; align-items: center; }
        .route-no { font-size: 13px; font-weight: 600; color: #cfe6f7; }
        .route-tag { font-size: 11px; font-weight: 700; background: #1f84b8; padding: 3px 10px; border-radius: 6px; }
        .route-svg { width: 100%; height: 74px; display: block; }
        .route-svg .track { stroke: rgba(255,255,255,.2); stroke-width: 2.5; fill: none; stroke-linecap: round; }
        .route-svg .progress { stroke: var(--accent-light); stroke-width: 3; fill: none; stroke-linecap: round; stroke-dasharray: 420; stroke-dashoffset: 420; animation: draw 4.5s ease-in-out infinite; }
        @keyframes draw { 0% { stroke-dashoffset: 420; } 70%, 100% { stroke-dashoffset: 0; } }
        .route-end { display: flex; justify-content: space-between; font-size: 13px; color: #b9c8de; }
        .route-end strong { display: block; color: #fff; font-size: 15px; }
        .hero-foot { font-size: 12.5px; color: #7f95b5; }

        .panel { display: flex; align-items: center; justify-content: center; padding: 40px 32px; background: #fff; }
        .box { width: 100%; max-width: 420px; }
        .mobile-brand { display: none; align-items: center; gap: 10px; margin-bottom: 28px; font-weight: 700; font-size: 20px; }
        .mobile-brand .brand-logo { width: 36px; height: 36px; border-radius: 10px; }
        .box h1 { font-size: 28px; font-weight: 800; letter-spacing: -.4px; }
        .sub { margin-top: 8px; color: var(--muted); font-size: 15px; line-height: 1.55; }
        .alert { display: flex; gap: 10px; align-items: flex-start; margin-top: 22px; padding: 12px 14px; border-radius: 10px; background: #fdeeee; border: 1px solid #f4c7c7; color: #a32d2d; font-size: 14px; font-weight: 500; }
        .alert svg { flex: none; margin-top: 1px; }

        form { margin-top: 24px; display: flex; flex-direction: column; gap: 16px; }
        .field label { display: block; font-size: 13.5px; font-weight: 600; margin-bottom: 7px; color: #2a3a52; }
        .input { position: relative; }
        .input > svg.lead { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #8a97ab; pointer-events: none; }
        .input input { width: 100%; height: 48px; padding: 0 14px 0 44px; border: 1.5px solid var(--line); border-radius: 11px; font: inherit; font-size: 15px; color: var(--text); background: #fff; outline: none; transition: border-color .15s, box-shadow .15s; }
        .input input::placeholder { color: #a3aec0; }
        .input input:hover { border-color: #c5cfde; }
        .input input:focus { border-color: var(--accent); box-shadow: 0 0 0 4px rgba(31,120,180,.14); }
        .input input.invalid { border-color: var(--red); }
        .toggle { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); width: 38px; height: 38px; border: 0; background: none; border-radius: 8px; color: #8a97ab; cursor: pointer; display: grid; place-items: center; }
        .toggle:hover { background: #f1f4f8; color: #4a5a72; }
        .field-error { color: var(--red); font-size: 13px; margin-top: 6px; display: block; }
        .check { display: flex; align-items: center; gap: 9px; font-size: 14px; color: #3a4a62; cursor: pointer; user-select: none; }
        .check input { width: 17px; height: 17px; accent-color: var(--accent); cursor: pointer; }

        .btn { height: 50px; border: 0; border-radius: 11px; cursor: pointer; background: linear-gradient(180deg, #2487c6, var(--accent-dark)); color: #fff; font: inherit; font-size: 15.5px; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 10px; box-shadow: 0 8px 18px rgba(31,120,180,.32); transition: filter .15s, transform .1s; }
        .btn:hover { filter: brightness(1.06); }
        .btn:active { transform: translateY(1px); }
        .btn[disabled] { opacity: .8; cursor: progress; }
        .spinner { width: 18px; height: 18px; border-radius: 50%; border: 2.5px solid rgba(255,255,255,.4); border-top-color: #fff; animation: spin .7s linear infinite; display: none; }
        .btn.loading .spinner { display: block; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .demo { margin-top: 24px; padding: 14px 16px; border-radius: 12px; background: #f3f7fb; border: 1px dashed #bcd2e6; }
        .demo-title { font-size: 12.5px; font-weight: 700; color: #3a4a62; text-transform: uppercase; letter-spacing: .6px; margin-bottom: 10px; }
        .demo-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
        .demo-grid button { border: 1px solid #c3d6e8; background: #fff; color: var(--accent-dark); font: inherit; font-size: 13px; font-weight: 600; padding: 9px 6px; border-radius: 9px; cursor: pointer; }
        .demo-grid button:hover { background: #eaf3fa; }
        .demo small { display: block; margin-top: 10px; color: var(--muted); font-size: 12.5px; }
        .switch { margin-top: 22px; text-align: center; font-size: 14px; color: var(--muted); }
        .switch a { color: var(--accent-dark); font-weight: 700; text-decoration: none; }
        .switch a:hover { text-decoration: underline; }
        .two { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

        @media (max-width: 960px) {
            .shell { grid-template-columns: 1fr; }
            .hero { display: none; }
            .mobile-brand { display: flex; }
            .panel { align-items: flex-start; padding-top: 48px; }
        }
        @media (max-width: 480px) { .two { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="shell">
    <section class="hero">
        <div class="brand">
            <span class="brand-logo"><x-icon name="ship" :size="24" /></span>
            <span class="brand-name">CargoTrace</span>
        </div>

        <div class="hero-main">
            <span class="eyebrow"><i></i> Sistem pelacakan pengiriman barang</span>
            <h2>Satu platform untuk <span>seluruh alur pengiriman barang.</span></h2>
            <p>Kelola pengiriman, pantau status secara real-time, tangani kendala, dan hasilkan laporan yang terstruktur dalam satu dashboard.</p>

            <div class="roles">
                <div class="role-card"><x-icon name="chart" :size="20" /><strong>Admin</strong><span>Kelola data, kurir, dan laporan</span></div>
                <div class="role-card"><x-icon name="box" :size="20" /><strong>Pelanggan</strong><span>Kirim dan lacak paket</span></div>
                <div class="role-card"><x-icon name="building" :size="20" /><strong>Staf Gudang</strong><span>Catat paket masuk dan keluar hub</span></div>
                <div class="role-card"><x-icon name="truck" :size="20" /><strong>Kurir</strong><span>Terima tugas dan update status</span></div>
            </div>

            <div class="route-card">
                <div class="route-top">
                    <span class="route-no">SHP-2026-000128</span>
                    <span class="route-tag">IN TRANSIT</span>
                </div>
                <svg class="route-svg" viewBox="0 0 420 74" fill="none" aria-hidden="true">
                    <path class="track" d="M30 50 C 150 4, 260 78, 390 24"/>
                    <path class="progress" d="M30 50 C 150 4, 260 78, 390 24"/>
                    <circle cx="30" cy="50" r="7" fill="#6fc3f2"/>
                    <circle cx="390" cy="24" r="7" fill="#fff"/>
                </svg>
                <div class="route-end">
                    <div><strong>Medan</strong>Asal</div>
                    <div style="text-align:right"><strong>Jakarta</strong>Tujuan</div>
                </div>
            </div>
        </div>

        <div class="hero-foot">&copy; {{ date('Y') }} CargoTrace &middot; Proyek UAS Web Programming</div>
    </section>

    <section class="panel">
        <div class="box">
            <div class="mobile-brand">
                <span class="brand-logo"><x-icon name="ship" :size="20" /></span>
                CargoTrace
            </div>
            @yield('panel')
        </div>
    </section>
</div>

<script>
    (function () {
        document.querySelectorAll('.toggle[data-target]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.querySelector(btn.getAttribute('data-target'));
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.style.color = show ? '#1f78b4' : '';
            });
        });

        document.querySelectorAll('form[data-loading]').forEach(function (form) {
            var btn = form.querySelector('button[type="submit"]');
            var label = btn.querySelector('.btn-text');
            form.addEventListener('submit', function (e) {
                var ok = true;
                form.querySelectorAll('input[required]').forEach(function (el) {
                    if (!el.value.trim()) { el.classList.add('invalid'); ok = false; }
                });
                if (!ok) { e.preventDefault(); return; }
                btn.classList.add('loading');
                btn.disabled = true;
                label.textContent = 'Memproses...';
            });
            form.querySelectorAll('input').forEach(function (el) {
                el.addEventListener('input', function () { el.classList.remove('invalid'); });
            });
        });
    })();
</script>
@stack('scripts')
</body>
</html>
