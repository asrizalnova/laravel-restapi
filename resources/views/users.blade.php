<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar User</title>
    <style>
        body { font-family: Arial; background: #f3f4f6; padding: 30px; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #2563eb; color: white; }
        a { text-decoration: none; color: #2563eb; }
        .success { background: #d1fae5; padding: 10px; border-radius: 5px; color: #065f46; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>👥 Daftar User</h2>
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td><a href="/users/{{ $u->id }}">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada user.</td></tr>
            @endforelse
        </tbody>
    </table>
    <br>
    <a href="/">⬅️ Kembali</a> | 
    <a href="/users/add">➕ Tambah User</a>
</body>
</html>
