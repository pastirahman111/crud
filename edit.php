    <?php
    include 'koneksi.php';
    $select = mysqli_query($conn, "SELECT * FROM user WHERE id_user='" . $_GET['id_user'] . "' ");
    $data = mysqli_fetch_array($select);
    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" class="" href="">
        <title>Form Edit Data</title>
    </head>

    <link rel="stylesheet" type="text/css" href="edit.css">

    <body class="edit-page">
        <h2>Form Edit Data</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <table border="1">
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td><input type="text" name="nama" value="<?php echo $data['nama']; ?>"></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td>:</td>
                    <td><input type="text" name="user" value="<?php echo $data['username']; ?>"></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td>:</td>
                    <td><input type="password" name="pass" value="<?php echo $data['password']; ?>"></td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>:</td>
                    <td><input type="text" name="ttl" value="<?php echo $data['ttl']; ?>"></td>
                </tr>
            </table>
            <a href="index.php" class="back-button">Kembali</a>
            <button type="submit" name="submit">Simpan</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $nama = $_POST['nama'];
            $user = $_POST['user'];
            $pass = $_POST['pass'];
            $ttl = $_POST['ttl'];

            $simpan = mysqli_query($conn, "UPDATE user SET
                nama ='" . $nama . "',
                username ='" . $user . "',
                password ='" . $pass . "',
                ttl ='" . $ttl . "'
                WHERE id_user='" . $_GET['id_user'] . "'");

            if ($simpan) {
                header('location:index.php');
            } else {
                echo "Gagal edit";
            }
        }

        ?>
    </body>

    </html>