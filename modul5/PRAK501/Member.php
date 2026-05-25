<?php
require_once "Model.php";

if (isset($_GET['hapus'])) {
    deleteMember($_GET['hapus']);
    header("Location: Member.php");
    exit;
}

$dataMember = getAllMember();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Member</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-emerald-50 min-h-screen">

<div class="max-w-6xl mx-auto p-6">
    <div class="bg-white rounded-2xl shadow p-6">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Data Member</h1>
                <a href="index.php" class="inline-block mt-2 bg-emerald-100 text-emerald-700 px-4 py-2 rounded-lg font-semibold hover:bg-emerald-200 transition">
                    Kembali
                </a>
            </div>

            <a href="FormTambahMember.php" class="bg-emerald-500 text-white px-5 py-2 rounded-lg font-semibold shadow hover:bg-emerald-600 transition">
                Tambah Member
            </a>
        </div>

        <div class="mb-6 flex gap-3">
            <a href="Member.php" class="bg-emerald-500 text-white px-5 py-2 rounded-lg font-semibold shadow hover:bg-emerald-600 transition">
                Member
            </a>

            <a href="Buku.php" class="bg-emerald-100 text-emerald-700 px-5 py-2 rounded-lg font-semibold hover:bg-emerald-200 transition">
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
                    <th class="px-5 py-4 font-semibold">Nama</th>
                    <th class="px-5 py-4 font-semibold">Nomor</th>
                    <th class="px-5 py-4 font-semibold">Alamat</th>
                    <th class="px-5 py-4 font-semibold">Tanggal Mendaftar</th>
                    <th class="px-5 py-4 font-semibold">Terakhir Bayar</th>
                    <th class="px-5 py-4 font-semibold text-center">Opsi</th>
                </tr>
                </thead>

                <tbody>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($dataMember)) : ?>
                    <tr class="border-b border-emerald-50 hover:bg-emerald-50/70 transition">
                        <td class="px-5 py-5 text-slate-700">
                            <?= $no++; ?>
                        </td>

                        <td class="px-5 py-5 text-slate-900 font-medium">
                            <?= $row['nama_member']; ?>
                        </td>

                        <td class="px-5 py-5 text-slate-700">
                            <?= $row['nomor_member']; ?>
                        </td>

                        <td class="px-5 py-5 text-slate-700">
                            <?= $row['alamat']; ?>
                        </td>

                        <td class="px-5 py-5 text-slate-700">
                        <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-sm font-medium">
                            <?= $row['tgl_mendaftar']; ?>
                        </span>
                        </td>

                        <td class="px-5 py-5 text-slate-700">
                        <span class="bg-lime-100 text-lime-700 px-3 py-1 rounded-full text-sm font-medium">
                            <?= $row['tgl_terakhir_bayar']; ?>
                        </span>
                        </td>

                        <td class="px-5 py-5 text-center">
                            <a href="FormEditMember.php?id=<?= $row['id_member']; ?>"
                               class="inline-block bg-emerald-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-emerald-600 transition">
                                Edit
                            </a>

                            <a href="Member.php?hapus=<?= $row['id_member']; ?>"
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