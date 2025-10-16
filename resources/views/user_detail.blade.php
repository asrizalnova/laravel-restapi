<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail User</title>
    <style>
        body { font-family: Arial; background: #f3f4f6; padding: 40px; }
        .card { background: white; padding: 20px; border-radius: 10px; max-width: 400px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .card h2 { color: #2563eb; }
        a { display: inline-block; margin-top: 10px; text-decoration: none; color: #2563eb; }
    </style>
</head>
<body>
    <div class="card">
        <h2>👤 Detail User</h2>
        <p><strong>ID:</strong> {{ $user->id }}</p>
        <p><strong>Nama:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <a href="/users">⬅️ Kembali ke daftar</a>
    </div>
</body>
</html>
