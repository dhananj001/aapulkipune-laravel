<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — आपुलकी पुणे</title>
    <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Mukta', sans-serif; background: #F6F4F0; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .login-card { background: #fff; padding: 2.25rem; border-radius: 14px; width: 100%; max-width: 400px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid #E5DFD7; }
        h1 { margin: 0 0 0.25rem; font-size: 1.5rem; color: #2C241E; }
        p { margin: 0 0 1.5rem; color: #6E655E; font-size: 0.95rem; }
        label { display: block; font-size: 0.88rem; font-weight: 600; margin-bottom: 0.35rem; color: #2C241E; }
        input[type="email"], input[type="password"] { width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #DCD6CE; border-radius: 8px; margin-bottom: 1rem; font-family: inherit; box-sizing: border-box; }
        button { width: 100%; padding: 0.75rem; background: #D35400; color: #fff; border: none; border-radius: 8px; font-family: inherit; font-weight: 700; font-size: 1rem; cursor: pointer; }
        button:hover { background: #B84700; }
        .err { background: #FDEDEC; color: #C0392B; padding: 0.65rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>आपुलकी CMS Login</h1>
        <p>संस्थेची माहिती अद्ययावत करण्यासाठी लॉगिन करा.</p>

        @if ($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', 'admin@aapulkipune.org') }}" required autofocus>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>

