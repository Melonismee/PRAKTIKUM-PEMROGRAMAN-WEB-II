<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK202</title>
    <style>
        .err {
            color: red;
        }

        .dot {
            color: red;
        }
    </style>
</head>
<body>
    <?php
    $errNama = "";
    $errNim = "";
    $errJenis = "";
    $nama = "";
    $nim = "";
    $jenis = "";
    $output = "";

    if (isset($_POST['submit'])) {
        $nama = $_POST['nama'];
        $nim = $_POST['nim'];
        $jenis = $_POST['jenis'] ?? "";

        if (empty($nama)) {
            $errNama = "nama tidak boleh kosong";
        }

        if (empty($nim)) {
            $errNim = "nim tidak boleh kosong";
        }

        if (empty($jenis)) {
            $errJenis = "jenis kelamin tidak boleh kosong";
        }

        if (!empty($nama) && !empty($nim) && !empty($jenis)) {
            $output = "<h2>Output:</h2><p>$nama <br> $nim <br> $jenis</p>";
        }
        
    }
    ?>

    <form action="" method="POST">
        Nama:
        <input type="text" name="nama" value="<?= $nama ?>">
        <span class="dot">*</span>
        <span class="err"><?= $errNama ?></span> <br>

        Nim:
        <input type="text" name="nim" value="<?= $nim ?>">
        <span class="dot">*</span>
        <span class="err"><?= $errNim ?></span> <br>

        Jenis kelamin: 
        <span class="dot">*</span>
        <span class="err"><?= $errJenis ?></span> <br>
        <input type="radio" name="jenis" value="Laki-laki" <?= ($jenis == "Laki-laki" ? "checked" : "") ?>> Laki-laki <br>
        <input type="radio" name="jenis" value="Perempuan" <?= ($jenis == "Perempuan" ? "checked" : "") ?>> Perempuan <br>

        <button type="submit" name="submit">Submit</button>

        <?= $output ?>
    </form>
</body>
</html>