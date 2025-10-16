<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User</title>
    <style>
        body { font-family: Arial; background: #f3f4f6; padding: 40px; }
        form { background: white; padding: 20px; border-radius: 10px; max-width: 400px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 6px; }
        button { background: #2563eb; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        a { display: block; margin-top: 10px; text-align: center; text-decoration: none; color: #2563eb; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">➕ Tambah User Baru</h2>
    <form action="/users/add" method="POST">
        @csrf
        <label>Nama:</label>
        <input type="text" name="name" required>
        <label>Email:</label>
        <input type="email" name="email" required>
        <button type="submit">Simpan</button>
        <a href="/users">⬅️ Kembali</a>
    </form>
</body>
</html>
