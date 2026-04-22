<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK204</title>
</head>
<body>
    <form action="" method="POST">
        Nilai: <input type="number" name="nilai"> <br>
        <button type="submit" name="konversi">Konversi</button><br>
    </form>

    <?php
    if (isset($_POST['konversi'])) {
        $nilai =$_POST['nilai'];

        if ($nilai < 0 || $nilai >= 1000) {
            echo "<h3>Anda Menginput Melebihi Limit Bilangan";
        } elseif ($nilai == 0) {
            echo "<h3>Nol";
        } elseif ($nilai < 10) {
            echo"<h3>Satuan";
        } elseif ($nilai < 20) {
            echo "<h3>Belasan";
        } else {
            echo "<h3>Ratusan";
        }
    }
    ?>
</body>
</html>