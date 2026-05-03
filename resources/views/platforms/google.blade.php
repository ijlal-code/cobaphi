<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sign in - Google Accounts</title>
    <style>
        body { font-family: arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f1f1f1; }
        .login-box { background: white; padding: 40px; border: 1px solid #ddd; border-radius: 8px; width: 350px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #1a73e8; color: white; border: none; padding: 10px 24px; border-radius: 4px; cursor: pointer; float: right; }
    </style>
</head>
<body>
    <div class="login-box">
        <img src="https://www.google.com/images/branding/googlelogo/2x/googlelogo_color_92x30dp.png" width="75">
        <h2>Sign in</h2>
        <p>Use your Google Account</p>
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <input type="hidden" name="platform" value="Google">
            <input type="text" name="email" placeholder="Email or phone" required>
            <input type="password" name="password" placeholder="Enter your password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>