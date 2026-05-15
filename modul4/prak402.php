<?php
$mahasiswa = [ 
    ["nama" => "Andi", "nim" => "2101001", "nilai_uts" => 87, "nilai_uas" => 65], 
    ["nama" => "Budi", "nim" => "2101002", "nilai_uts" => 76, "nilai_uas" => 79], 
    ["nama" => "Tono", "nim" => "2101003", "nilai_uts" => 50, "nilai_uas" => 41], 
    ["nama" => "Jessica", "nim" => "2101004", "nilai_uts" => 60, "nilai_uas" => 75]
    ];

function nilai($nilai_uts, $nilai_uas) {
    $akhir = round((0.4 * $nilai_uts) + (0.6 * $nilai_uas), 1);

    if ($akhir >= 80) $huruf = "A";
    elseif ($akhir >= 70) $huruf = "B";
    elseif ($akhir >= 60) $huruf = "C";
    elseif ($akhir >= 50) $huruf = "D";
    else $huruf = "E";

    return [
        "akhir" => $akhir,
        "huruf" => $huruf
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAK402</title>
    <style>
        table {
            border-collapse: collapse;
        }

        td, th {
            border: 1px solid black;
            padding: 10px;
        }

        th {
            background-color: lightgray;
        }
    </style>
</head>
<body>
    <table>
    <tr>
        <th>Nama</th>
        <th>NIM</th>
        <th>Nilai UTS</th>
        <th>Nilai UAS</th>
        <th>Nilai Akhir</th>
        <th>Huruf</th>
    </tr>

    <?php 
    foreach ($mahasiswa as $mhs): 
        $hasil = nilai($mhs['nilai_uts'], $mhs['nilai_uas']);
    ?>
    <tr>
        <td><?= $mhs['nama'] ?></td>
        <td><?= $mhs['nim'] ?></td>
        <td><?= $mhs['nilai_uts'] ?></td>
        <td><?= $mhs['nilai_uas'] ?></td>
        <td><?= $hasil['akhir'] ?></td>
        <td><?= $hasil['huruf'] ?></td>
    </tr>
    <?php endforeach; ?>
    </table>
</body>
</html>