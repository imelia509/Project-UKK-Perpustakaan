<?php
$kunci = isset($_POST['kunci']) ? $_POST['kunci'] : '';
?>
<form action="?halaman=cari" method="post">
    <label class="text-muted">Yuk Cari Buku.</label>
    <input type="text" name="kunci" class="form-control mb-2" required placeholder="Masukan Judul Buku">
    <button type="submit" class="btn btn-primary mb-4">🔎 Cari</button>
</form>
<h4>🔎 Pencarian Buku "<?= $kunci ?>"</h4>
<div class="row">
    <?php
    include '../koneksi.php';
    $data_buku = mysqli_query($koneksi, "SELECT*FROM buku WHERE judul_buku LIKE '%$kunci'");
    foreach ($data_buku as $buku) {
    ?>
        <div class="col-md-3">
            <div class="card shadow-sm p-3 d-flex">
                <h5><?= $buku['judul_buku'] ?></h5>
                <p><strong>pengarang :</script> <?= $buku['pengarang'] ?></p>
                <p><strong>penerbit :</script> <?= $buku['penerbit'] ?></p>
                <p><strong>Diterbitkan tahun :</script> <?= $buku['tahun_terbit'] ?></p>
                <?php if ($buku['status'] == "tersedia") { ?>
                    <span class="badge bg-success mb-1">✅ Tersedia</span>
                    <?php
                    $link = "'❓ apakah anda yakin ingin meminjam buku $buku[judul_buku]',$buku[id_buku]";
                    ?>
                    <a onclick="pinjam(<?= $link  ?>)" class="btn btn-primary text-white">🛒 pinjam</a>
                <?php } else { ?>
                    <span class="badge bg-danger mb-1">❌ Tidak Tersedia</span>
                    <a class="btn btn-primary text-white disabled">🛒 Pinjam</a>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>