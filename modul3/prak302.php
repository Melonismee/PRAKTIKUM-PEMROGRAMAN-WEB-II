<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK302</title>
    <style>
        .gambar {
            width: 20px;
            height: 20px;
        }

        table {
            direction: rtl;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    <form action="" method="post">
        Tinggi : <input type="number" name="tinggi"> <br>
        Alamat Gambar : <input type="url" name="gambar"> <br>
        <button type="submit" name="cetak">Cetak</button>
    </form>

    <?php
    if (isset($_POST['cetak'])) {
        $tinggi = $_POST['tinggi'];
        $gambar = $_POST['gambar'];

        echo "<table>";
        
        $i = 1;
        while ($i <= $tinggi) {
            echo "<tr>";

            $j = 1;
            while ($j <= ($tinggi - $i + 1)) {
                echo "<td><img src='$gambar' class='gambar'></td>";
                $j++;
            }
            echo "</tr>";
            $i++;
        }
        echo "</table>";
    }
    ?>
</body>
</html>