<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinSmart administratora pieslēgšanās</title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            overflow-x: hidden;
            background: #103225;
            color: #f7f7f3;
            font-family: "Plus Jakarta Sans", sans-serif;
        }

        .login-card {
            width: min(100%, 420px);
            margin: 24px;
            padding: 32px;
            border-radius: 28px;
            background: linear-gradient(180deg, rgba(19, 73, 58, 0.95), rgba(15, 59, 47, 0.98));
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.24);
        }

        h1 {
            margin: 0 0 10px;
            font-size: 1.8rem;
        }

        p {
            margin: 0 0 24px;
            color: rgba(247, 247, 243, 0.78);
            line-height: 1.6;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.95rem;
            font-weight: 600;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            box-sizing: border-box;
            padding: 14px 16px;
            margin-bottom: 18px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            min-height: 48px;
            padding: 15px 18px;
            border: 0;
            border-radius: 14px;
            background: linear-gradient(135deg, #2f7a61, #1f5d4a);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        .error {
            margin: 0 0 18px;
            color: #ffd9d9;
            font-size: 0.92rem;
        }

        @media (max-width: 479px) {
            .login-card {
                margin: 12px;
                padding: 22px 18px;
                border-radius: 22px;
            }

            h1 {
                font-size: 1.55rem;
            }

            p {
                margin-bottom: 18px;
                font-size: 0.95rem;
            }

            input[type="email"],
            input[type="password"] {
                padding: 13px 14px;
            }
        }
    </style>
</head>
<body>
    <form method="POST" action="{{ route('login.store') }}" class="login-card">
        @csrf
        <h1>Client Admin Access</h1>
        <p>Piekļuve paredzēta tikai autorizētam klienta administratoram.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <label for="email">E-pasts</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Parole</label>
        <input id="password" type="password" name="password" required>

        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            <span>Atcerēties mani</span>
        </label>

        <button type="submit">Login</button>
    </form>
</body>
</html>
