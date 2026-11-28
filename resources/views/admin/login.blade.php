<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - आपुलकी पुणे CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Mukta:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', 'Mukta', system-ui, sans-serif;
            background: #FBF8F6;
            color: #1E1B18;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .shell {
            width: 100%;
            max-width: 380px;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
        }
        .brand img { width: 32px; height: 32px; border-radius: 6px; object-fit: contain; }
        .brand strong { font-size: 15px; font-weight: 600; display: block; }
        .brand span { font-size: 12px; color: #66605B; }
        .card {
            background: #FFFFFF;
            border: 1px solid #E7E1DA;
            border-radius: 8px;
            padding: 24px;
        }
        h1 { font-size: 20px; font-weight: 600; margin-bottom: 4px; }
        .sub { font-size: 13px; color: #66605B; margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; }
        input[type="email"], input[type="password"] {
            width: 100%;
            height: 38px;
            padding: 8px 12px;
            border: 1px solid #D5CCC3;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
            margin-bottom: 14px;
        }
        input:focus { outline: none; border-color: #C0392B; }
        button {
            width: 100%;
            height: 38px;
            background: #C0392B;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 4px;
        }
        button:hover { background: #A32D21; }
        .err {
            background: #FFEDEA;
            border: 1px solid #FECACA;
            color: #831C1E;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        .back-link {
            display: inline-block;
            margin-top: 16px;
            font-size: 13px;
            color: #66605B;
            text-decoration: none;
        }
        .back-link:hover { color: #1E1B18; }
    </style>
</head>
<body>
    <div class="shell">
        <div class="brand">
            <img src="{{ asset('assets/images/aapulkilogoshort.png') }}" alt="Aapulki Pune">
            <div>
                <strong>आपुलकी पुणे</strong>
                <span>Content Management</span>
            </div>
        </div>
        <div class="card">
            <h1>Sign in</h1>
            <p class="sub">संस्थेची माहिती अद्ययावत करण्यासाठी लॉगिन करा.</p>

            @if ($errors->any())
                <div class="err">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', 'admin@aapulkipune.org') }}" required autofocus>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>

                <button type="submit">Continue</button>
            </form>
        </div>
        <a href="{{ route('home') }}" class="back-link">← Back to aapulkipune.org</a>
    </div>
</body>
</html>
