
<?php
if (isset($_SESSION["pesan"])) {
    echo '<p style="color: green; font-weight: bold;">' .
         htmlspecialchars($_SESSION["pesan"]) .
         '</p>';

    unset($_SESSION["pesan"]);
}

$db = new Database();
$barang = $db->getAllBarang();
?>

<h2>Daftar Barang</h2>

<p>
    <a href="/lab10_php_oop/barang/tambah">+ Tambah Barang</a>
</p>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Jual</th>
        <th>Harga Beli</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php if (!empty($barang)): ?>
        <?php $no = 1; ?>
        <?php foreach ($barang as $row): ?>
            <tr>
                <td><?= $no++; ?></td>
              <td>
    <?php
   $nama = strtolower($row['nama']);

if (strpos($nama, 'xiaomi') !== false) {
    $gambar = "images/xiaomi.jpg";
} elseif (strpos($nama, 'oppo') !== false) {
    $gambar = "images/oppo.jpg";
} elseif (strpos($nama, 'samsung') !== false) {
    $gambar = "images/samsung.jpg";
} else {
    $gambar = $row['gambar'];
}

   if (empty($gambar)) {
    $nama = strtolower($row['nama']);

    if (strpos($nama, 'samsung') !== false) {
        $gambar = "images/samsung.jpg";
    } elseif (strpos($nama, 'xiaomi') !== false) {
        $gambar = "images/xiaomi.jpg";
    } elseif (strpos($nama, 'oppo') !== false) {
        $gambar = "images/oppo.jpg";
    }
}
    ?>

    <?php if (!empty($gambar)): ?>
        <img src="/lab10_php_oop/<?= htmlspecialchars($gambar); ?>" width="80">
    <?php else: ?>
        Tidak ada gambar
    <?php endif; ?>
</td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['kategori']); ?></td>
                <td><?= htmlspecialchars($row['harga_jual']); ?></td>
                <td><?= htmlspecialchars($row['harga_beli']); ?></td>
                <td><?= htmlspecialchars($row['stok']); ?></td>
                <td>
                    <a href="/lab10_php_oop/barang/ubah?id=<?= $row['id_barang']; ?>">Ubah</a>
                    |
                    <a href="/lab10_php_oop/barang/hapus?id=<?= $row['id_barang']; ?>">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="8">Belum ada data barang.</td>
        </tr>
    <?php endif; ?>
</table>

<?php $db->close(); ?>
