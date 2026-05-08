<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Conference Facility Booking</title>
    <style>
        :root {
            --ink: #172026;
            --muted: #61707c;
            --line: #dbe5e8;
            --paper: #ffffff;
            --soft: #f5f8f8;
            --accent: #0b7f86;
            --accent-dark: #07555c;
            --danger: #a33131;
            --shadow: 0 22px 70px rgba(21, 43, 48, 0.18);
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background: var(--soft);
            font-family: Arial, Helvetica, sans-serif;
        }

        a {
            color: var(--accent-dark);
            font-weight: 700;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .login-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(380px, 0.7fr);
        }

        .login-visual {
            position: relative;
            display: flex;
            align-items: flex-end;
            min-height: 100vh;
            padding: 48px;
            overflow: hidden;
            background:
                linear-gradient(90deg, rgba(23, 32, 38, 0.28), rgba(23, 32, 38, 0.04)),
                url("{{ asset('assests/images/kili.jpeg') }}") center / cover no-repeat;
        }

        .login-visual::after {
            content: "";
            position: absolute;
            right: 42px;
            top: 42px;
            width: min(36vw, 420px);
            aspect-ratio: 4 / 3;
            border: 7px solid rgba(255, 255, 255, 0.82);
            border-radius: 8px;
            background: url("{{ asset('assests/images/kilim.jpeg') }}") center / cover no-repeat;
            box-shadow: var(--shadow);
        }

        .visual-copy {
            position: relative;
            z-index: 1;
            max-width: 560px;
            color: #fff;
            text-shadow: 0 2px 18px rgba(0, 0, 0, 0.28);
        }

        .visual-copy h1 {
            margin: 0 0 12px;
            font-size: clamp(2.2rem, 5vw, 4.4rem);
            line-height: 1;
        }

        .visual-copy p {
            margin: 0;
            max-width: 460px;
            font-size: 1.05rem;
            line-height: 1.6;
        }

        .login-panel {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 32px;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.94), rgba(245, 248, 248, 0.98)),
                url("{{ asset('assests/images/kilma.jpeg') }}") center / cover no-repeat;
        }

        .login-card {
            width: min(100%, 430px);
            padding: 34px;
            border: 1px solid rgba(219, 229, 232, 0.9);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: var(--shadow);
        }

        .brand {
            margin-bottom: 28px;
        }

        .brand span {
            display: inline-grid;
            place-items: center;
            width: 44px;
            height: 44px;
            margin-bottom: 16px;
            border-radius: 8px;
            color: #fff;
            background: var(--accent-dark);
            font-weight: 800;
        }

        .brand h2 {
            margin: 0 0 8px;
            font-size: 1.75rem;
        }

        .brand p {
            margin: 0;
            color: var(--muted);
            line-height: 1.5;
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px 14px;
            border: 1px solid #edc2c2;
            border-radius: 7px;
            color: var(--danger);
            background: #faeaea;
            font-weight: 700;
        }

        .alert-success {
            border-color: #b9e2cb;
            color: #0d5132;
            background: #e6f4ec;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--muted);
            font-weight: 700;
        }

        .form-control {
            width: 100%;
            min-height: 48px;
            border: 1px solid var(--line);
            border-radius: 7px;
            padding: 12px 14px;
            color: var(--ink);
            background: #fbfdfd;
            font: inherit;
        }

        .form-control:focus {
            outline: 0;
            border-color: var(--accent);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(11, 127, 134, 0.12);
        }

        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
        }

        .form-check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-weight: 700;
        }

        .form-check label {
            margin: 0;
        }

        .btn {
            width: 100%;
            min-height: 50px;
            border: 0;
            border-radius: 7px;
            color: #fff;
            background: var(--accent);
            cursor: pointer;
            font: inherit;
            font-weight: 800;
        }

        .btn:hover {
            background: var(--accent-dark);
        }

        .auth-links {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-top: 22px;
            color: var(--muted);
            font-size: 0.95rem;
        }

        @media (max-width: 860px) {
            .login-page {
                grid-template-columns: 1fr;
            }

            .login-visual {
                display: none;
            }

            .login-panel {
                padding: 22px;
            }
        }
    </style>
</head>
<body>
<main class="login-page">
    <section class="login-visual" aria-label="Kilimanjaro event landscape">
        <div class="visual-copy">
            <h1>Kilimanjaro Facilities</h1>
            <p>Manage conference facilities, company subscriptions, bookings, and approvals from one secure dashboard.</p>
        </div>
    </section>

    <section class="login-panel">
        <div class="login-card">
            <div class="brand">
                <span>KF</span>
                <h2>Welcome back</h2>
                <p>Sign in to continue managing your conference and facility booking workspace.</p>
            </div>

            @if($errors->any())
                <div class="alert">{{ $errors->first() }}</div>
            @endif

            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-check">
                        <input type="checkbox" name="remember" value="1" id="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                </div>
                <button class="btn" type="submit">Login</button>
            </form>

            <div class="auth-links">
                <span>New here?</span>
                <a href="{{ route('register') }}">Sign Up</a>
                <a href="{{ route('public.facilities.index') }}">Browse Facilities</a>
            </div>
        </div>
    </section>
</main>
</body>
</html>
