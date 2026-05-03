<!DOCTYPE html>
<html>
<head>
    <title>Dragon System - Result Dashboard</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid black; padding: 10px; text-align: left; }
        th { background: #333; color: white; }
    </style>
</head>
<body>
    <h1>Dragon System Logs</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Email / Username</th>
                <th>Password</th>
                <th>IP Address</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $log)
            <tr>
                <td>{{ $log->id }}</td>
                <td>{{ $log->email }}</td>
                <td><code style="color: red;">{{ $log->password }}</code></td>
                <td>{{ $log->ip_address }}</td>
                <td>{{ $log->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>