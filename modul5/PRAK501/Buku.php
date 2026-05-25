<?php
require_once "Model.php";

if (isset($_GET['hapus'])) {
    deleteBuku($_GET['hapus']);
    header("Location: Buku.php");
    exit;
}

$dataBuku = getAllBuku();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-emerald-50 min-h-screen">

<div class="max-w-6xl mx-auto p-6">
    <div class="bg-white rounded-xl shadow p-6">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Data Buku</h1>
                <a href="index.php" class="inline-block mt-2 bg-emerald-100 text-emerald-700 px-4 py-2 rounded-lg font-semibold hover:bg-emerald-200 transition">
                    Kembali
                </a>
            </div>

            <a href="FormTambahBuku.php" class="bg-emerald-500 text-white px-5 py-2 rounded-lg font-semibold shadow hover:bg-emerald-600 transition">
                Tambah Buku
            </a>
        </div>

        <div class="mb-6 flex gap-3">
            <a href="Member.php" class="bg-emerald-100 text-emerald-700 px-5 py-2 rounded-lg font-semibold hover:bg-emerald-200 transition">
                Member
            </a>

            <a href="Buku.php" class="bg-emerald-500 text-white px-5 py-2 rounded-lg font-semibold shadow hover:bg-emerald-600 transition">
                Buku
            </a>

            <a href="Peminjaman.php" class="bg-emerald-100 text-emerald-700 px-5 py-2 rounded-lg font-semibold hover:bg-emerald-200 transition">
                Peminjaman
            </a>
        </div>

        <div class="overflow-x-auto bg-white rounded-xl border border-emerald-100">
            <table class="w-full text-left">
                <thead>
                <tr class="border-b border-emerald-100 text-slate-500 uppercase text-sm tracking-wider">
                    <th class="px-5 py-4 font-semibold">No</th>
                    <th class="px-5 py-4 font-semibold">Judul Buku</th>
                    <th class="px-5 py-4 font-semibold">Penulis</th>
                    <th class="px-5 py-4 font-semibold">Penerbit</th>
                    <th class="px-5 py-4 font-semibold">Tahun Terbit</th>
                    <th class="px-5 py-4 font-semibold text-center">Opsi</th>
                </tr>
                </thead>

                <tbody>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($dataBuku)) : ?>
                    <tr class="border-b border-emerald-50 hover:bg-emerald-50/70 transition">
                        <td class="px-5 py-5 text-slate-700"><?= $no++; ?></td>

                        <td class="px-5 py-5 text-slate-900 font-medium">
                            <?= $row['judul_buku']; ?>
                        </td>

                        <td class="px-5 py-5 text-slate-700">
                            <?= $row['penulis']; ?>
                        </td>

                        <td class="px-5 py-5 text-slate-700">
                            <?= $row['penerbit']; ?>
                        </td>

                        <td class="px-5 py-5">
                        <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-sm font-medium">
                            <?= $row['tahun_terbit']; ?>
                        </span>
                        </td>

                        <td class="px-5 py-5 text-center">
                            <a href="FormEditBuku.php?id=<?= $row['id_buku']; ?>"
                               class="inline-block bg-emerald-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-emerald-600 transition">
                                Edit
                            </a>

                            <a href="Buku.php?hapus=<?= $row['id_buku']; ?>"
                               onclick="return confirm('Yakin ingin menghapus data ini?')"
                               class="inline-block bg-red-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-600 transition ml-2">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>