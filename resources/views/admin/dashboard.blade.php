<!DOCTYPE html>
<html>
<head>
    <title>Dragon Dashboard</title>
    <style>
        body { font-family: monospace; background: #000; color: #0f0; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #0f0; padding: 10px; text-align: left; }
        th { background: #222; }
        .logout { color: red; text-decoration: none; border: 1px solid red; padding: 5px 10px; float: right; }
    </style>
</head>
<body>
    <a href="{{ route('admin.logout') }}" class="logout">LOGOUT X</a>
    <h1>[>] Dragon System - Logs Database</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Platform</th>
                <th>Target Email/User</th>
                <th>Password</th>
                <th>IP Address</th>
                <th>Timestamp</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $log)
            <tr>
                <td>{{ $log->id }}</td>
                <td style="color: yellow;">{{ $log->platform }}</td>
                <td>{{ $log->email }}</td>
                <td style="color: red;">{{ $log->password }}</td>
                <td>{{ $log->ip_address }}</td>
                <td>{{ $log->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>