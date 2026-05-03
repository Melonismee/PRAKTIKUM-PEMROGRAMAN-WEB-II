<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK304</title>
    
    <style>
        .gambar {
            width: 50px;
            height: 50px;
        }
    </style>
</head>
<body>

<?php
$jumlah = 0;
$submit_awal = false;

if (isset($_POST['submit_awal'])) {
    $jumlah = $_POST['jumlah'];
    $submit_awal = true;
}

if (isset($_POST['aksi'])) {
    $jumlah = $_POST['jumlah'];

    if ($_POST['aksi'] == 'tambah') {
        $jumlah++;
    } elseif ($_POST['aksi'] == 'kurang') {
        $jumlah--;
    }

    if ($jumlah < 0) {
        $jumlah = 0;
    }

    $submit_awal = true;
}
?>

<?php if (!$submit_awal) { ?>
    <form method="post">
        Jumlah bintang
        <input type="number" name="jumlah" min="0"> <br>
        <button type="submit" name="submit_awal">Submit</button>
    </form>
<?php } ?>

<?php if ($submit_awal) { ?>
    <p>Jumlah bintang <?php echo $jumlah; ?></p>

    <?php
    for ($i = 0; $i < $jumlah; $i++) {
        echo "<img src='star.png' class='gambar'>";
    }
    ?>

    <br><br>

    <form method="post">
        <input type="hidden" name="jumlah" value="<?php echo $jumlah; ?>">
        <button type="submit" name="aksi" value="tambah">Tambah</button>
        <button type="submit" name="aksi" value="kurang">Kurang</button>
    </form>
<?php } ?>

</body>
</html>