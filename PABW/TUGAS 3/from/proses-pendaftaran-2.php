
<?php
include("../database/koneksi.php");

if (isset($_POST['daftar'])) {

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jk = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $sekolah = $_POST['sekolah_asal'];

    $sql = "INSERT INTO calon_siswa
            (nama, alamat, jenis_kelamin, agama, sekolah_asal)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $nama,
            $alamat,
            $jk,
            $agama,
            $sekolah
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: from.daftar.php?status=sukses");
            exit;
        } else {
            header("Location: from.daftar.php?status=gagal");
            exit;
        }

        mysqli_stmt_close($stmt);

    } else {
        die("Query Error: " . mysqli_error($db));
    }

} else {
    die("Akses dilarang...");
}
?>
