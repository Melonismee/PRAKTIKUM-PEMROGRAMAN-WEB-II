<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK201</title>
    <style>
        table {
            border-collapse: collapse;
        }
        th {
            text-align: left;
        }
    </style>
</head>
<body>
    <form method="POST">
        Nama 1: <input type="text" name="nama1"><br>
        Nama 2: <input type="text" name="nama2"><br>
        Nama 3: <input type="text" name="nama3"><br>
        <button type="submit" name="urut">Urutkan</button>
    </form>

    <?php
    if (isset($_POST['urut'])) {
        $a = $_POST['nama1'];
        $b = $_POST['nama2'];
        $c = $_POST['nama3'];

        if ($a > $b) { $temp = $a; $a = $b; $b = $temp; }
        if ($a > $c) { $temp = $a; $a = $c; $c = $temp; }
        if ($b > $c) { $temp = $b; $b = $c; $c = $temp; }

        echo "<br><table border='1' cellpadding='5' width='300px'>";
        echo "<tr><th>Output</th></tr>";
        echo "<tr><td>$a<br>$b<br>$c</td></tr>";
        echo "</table>";
    }
    ?>

</body>
</html>