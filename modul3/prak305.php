<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK305</title>
</head>
<body>
    <form action="" method="post">
        <input type="text" name="teks">
        <button type="submit" name="click">submit</button>
    </form>

    <?php
    if (isset($_POST['click'])) {
        $teks = $_POST['teks'];
        $panjang = strlen($teks);

        echo "<h3>Input</h3>";
        echo "$teks";

        echo "<h3>Output</h3>";
        for ($i=0; $i < $panjang; $i++) { 
            $huruf = $teks[$i];

            echo strtoupper($huruf);

            for ($j=1; $j < $panjang; $j++) { 
                echo strtolower($huruf);
            }
        }
    }
    ?>
</body>
</html>