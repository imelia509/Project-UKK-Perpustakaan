<?php
include '../koneksi.php';
$id = $_GET['id'];
$buku = mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku='$id'");
if ($buku) {
    echo "<script>alert('✅ Data Berhasil Dihapus'); window.location.assign('?halaman=data_buku');</script>";
} else {
    echo "<script>alert('❌ Data Gagal Dihapus'); window.location.assign('?halaman=data_buku');</script>";
}
