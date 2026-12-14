
<?php
require_once __DIR__ . '/../../config.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<h2>Demo REST API Artikel</h2>

<form id="formArtikel">
    <label>Judul Artikel</label><br>
    <input type="text" id="judul" required><br><br>

    <label>Isi Artikel</label><br>
    <textarea id="isi" required></textarea><br><br>

    <button type="submit">Tambah Artikel</button>
</form>

<p id="pesan"></p>

<h3>Daftar Artikel</h3>
<div id="daftarArtikel"></div>

<script>
const csrfToken = <?= json_encode($_SESSION['csrf_token']) ?>;
</script>

<script src="../../assets/js/artikel-api.js"></script>
