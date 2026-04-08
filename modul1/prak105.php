<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Smartphone Samsung</title>
    <style>
        table {
            border-collapse: separate;
            border-spacing: 5px;
            border: 1px solid black;
        }

        th {
            text-align: center;
            font-weight: bold;
            height: 80px; 
            background-color: red;
            font-size: 25px;
            border: 1px solid black;
        }

        td {
            text-align: left;
            border: 1px solid black;
        }
    </style>
</head>
<body>
    <?php
    $samsung = [
        "1" => "Samsung Galaxy S22",
        "2" => "Samsung Galaxy S22+",
        "3" => "Samsung Galaxy A03",
        "4" => "Samsung Galaxy Xcover 5"
    ];
    ?>
    <table>
        <tr><th>Daftar Smartphone Samsung</th></tr>
        <?php
        foreach ($samsung as $key => $s) {
            echo "<tr><td>$s</td></tr>";
        }
        ?>
    </table>
</body>
</html>