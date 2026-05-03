<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Dragon System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <style>
        /* Custom DataTables Styling to match dark theme */
        .dataTables_wrapper { color: #e5e7eb; }
        .dataTables_wrapper .dataTables_length select, 
        .dataTables_wrapper .dataTables_filter input {
            background-color: #1f2937; border-color: #374151; color: white; padding: 0.5rem; border-radius: 0.375rem;
        }
        table.dataTable tbody tr { background-color: #111827; }
        table.dataTable tbody tr:hover { background-color: #1f2937; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { color: white !important; }
        .dataTables_wrapper .dataTables_info { color: #9ca3af; }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">

    <nav class="bg-gray-800 border-b border-gray-700 p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold text-green-500 tracking-wider">[>] DRAGON SYSTEM</h1>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-400">Admin Session Active</span>
                <a href="{{ route('admin.logout') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm font-semibold transition">LOGOUT</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6">
        <!-- Header Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-semibold">Logs Database</h2>
            <p class="text-gray-400 text-sm">Monitor dan kelola data target yang masuk.</p>
        </div>

        <!-- Filters Section -->
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-700 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Date Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Filter Tanggal</label>
                    <input type="date" id="dateFilter" class="w-full bg-gray-900 border border-gray-700 rounded-md p-2 text-white outline-none focus:border-green-500">
                </div>
                <!-- Platform Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Filter Platform</label>
                    <select id="platformFilter" class="w-full bg-gray-900 border border-gray-700 rounded-md p-2 text-white outline-none focus:border-green-500">
                        <option value="">Semua Platform</option>
                        @foreach($platforms as $p)
                            <option value="{{ $p }}">{{ $p }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Reset Button -->
                <div class="flex items-end">
                    <button onclick="resetFilters()" class="w-full bg-gray-700 hover:bg-gray-600 text-white py-2 rounded-md transition">Reset Filter</button>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 overflow-hidden p-4">
            <table id="logsTable" class="w-full text-left border-collapse">
                <thead class="bg-gray-900 border-b border-gray-700">
                    <tr>
                        <th class="p-4 text-sm font-semibold text-gray-300">ID</th>
                        <th class="p-4 text-sm font-semibold text-gray-300">Platform</th>
                        <th class="p-4 text-sm font-semibold text-gray-300">Target Email/User</th>
                        <th class="p-4 text-sm font-semibold text-gray-300">Password</th>
                        <th class="p-4 text-sm font-semibold text-gray-300">IP Address</th>
                        <th class="p-4 text-sm font-semibold text-gray-300">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @foreach($data as $log)
                    <tr>
                        <td class="p-4 text-sm">{{ $log->id }}</td>
                        <td class="p-4 text-sm">
                            <span class="px-2 py-1 rounded text-xs font-bold 
                                {{ $log->platform == 'Facebook' ? 'bg-blue-900 text-blue-300' : '' }}
                                {{ $log->platform == 'Instagram' ? 'bg-pink-900 text-pink-300' : '' }}
                                {{ $log->platform == 'TikTok' ? 'bg-gray-700 text-white' : '' }}
                                {{ $log->platform == 'Google' ? 'bg-red-900 text-red-300' : '' }}
                                {{ !in_array($log->platform, ['Facebook', 'Instagram', 'TikTok', 'Google']) ? 'bg-green-900 text-green-300' : '' }}">
                                {{ $log->platform }}
                            </span>
                        </td>
                        <td class="p-4 text-sm font-medium">{{ $log->email }}</td>
                        <td class="p-4 text-sm font-mono text-red-400">{{ $log->password }}</td>
                        <td class="p-4 text-sm text-gray-400">{{ $log->ip_address }}</td>
                        <td class="p-4 text-sm text-gray-400">{{ $log->created_at }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            var table = $('#logsTable').DataTable({
                "pageLength": 10,
                "order": [[ 0, "desc" ]], // Urutan ID terbaru
                "language": {
                    "search": "Cari Cepat:",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Lanjut",
                        "previous": "Kembali"
                    }
                },
                "dom": '<"flex justify-between items-center mb-4"lf>rt<"flex justify-between items-center mt-4"ip>'
            });

            // Custom Filter: Platform
            $('#platformFilter').on('change', function() {
                table.column(1).search(this.value).draw();
            });

            // Custom Filter: Date
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    var selectedDate = $('#dateFilter').val();
                    var rowDate = data[5].split(' ')[0]; // Ambil YYYY-MM-DD dari timestamp

                    if (selectedDate === "" || selectedDate === rowDate) {
                        return true;
                    }
                    return false;
                }
            );

            $('#dateFilter').on('change', function() {
                table.draw();
            });
        });

        function resetFilters() {
            $('#dateFilter').val('');
            $('#platformFilter').val('');
            var table = $('#logsTable').DataTable();
            table.search('').columns().search('').draw();
        }
    </script>
</body>
</html>
