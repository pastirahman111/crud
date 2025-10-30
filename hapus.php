<?php

include 'koneksi.php';

if (isset($_GET['id_user'])) {
    $id_user = intval($_GET['id_user']);
    $hapus = mysqli_query($conn, "DELETE FROM user WHERE id_user='$id_user'");
    if ($hapus) {
        header('Location: index.php');
        exit; 
    } else {
        echo "Hapus data berhasil";
    }
} else {
    echo "ID pengguna tidak ditemukan";
}
?>