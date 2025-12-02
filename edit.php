<?php
require 'koneksi.php';
$id = $_GET['id'];
$query = $koneksi->query("SELECT * FROM tamu WHERE id='$id'");
$data = $query->fetch_assoc();
?>


    <h1>Edit Data Tamu</h1>
    <form action="proses.php" method="post">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" value="<?= $data['nama'] ?>">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="<?= $data['email'] ?>">
        </div>
        <div class="mb-3">
            <label for="komentar" class="form-label">Komentar</label>
            <textarea class="form-control" name="komentar"><?= $data['komentar'] ?></textarea>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>

