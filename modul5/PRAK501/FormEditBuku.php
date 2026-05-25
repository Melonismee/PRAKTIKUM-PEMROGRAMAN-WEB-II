<?php
require_once "Model.php";

$id = $_GET['id'];
$result = getBukuById($id);
$data = mysqli_fetch_assoc($result);

if (isset($_POST['simpan'])) {
    updateBuku($_POST);
    header("Location: Buku.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-emerald-50 min-h-screen">

<div class="max-w-3xl mx-auto p-6">
    <div class="bg-white/90 rounded-2xl shadow p-8 border border-emerald-100">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-emerald-800">Edit Buku</h1>
        </div>

        <form method="POST" class="space-y-5">
            <input type="hidden" name="id_buku" value="<?= $data['id_buku']; ?>">

            <div>
                <label class="block mb-2 font-medium text-slate-700">Judul Buku</label>
                <input type="text" name="judul_buku" value="<?= $data['judul_buku']; ?>" required
                       class="w-full border border-emerald-100 bg-emerald-50/60 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-300">
            </div>

            <div>
                <label class="block mb-2 font-medium text-slate-700">Penulis</label>
                <input type="text" name="penulis" value="<?= $data['penulis']; ?>" required
                       class="w-full border border-emerald-100 bg-emerald-50/60 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-300">
            </div>

            <div>
                <label class="block mb-2 font-medium text-slate-700">Penerbit</label>
                <input type="text" name="penerbit" value="<?= $data['penerbit']; ?>" required
                       class="w-full border border-emerald-100 bg-emerald-50/60 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-300">
            </div>

            <div>
                <label class="block mb-2 font-medium text-slate-700">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" value="<?= $data['tahun_terbit']; ?>" required
                       class="w-full border border-emerald-100 bg-emerald-50/60 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-300">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" name="simpan"
                        class="bg-emerald-500 text-white px-5 py-2.5 rounded-xl font-semibold shadow hover:bg-emerald-600 transition">
                    Update
                </button>

                <a href="Buku.php"
                   class="bg-emerald-100 text-emerald-700 px-5 py-2.5 rounded-xl font-semibold hover:bg-emerald-200 transition">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>