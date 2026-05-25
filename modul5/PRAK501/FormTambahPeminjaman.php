<?php
require_once "Model.php";

$error = "";
$dataMember = getAllMember();
$dataBuku = getAllBuku();

if (isset($_POST['simpan'])) {
    if ($_POST['tgl_kembali'] < $_POST['tgl_pinjam']) {
        $error = "Tanggal kembali tidak boleh kurang dari tanggal pinjam.";
    } else {
        insertPeminjaman($_POST);
        header("Location: Peminjaman.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Peminjaman</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-emerald-50 min-h-screen">

<div class="max-w-3xl mx-auto p-6">
    <div class="bg-white/90 rounded-2xl shadow p-8 border border-emerald-100">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-emerald-800">Tambah Peminjaman</h1>
        </div>

        <?php if ($error != "") : ?>
            <div class="mb-5 bg-red-50 text-red-700 border border-red-200 px-4 py-3 rounded-xl">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">

            <div>
                <label class="block mb-2 font-medium text-slate-700">Pilih Member</label>
                <select name="id_member" required
                        class="w-full border border-emerald-100 bg-emerald-50/60 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-300">
                    <option value="">Pilih Member</option>

                    <?php while ($member = mysqli_fetch_assoc($dataMember)) : ?>
                        <option value="<?= $member['id_member']; ?>">
                            <?= $member['nama_member']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label class="block mb-2 font-medium text-slate-700">Pilih Buku</label>
                <select name="id_buku" required
                        class="w-full border border-emerald-100 bg-emerald-50/60 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-300">
                    <option value="">Pilih Buku</option>

                    <?php while ($buku = mysqli_fetch_assoc($dataBuku)) : ?>
                        <option value="<?= $buku['id_buku']; ?>">
                            <?= $buku['judul_buku']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label class="block mb-2 font-medium text-slate-700">Tanggal Pinjam</label>
                <input type="date" id="tgl_pinjam" name="tgl_pinjam" required
                       class="w-full border border-emerald-100 bg-emerald-50/60 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-300">
            </div>

            <div>
                <label class="block mb-2 font-medium text-slate-700">Tanggal Kembali</label>
                <input type="date" id="tgl_kembali" name="tgl_kembali" required
                       class="w-full border border-emerald-100 bg-emerald-50/60 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-300">
                <p class="text-sm text-emerald-600 mt-1">
                    Tanggal kembali tidak boleh kurang dari tanggal pinjam.
                </p>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" name="simpan"
                        class="bg-emerald-500 text-white px-5 py-2.5 rounded-xl font-semibold shadow hover:bg-emerald-600 transition">
                    Simpan
                </button>

                <a href="Peminjaman.php"
                   class="bg-emerald-100 text-emerald-700 px-5 py-2.5 rounded-xl font-semibold hover:bg-emerald-200 transition">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

<script>
    const tglPinjam = document.getElementById('tgl_pinjam');
    const tglKembali = document.getElementById('tgl_kembali');

    tglPinjam.addEventListener('change', function () {
        tglKembali.min = tglPinjam.value;

        if (tglKembali.value < tglPinjam.value) {
            tglKembali.value = tglPinjam.value;
        }
    });
</script>

</body>
</html>