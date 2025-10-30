<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" herf="tambah.css">
    <title>Tambah Data</title>
</head>

<style>
    /* CSS untuk halaman Tambah Data */

    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 20px;
    }

    h2 {
        text-align: center;
        color: #333;
    }

    form {
        width: 400px;
        margin: 20px auto;
        padding: 20px;
        background-color: burlywood;
        border: 1px solid #45a049;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    table {
        width: 100%;
        margin-bottom: 20px;
    }

    table td {
        padding: 10px;
    }

    table input[type="text"],
    table input[type="date"] {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    /* Gaya untuk tombol Kembali */
    button.kembali {
        background-color: #f44336;
        /* Merah */
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }

    button.kembali a {
        color: white;
        text-decoration: none;
    }

    button.kembali:hover {
        background-color: #d32f2f;
        /* Warna lebih gelap saat di-hover */
    }

    /* Gaya untuk tombol Simpan */
    button.simpan {
        background-color: #4CAF50;
        /* Hijau */
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        margin-left: 10px;
    }

    button.simpan:hover {
        background-color: #45a049;
    }
</style>

<body>
    <h2>Form Tambah Data</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <table border="1">
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>Username</td>
                <td>:</td>
                <td><input type="text" name="user" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td>:</td>
                <td><input type="text" name="pass" required></td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td>:</td>
                <td><input type="date" name="ttl" required></td>
            </tr>
        </table>
        <button class="kembali"><a href="index.php">Kembali</a></button>
        <button type="submit" name="submit" class="submit">Simpan</button>

    </form>

    <?php
    include 'koneksi.php';
    if (isset($_POST['$submit'])) {
        $nama = $_POST['nama'];
        $user = $_POST['user'];
        $pass = $_POST['pass'];
        $ttl = $_POST['ttl'];

        // Memasukkan data ke dalam tabel 'user'
        $submit = mysqli_query($conn, "INSERT INTO user (nama, username, password, ttl) VALUES (
                '" . $nama . "',
                '" . $user . "',
                '" . $pass . "',
                '" . $ttl . "'
            )");

        // Mengecek apakah query berhasil dijalankan
        if ($submit) {
            header('location:index.php');
        } else {
            echo "Gagal disimpan";
        }
    }
    ?>
</body>

</html>