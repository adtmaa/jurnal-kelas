<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Jurnal Kelas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f6f8; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #2c3e50; color: white; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .btn { display: inline-block; padding: 6px 12px; background: #2c3e50; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        form label { display: block; margin-top: 10px; font-weight: bold; }
        form input, form textarea { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        small { color: red; }
    </style>
</head>
<body>
    <h1>📘 Buku Jurnal Kelas</h1>
    <hr>
    @yield('content')
</body>
</html>