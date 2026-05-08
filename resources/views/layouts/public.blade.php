<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kilimanjaro Conference Facilities')</title>
    <style>
        :root {
            --ink: #172026;
            --muted: #61707c;
            --line: #dbe5e8;
            --paper: #ffffff;
            --soft: #f5f8f8;
            --soft-2: #eaf2f1;
            --accent: #0b7f86;
            --accent-dark: #07555c;
            --warm: #b8632f;
            --success: #177245;
            --danger: #a33131;
            --shadow: 0 18px 55px rgba(21, 43, 48, .12);
        }

        * { box-sizing: border-box; }
        body { margin: 0; color: var(--ink); background: var(--soft); font-family: Arial, Helvetica, sans-serif; line-height: 1.6; }
        a { color: inherit; text-decoration: none; }
        .topbar { position: sticky; top: 0; z-index: 10; border-bottom: 1px solid rgba(219, 229, 232, .9); background: rgba(255, 255, 255, .94); backdrop-filter: blur(12px); }
        .nav { max-width: 1180px; min-height: 70px; margin: 0 auto; padding: 0 22px; display: flex; align-items: center; justify-content: space-between; gap: 18px; }
        .brand { display: inline-flex; align-items: center; gap: 10px; font-weight: 800; }
        .brand span { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 8px; color: #fff; background: var(--accent-dark); }
        .nav-links { display: flex; align-items: center; gap: 8px; color: var(--muted); font-weight: 700; }
        .nav-links a { padding: 8px 10px; border-radius: 7px; }
        .nav-links a:hover { color: var(--accent-dark); background: #dff3f1; }
        .nav-links .nav-cta { color: #fff; background: var(--accent); }
        .nav-links .nav-cta:hover { color: #fff; background: var(--accent-dark); }
        .hero { position: relative; min-height: 500px; display: grid; align-items: end; padding: 88px 22px 54px; color: #fff; background: linear-gradient(90deg, rgba(23,32,38,.68), rgba(23,32,38,.24)), url("{{ asset('assests/images/kilim.jpeg') }}") center / cover no-repeat; }
        .hero-inner, .section { max-width: 1180px; width: 100%; margin: 0 auto; }
        .hero h1 { max-width: 820px; margin: 0 0 14px; font-size: clamp(2.25rem, 5vw, 4.45rem); line-height: 1.02; }
        .hero p { max-width: 700px; margin: 0; font-size: 1.1rem; }
        .hero-actions, .trust-row, .stat-row { display: flex; flex-wrap: wrap; gap: 12px; }
        .hero-actions { margin-top: 28px; }
        .trust-row { margin-top: 28px; }
        .trust-row span, .badge { display: inline-flex; align-items: center; padding: 6px 9px; border-radius: 999px; color: var(--accent-dark); background: #dff3f1; font-size: .84rem; font-weight: 800; }
        .hero .trust-row span { color: #fff; background: rgba(255,255,255,.18); backdrop-filter: blur(6px); }
        .section { padding: 38px 22px 64px; }
        .section-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; margin-bottom: 22px; }
        .section-head h2 { margin: 0 0 6px; font-size: 1.9rem; line-height: 1.2; }
        .section-head p { margin: 0; color: var(--muted); }
        .stat-row { align-items: center; }
        .stat { min-width: 130px; padding: 12px 14px; border: 1px solid var(--line); border-radius: 8px; background: #fff; box-shadow: 0 10px 24px rgba(21,43,48,.05); }
        .stat b { display: block; font-size: 1.45rem; line-height: 1; }
        .stat span { color: var(--muted); font-size: .86rem; font-weight: 700; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .card, .panel, .booking-card { border: 1px solid var(--line); border-radius: 8px; background: #fff; box-shadow: 0 10px 30px rgba(21, 43, 48, .07); }
        .card { overflow: hidden; transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease; }
        .card:hover { transform: translateY(-3px); border-color: #bfd3d6; box-shadow: var(--shadow); }
        .card-image { min-height: 180px; background: url("{{ asset('assests/images/kili.jpeg') }}") center / cover no-repeat; }
        .card:nth-child(2n) .card-image { background-image: url("{{ asset('assests/images/kilma.jpeg') }}"); }
        .card:nth-child(3n) .card-image { background-image: url("{{ asset('assests/images/kilim.jpeg') }}"); }
        .card-body, .panel, .booking-card { padding: 22px; }
        .card h2, .card h3, .panel h2, .panel h3, .booking-card h3 { margin: 0 0 8px; line-height: 1.2; }
        .muted { color: var(--muted); }
        .button { min-height: 44px; display: inline-flex; align-items: center; justify-content: center; padding: 10px 14px; border: 0; border-radius: 7px; color: #fff; background: var(--accent); cursor: pointer; font: inherit; font-weight: 800; }
        .button:hover { background: var(--accent-dark); }
        .button.secondary { color: var(--ink); background: #fff; border: 1px solid rgba(255,255,255,.72); }
        .button.secondary:hover { color: var(--accent-dark); background: #f5fbfa; }
        .button.block { width: 100%; }
        .event-types { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 18px; }
        .event-types span { padding: 7px 9px; border-radius: 999px; color: var(--muted); background: var(--soft); font-size: .84rem; font-weight: 800; }
        .facility-list { display: grid; gap: 18px; }
        .facility-item { display: grid; grid-template-columns: minmax(0, 1fr) minmax(320px, .58fr); gap: 22px; align-items: start; }
        .facility-media { min-height: 190px; margin: -22px -22px 20px; background: linear-gradient(180deg, rgba(23,32,38,.08), rgba(23,32,38,.18)), url("{{ asset('assests/images/kili.jpeg') }}") center / cover no-repeat; }
        .facility-item:nth-child(2n) .facility-media { background-image: linear-gradient(180deg, rgba(23,32,38,.08), rgba(23,32,38,.18)), url("{{ asset('assests/images/kilma.jpeg') }}"); }
        .facility-item:nth-child(3n) .facility-media { background-image: linear-gradient(180deg, rgba(23,32,38,.08), rgba(23,32,38,.18)), url("{{ asset('assests/images/kilim.jpeg') }}"); }
        .details-list { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin: 18px 0 0; }
        .details-list div { padding: 12px; border-radius: 8px; background: var(--soft); }
        .details-list span { display: block; color: var(--muted); font-size: .82rem; font-weight: 800; }
        .details-list b { display: block; margin-top: 2px; }
        label { display: block; margin-bottom: 7px; color: var(--muted); font-weight: 700; }
        input, textarea, select { width: 100%; min-height: 42px; border: 1px solid var(--line); border-radius: 7px; padding: 10px 12px; color: var(--ink); background: #fbfdfd; font: inherit; transition: border-color .16s ease, box-shadow .16s ease, background .16s ease; }
        input:focus, textarea:focus, select:focus { outline: 0; border-color: var(--accent); background: #fff; box-shadow: 0 0 0 4px rgba(11,127,134,.12); }
        textarea { min-height: 86px; resize: vertical; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .form-group { margin-bottom: 12px; }
        .booking-card { position: sticky; top: 92px; }
        .booking-card p { margin: 0 0 16px; }
        .alert { margin-bottom: 18px; padding: 12px 14px; border-radius: 7px; font-weight: 700; }
        .alert-success { color: #0d5132; background: #e6f4ec; border: 1px solid #b9e2cb; }
        .alert-danger { color: var(--danger); background: #faeaea; border: 1px solid #edc2c2; }
        .footer { padding: 30px 22px; color: var(--muted); background: #fff; border-top: 1px solid var(--line); }
        .footer div { max-width: 1180px; margin: 0 auto; display: flex; justify-content: space-between; gap: 16px; }
        @media (max-width: 980px) {
            .grid, .facility-item { grid-template-columns: 1fr; }
            .booking-card { position: static; }
            .section-head { align-items: flex-start; flex-direction: column; }
        }
        @media (max-width: 680px) {
            .hero { min-height: 440px; padding-top: 64px; }
            .nav { align-items: flex-start; flex-direction: column; padding-top: 14px; padding-bottom: 14px; }
            .nav-links { width: 100%; flex-wrap: wrap; }
            .form-grid, .details-list { grid-template-columns: 1fr; }
            .button { width: 100%; }
            .footer div { flex-direction: column; }
        }
    </style>
</head>
<body>
<header class="topbar">
    <nav class="nav">
        <a href="{{ route('public.facilities.index') }}" class="brand"><span>KF</span>Kilimanjaro Conference Rooms</a>
        <div class="nav-links">
            <a href="{{ route('public.facilities.index') }}">Available Companies</a>
            <a href="{{ route('login') }}" class="nav-cta">Provider Login</a>
        </div>
    </nav>
</header>

@yield('hero')

<main class="section">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
    @yield('content')
</main>

<footer class="footer">
    <div>
        <strong>Kilimanjaro Conference Room Booking</strong>
        <span>Find companies, compare rooms, and request bookings.</span>
    </div>
</footer>
</body>
</html>
