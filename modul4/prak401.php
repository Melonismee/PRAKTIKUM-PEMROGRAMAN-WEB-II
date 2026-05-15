<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK401</title>
    <style>
        table {
            border-collapse: collapse;
        }

        td {
            text-align: center;
            border: 1px solid black;
            padding: 5px;
        }
    </style>
</head>
<body>
    <form action="" method="post">
        Panjang : <input type="number" name="panjang" checked> <br>
        Lebar : <input type="number" name="lebar"> <br>
        Nilai : <input type="text" name="nilai"> <br>
        <button type="submit" name="cetak">Cetak</button> <br>
    </form>

    <?php
    if (isset($_POST['cetak'])) {
        $panjang = $_POST['panjang'];
        $lebar = $_POST['lebar'];
        $nilai = explode(" ", $_POST['nilai']);
        
        if (count($nilai) != $panjang * $lebar) {
            echo "Panjang nilai tidak sesuai dengan ukuran matriks";
        } else {
            echo "<table>";

            $point = 0;
            for ($i=0; $i < $panjang; $i++) { 
                echo "<tr>";
                for ($j=0; $j < $lebar; $j++) { 
                    echo "<td>" . $nilai[$point] . "</td>";
                    $point++;
                }
                echo "</tr>";
            }

            echo "</table>";
        }
    }
    ?>
</body>
</html>