<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK501</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-emerald-50 min-h-screen">

<div class="min-h-screen flex items-center justify-center px-4">
    <div class="bg-white/90 w-full max-w-4xl rounded-2xl shadow-lg p-8 border border-emerald-100">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-emerald-800">Perpustakaan</h1>
        </div>

        <div class="flex flex-col w-full max-w-xs mx-auto gap-6">

            <a href="Member.php" class="block bg-emerald-500 text-white rounded-xl p-6 shadow hover:bg-emerald-600 transition">
                <h2 class="text-xl font-semibold mb-2 text-center">Data Member</h2>
            </a>

            <a href="Buku.php" class="block bg-emerald-500 text-white rounded-xl p-6 shadow hover:bg-emerald-600 transition">
                <h2 class="text-xl font-semibold mb-2 text-center">Data Buku</h2>
            </a>

            <a href="Peminjaman.php" class="block bg-emerald-500 text-white rounded-xl p-6 shadow hover:bg-emerald-600 transition">
                <h2 class="text-xl font-semibold mb-2 text-center">Data Peminjaman</h2>
            </a>

        </div>
    </div>
</div>

</body>
</html>