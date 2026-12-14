<?php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<h2>Daftar Barang dari REST API</h2>

<div id="daftar-barang" aria-live="polite">
    Data akan dimuat...
</div>

<hr>

<h2>Tambah Barang melalui API</h2>

<form id="form-barang">
    <input type="hidden" id="csrf-token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <label>Nama Barang</label><br>
    <input type="text" id="nama" required>
    <br><br>

    <label>Kategori</label><br>
    <input type="text" id="kategori" required>
    <br><br>

    <label>Harga Beli</label><br>
    <input type="number" id="harga_beli" min="0" required>
    <br><br>

    <label>Harga Jual</label><br>
    <input type="number" id="harga_jual" min="0" required>
    <br><br>

    <label>Stok</label><br>
    <input type="number" id="stok" min="0" required>
    <br><br>

    <label>Nama File Gambar (opsional)</label><br>
    <input type="text" id="gambar">
    <br><br>

    <button type="submit">Simpan Barang</button>

</form>

<p id="pesan-api" aria-live="polite"></p>

<script src="/lab10_php_oop/assets/js/barang-api.js" defer></script>
