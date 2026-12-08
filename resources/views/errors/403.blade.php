<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="error-body">
    <div class="error-card">
        <div class="error-code">403</div>
        <h1>Akses Ditolak</h1>
        <p>{{ $exception->getMessage() ?: "Anda tidak memiliki akses ke halaman ini." }}</p>
        <div class="actions" style="justify-content:center;margin-top:22px">
            <a href="{{ url('/dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
