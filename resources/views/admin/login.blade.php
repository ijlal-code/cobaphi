<!DOCTYPE html>
<html>
<head><title>Admin Panel - Login</title></head>
<body style="background: #111; color: lime; font-family: monospace; text-align: center; margin-top: 100px;">
    <h2>DRAGON SYSTEM ADMIN</h2>
    
    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <form action="{{ route('admin.auth') }}" method="POST">
        @csrf
        <input type="text" name="username" placeholder="Username" required style="padding: 10px; margin: 5px;"><br>
        <input type="password" name="password" placeholder="Password" required style="padding: 10px; margin: 5px;"><br><br>
        <button type="submit" style="padding: 10px 20px; background: lime; color: black; border: none; cursor: pointer;">ENTER SYSTEM</button>
    </form>
</body>
</html>