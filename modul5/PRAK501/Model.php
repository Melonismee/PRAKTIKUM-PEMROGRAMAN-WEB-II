<?php
require_once "Koneksi.php";

function getAllMember()
{
    global $conn;

    $query = "SELECT * FROM member ORDER BY id_member DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    return $stmt->get_result();
}

function getMemberById($id)
{
    global $conn;

    $query = "SELECT * FROM member WHERE id_member = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result();
}

function insertMember($data)
{
    global $conn;

    $nama_member = $data['nama_member'];
    $nomor_member = $data['nomor_member'];
    $alamat = $data['alamat'];
    $tgl_terakhir_bayar = $data['tgl_terakhir_bayar'];

    $query = "INSERT INTO member 
              (nama_member, nomor_member, alamat, tgl_mendaftar, tgl_terakhir_bayar)
              VALUES (?, ?, ?, NOW(), ?)";

    $stmt = $conn->prepare($query);
    $stmt->bind_param(
        "ssss",
        $nama_member,
        $nomor_member,
        $alamat,
        $tgl_terakhir_bayar
    );

    return $stmt->execute();
}

function updateMember($data)
{
    global $conn;

    $id_member = $data['id_member'];
    $nama_member = $data['nama_member'];
    $nomor_member = $data['nomor_member'];
    $alamat = $data['alamat'];
    $tgl_terakhir_bayar = $data['tgl_terakhir_bayar'];

    $query = "UPDATE member SET
                nama_member = ?,
                nomor_member = ?,
                alamat = ?,
                tgl_terakhir_bayar = ?
              WHERE id_member = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param(
        "ssssi",
        $nama_member,
        $nomor_member,
        $alamat,
        $tgl_terakhir_bayar,
        $id_member
    );

    return $stmt->execute();
}

function deleteMember($id)
{
    global $conn;

    $query = "DELETE FROM member WHERE id_member = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    return $stmt->execute();
}

function getAllBuku()
{
    global $conn;

    $query = "SELECT * FROM buku ORDER BY id_buku DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    return $stmt->get_result();
}

function getBukuById($id)
{
    global $conn;

    $query = "SELECT * FROM buku WHERE id_buku = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result();
}

function insertBuku($data)
{
    global $conn;

    $judul_buku = $data['judul_buku'];
    $penulis = $data['penulis'];
    $penerbit = $data['penerbit'];
    $tahun_terbit = $data['tahun_terbit'];

    $query = "INSERT INTO buku 
              (judul_buku, penulis, penerbit, tahun_terbit)
              VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($query);
    $stmt->bind_param(
        "sssi",
        $judul_buku,
        $penulis,
        $penerbit,
        $tahun_terbit
    );

    return $stmt->execute();
}

function updateBuku($data)
{
    global $conn;

    $id_buku = $data['id_buku'];
    $judul_buku = $data['judul_buku'];
    $penulis = $data['penulis'];
    $penerbit = $data['penerbit'];
    $tahun_terbit = $data['tahun_terbit'];

    $query = "UPDATE buku SET
                judul_buku = ?,
                penulis = ?,
                penerbit = ?,
                tahun_terbit = ?
              WHERE id_buku = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param(
        "sssii",
        $judul_buku,
        $penulis,
        $penerbit,
        $tahun_terbit,
        $id_buku
    );

    return $stmt->execute();
}

function deleteBuku($id)
{
    global $conn;

    $query = "DELETE FROM buku WHERE id_buku = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    return $stmt->execute();
}

function getAllPeminjaman()
{
    global $conn;

    $query = "SELECT peminjaman.*, member.nama_member, buku.judul_buku
              FROM peminjaman
              JOIN member ON peminjaman.id_member = member.id_member
              JOIN buku ON peminjaman.id_buku = buku.id_buku
              ORDER BY peminjaman.id_peminjaman DESC";

    $stmt = $conn->prepare($query);
    $stmt->execute();

    return $stmt->get_result();
}

function getPeminjamanById($id)
{
    global $conn;

    $query = "SELECT * FROM peminjaman WHERE id_peminjaman = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result();
}

function insertPeminjaman($data)
{
    global $conn;

    $id_member = $data['id_member'];
    $id_buku = $data['id_buku'];
    $tgl_pinjam = $data['tgl_pinjam'];
    $tgl_kembali = $data['tgl_kembali'];

    $query = "INSERT INTO peminjaman 
              (id_member, id_buku, tgl_pinjam, tgl_kembali)
              VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($query);
    $stmt->bind_param(
        "iiss",
        $id_member,
        $id_buku,
        $tgl_pinjam,
        $tgl_kembali
    );

    return $stmt->execute();
}

function updatePeminjaman($data)
{
    global $conn;

    $id_peminjaman = $data['id_peminjaman'];
    $id_member = $data['id_member'];
    $id_buku = $data['id_buku'];
    $tgl_pinjam = $data['tgl_pinjam'];
    $tgl_kembali = $data['tgl_kembali'];

    $query = "UPDATE peminjaman SET
                id_member = ?,
                id_buku = ?,
                tgl_pinjam = ?,
                tgl_kembali = ?
              WHERE id_peminjaman = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param(
        "iissi",
        $id_member,
        $id_buku,
        $tgl_pinjam,
        $tgl_kembali,
        $id_peminjaman
    );

    return $stmt->execute();
}

function deletePeminjaman($id)
{
    global $conn;

    $query = "DELETE FROM peminjaman WHERE id_peminjaman = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    return $stmt->execute();
}
?>