
<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>

    <!-- Menghubungkan CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <header>
        <h3>Formulir Pendaftaran Siswa Baru</h3>
        <p>SMK Coding</p>
    </header>

    <?php
    if (isset($_GET['status'])) {
        if ($_GET['status'] == 'sukses') {
            echo "<p class='sukses'>Pendaftaran berhasil!</p>";
        } else {
            echo "<p class='gagal'>Pendaftaran gagal!</p>";
        }
    }
    ?>

    <form action="proses-pendaftaran-2.php" method="POST">

        <fieldset>

            <legend>Formulir Pendaftaran</legend>

            <p>
                <label>Nama:</label>
                <input type="text" name="nama"
                placeholder="Nama lengkap" required>
            </p>

            <p>
                <label>Alamat:</label>
                <textarea name="alamat" required></textarea>
            </p>

            <p>
                <label>Jenis Kelamin:</label><br>

                <label>
                    <input type="radio" name="jenis_kelamin"
                    value="laki-laki" required>
                    Laki-laki
                </label>

                <label>
                    <input type="radio" name="jenis_kelamin"
                    value="perempuan">
                    Perempuan
                </label>
            </p>

            <p>
                <label>Agama:</label>

                <select name="agama" required>
                    <option value="">-- Pilih Agama --</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                    <option value="Atheis">Atheis</option>
                </select>
            </p>

            <p>
                <label>Sekolah Asal:</label>
                <input type="text" name="sekolah_asal"
                placeholder="Nama sekolah" required>
            </p>

            <p>
                <input type="submit" value="Daftar" name="daftar">
            </p>

        </fieldset>

    </form>

</body>
</html>
