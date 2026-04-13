<?php
include '../koneksi.php';
$id = $_GET['id'];
$anggota = mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota='$id'");
if ($anggota) {
    echo "<script>alert('✅ Data Berhasil Dihapus'); window.location.assign('?halaman=data_anggota');</script>";
} else {
    echo "<script>alert('❌ Data Gagal Dihapus'); window.location.assign('?halaman=data_anggota');</script>";
}
