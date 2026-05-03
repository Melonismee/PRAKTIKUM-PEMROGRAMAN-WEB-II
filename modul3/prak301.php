<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK301</title>
    <style>
        .ganjil {
            color: green;
            font-size:25px;
            font-weight:bold;
        }

        .genap {
            color: red;
            font-size:25px;
            font-weight:bold;
        }
    </style>
</head>
<body>
    <form action="" method="post">
        Jumlah Peserta : <input type="number" name="jumlah"> <br>
        <button type="submit" name="cetak">Cetak</button> 
    </form>

    <?php
    if (isset($_POST['cetak'])) {
        $jumlah = $_POST['jumlah'];
        $base = 1;

        while ($base <= $jumlah) {
            if ($base%2 != 0) {
                echo "<div class=\"ganjil\">Peserta ke-$base </div> <br>";
            } elseif ($base%2 == 0) {
                echo "<div class=\"genap\">Peserta ke-$base </div> <br>";
            }
        $base++;
        }
    }
    ?>
</body>
</html>