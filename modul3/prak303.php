<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK303</title>

    <style>
        .gambar {
            width: 15px;
            height: 15px;
        }
    </style>
</head>
<body>
    <form action="" method="post">
        Batas Bawah : <input type="number" name="bawah"> <br>
        Batas Atas : <input type="number" name="atas"> <br>
        <button type="submit" name="cetak">Cetak</button>
    </form>

    <?php
    if (isset($_POST['cetak'])) {
        $bawah = $_POST['bawah'];
        $atas = $_POST['atas'];
        
        do {
            if ((($bawah+7)%5)==0) {
                echo "<img src='star.png' class='gambar'> ";
            } else {
                echo "$bawah ";
            }
            $bawah++;
        } while ($bawah <= $atas);
    }
    ?>
</body>
</html>