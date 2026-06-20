<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <link rel="stylesheet" href="{{ asset('build/assets/app-DCGWhghe.css') }}">
    <script src="{{ asset('build/assets/app-DbPAEefD.js') }}" defer></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="text-center">
        <h1 class="text-8xl font-bold text-blue-700">404</h1>
        <p class="text-xl text-gray-600 mt-4">Halaman tidak ditemukan.</p>
        <a href="{{ route('petugas.dashboard') }}"
           class="mt-6 inline-block bg-blue-700 hover:bg-blue-800 text-white font-medium px-6 py-2.5 rounded-lg transition-colors">
            Kembali ke Dashboard
        </a>
    </div>
</body>
</html>
