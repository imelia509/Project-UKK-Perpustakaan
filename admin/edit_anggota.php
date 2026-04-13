<?php
include '../koneksi.php';
$id = $_GET['id'];
$query_anggota = mysqli_query($koneksi, "SELECT*FROM anggota WHERE id_anggota='$id'");
$data_anggota = mysqli_fetch_array($query_anggota);
?>
<h4>👥 Edit Data Anggota</h4>
<form method="post" action="#" class="mt-3">
    <input value="<?= $data_anggota['nis'] ?>" type="number" name="nis" class="form-control mb-2" placeholder="Masukan NIS" required>
    <input value="<?= $data_anggota['nama_anggota'] ?>" type="text" name="nama_anggota" class="form-control mb-2" placeholder="Masukan Nama Anggota" required>
    <input value="<?= $data_anggota['username'] ?>" type="text" name="username" class="form-control mb-2" placeholder="Masukan username" required>
    <input value="<?= $data_anggota['password'] ?>" type="text" name="pass" class="form-control mb-2" placeholder="Masukan password" required>
    <input value="<?= $data_anggota['kelas'] ?>" type="text" name="kelas" class="form-control mb-2" placeholder="Masukan kelas" required>
    <input value="<?= $data_anggota['alamat'] ?>" type="text" name="alamat" class="form-control mb-2" placeholder="Masukan alamat" required>
    <button type="submit" name="tombol" class="btn btn-primary">💾Simpan</button>
</form>
<?php
if (isset($_POST['tombol'])) {
    $nis = $_POST['nis'];
    $nama_anggota = $_POST['nama_anggota'];
    $username = $_POST['username'];
    $pass = $_POST['pass'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];
    include '../koneksi.php';
    $query = "UPDATE anggota SET nis='$nis',nama_anggota='$nama_anggota',username='$username',password='$pass',kelas='$kelas',alamat='$alamat' WHERE id_anggota='$id'";
    $data = mysqli_query($koneksi, $query);
    if ($data) {
        echo "<script>alert('✅ Data Berhasil Disimpan'); window.location.assign('?halaman=data_anggota');</script>";
    } else {
        echo "<script>alert('❌ Data Gagal Disimpan'); window.location.assign('?halaman=data_anggota');</script>";
    }
}
