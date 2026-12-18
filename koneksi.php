<?php
$host = mysqli_connect("localhost", "root", "", "unipma");

if (!$host) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['npm'])) {
    $npm = $_GET['npm'];
    mysqli_query($host, "DELETE FROM mahasiswa WHERE npm='$npm'") or die(mysqli_error($host));
    header("location:index.php?pesan=hapus");
    exit;
}

if (isset($_POST['update'])) {
    $npm_lama = $_POST['npm_lama'];
    $npm = $_POST['npm'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $kelas = $_POST['kelas'];

    mysqli_query($host, "UPDATE mahasiswa SET npm='$npm', nama='$nama', alamat='$alamat', kelas='$kelas' WHERE npm='$npm_lama'") or die(mysqli_error($host));
    header("location:index.php?pesan=update");
    exit;
}

if (isset($_GET['aksi']) && $_GET['aksi'] == 'edit' && isset($_GET['npm'])) {
    $npm = $_GET['npm'];
    $q = mysqli_query($host, "SELECT * FROM mahasiswa WHERE npm='$npm'") or die(mysqli_error($host));
    $d = mysqli_fetch_array($q);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Data Mahasiswa</title>
        <link rel="stylesheet" href="style.css" type="text/css">
    </head>
    <body>
        <h3>Edit Data Mahasiswa</h3>
        <a href="index.php">Kembali</a>
        <br/><br/>
        <form method="post" action="koneksi.php">
            <input type="hidden" name="npm_lama" value="<?php echo $d['npm']; ?>">
            <table>
                <tr>
                    <td>NPM</td>
                    <td><input type="text" name="npm" value="<?php echo $d['npm']; ?>"></td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td><input type="text" name="nama" value="<?php echo $d['nama']; ?>"></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><input type="text" name="alamat" value="<?php echo $d['alamat']; ?>"></td>
                </tr>
                <tr>
                    <td>Kelas</td>
                    <td><input type="text" name="kelas" value="<?php echo $d['kelas']; ?>"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><button type="submit" name="update">Simpan</button></td>
                </tr>
            </table>
        </form>
    </body>
    </html>
    <?php
    exit;
}
?>