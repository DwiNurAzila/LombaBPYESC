<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Verifikasi Email</title></head>
<body>
    <h1>Verifikasi email Anda</h1>
    <p>Periksa inbox untuk tautan verifikasi sebelum masuk.</p>
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">Kirim ulang tautan</button>
    </form>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</body>
</html>
