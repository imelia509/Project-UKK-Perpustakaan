<h4>👥 Tambah Data Anggota</h4>
<form method="post" action="#" class="mt-3">
    <input type="number" name="nis" class="form-control mb-2" placeholder="Masukan NIS" required>
    <input type="text" name="nama_anggota" class="form-control mb-2" placeholder="Masukan Nama Anggota" required>
    <input type="text" name="username" class="form-control mb-2" placeholder="Masukan username" required>
    <input type="text" name="pass" class="form-control mb-2" placeholder="Masukan password" required>
    <input type="text" name="kelas" class="form-control mb-2" placeholder="Masukan kelas" required>
    <input type="text" name="alamat" class="form-control mb-2" placeholder="Masukan alamat" required>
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
    $query = "INSERT INTO anggota(nis,nama_anggota,username,password,kelas,alamat) VALUES('$nis','$nama_anggota','$username','$pass','$kelas','$alamat')";
    $data = mysqli_query($koneksi, $query);
    if ($data) {
        echo "<script>alert('✅ Data Berhasil Disimpan'); window.location.assign('?halaman=data_anggota');</script>";
    } else {
        echo "<script>alert('❌ Data Gagal Disimpan'); window.location.assign('?halaman=input_anggota');</script>";
    }
}
