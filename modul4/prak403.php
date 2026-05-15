<?php 
$mahasiswa = [
    [
        "No"=>1,
        "Nama"=>"Ridho",
        "matkul"=>[
            ["nama"=>"Pemrograman I","sks"=>2],
            ["nama"=>"Praktikum Pemrograman I","sks"=>1],
            ["nama"=>"Pengantar Lingkungan Lahan Basah","sks"=>2],
            ["nama"=>"Arsitektur Komputer","sks"=>3]
        ]
    ],
    [
        "No"=>2,
        "Nama"=>"Ratna",
        "matkul"=>[
            ["nama"=>"Basis Data I","sks"=>2],
            ["nama"=>"Praktikum Basis Data I","sks"=>1],
            ["nama"=>"Kalkulus","sks"=>3]
        ]
    ],
    [
        "No"=>3,
        "Nama"=>"Tono",
        "matkul"=>[
            ["nama"=>"Rekayasa Perangkat Lunak","sks"=>3],
            ["nama"=>"Analisis dan Perancangan Sistem","sks"=>3],
            ["nama"=>"Komputasi Awan","sks"=>3],
            ["nama"=>"Kecerdasan Bisnis","sks"=>3]
        ]
    ]
];

function total($matkul) {
    $total = 0;
    foreach ($matkul as $m) {
        $total += $m["sks"];
    }
    return $total;
}

function keterangan($total) {
    return ($total > 7) ? "Tidak Revisi" : "Revisi KRS";
}

function warna($total) {
    return ($total > 7) ? "green" : "red";
}
?>

<!DOCTYPE html>
<html>
<body>

<table border="1" cellpadding="10" cellspacing="0">
<tr style="background-color: lightgray;">
    <th>No</th>
    <th>Nama</th>
    <th>Mata Kuliah</th>
    <th>SKS</th>
    <th>Total SKS</th>
    <th>Keterangan</th>
</tr>

<?php foreach ($mahasiswa as $mhs): 
    $total = total($mhs["matkul"]);
    $keterangan = keterangan($total);
    $warna = warna($total);
?>

    <?php foreach ($mhs["matkul"] as $i => $m): ?>
    <tr>
        <td><?= $i == 0 ? $mhs["No"] : "" ?></td>
        <td><?= $i == 0 ? $mhs["Nama"] : "" ?></td>
        <td><?= $m["nama"] ?></td>
        <td><?= $m["sks"] ?></td>

        <td><?= $i == 0 ? $total : "" ?></td>

        <td style="background-color: <?= $i == 0 ? $warna : "" ?>">
            <?= $i == 0 ? $keterangan : "" ?>
        </td>
    </tr>
    <?php endforeach; ?>

<?php endforeach; ?>
</table>

</body>
</html>