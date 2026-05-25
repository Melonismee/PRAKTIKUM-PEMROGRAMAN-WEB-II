<?php
require_once "Model.php";

$id = $_GET['id'];
$result = getMemberById($id);
$data = mysqli_fetch_assoc($result);

if (isset($_POST['simpan'])) {
    updateMember($_POST);
    header("Location: Member.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Member</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-emerald-50 min-h-screen">

<div class="max-w-3xl mx-auto p-6">
    <div class="bg-white/90 rounded-2xl shadow p-8 border border-emerald-100">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-emerald-800">Edit Member</h1>
        </div>

        <form method="POST" class="space-y-5">
            <input type="hidden" name="id_member" value="<?= $data['id_member']; ?>">

            <div>
                <label class="block mb-2 font-medium text-slate-700">Nama Member</label>
                <input type="text" name="nama_member" value="<?= $data['nama_member']; ?>" required
                       class="w-full border border-emerald-100 bg-emerald-50/60 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-300">
            </div>

            <div>
                <label class="block mb-2 font-medium text-slate-700">Nomor Member</label>
                <input type="text" name="nomor_member" value="<?= $data['nomor_member']; ?>" required
                       class="w-full border border-emerald-100 bg-emerald-50/60 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-300">
            </div>

            <div>
                <label class="block mb-2 font-medium text-slate-700">Alamat</label>
                <textarea name="alamat" rows="4" required
                          class="w-full border border-emerald-100 bg-emerald-50/60 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-300"><?= $data['alamat']; ?></textarea>
            </div>

            <div>
                <label class="block mb-2 font-medium text-slate-700">Tanggal Terakhir Bayar</label>
                <input type="date" name="tgl_terakhir_bayar" value="<?= $data['tgl_terakhir_bayar']; ?>" required
                       class="w-full border border-emerald-100 bg-emerald-50/60 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-200 focus:border-emerald-300">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" name="simpan"
                        class="bg-emerald-500 text-white px-5 py-2.5 rounded-xl font-semibold shadow hover:bg-emerald-600 transition">
                    Update
                </button>

                <a href="Member.php"
                   class="bg-emerald-100 text-emerald-700 px-5 py-2.5 rounded-xl font-semibold hover:bg-emerald-200 transition">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>