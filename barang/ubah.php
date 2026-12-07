
<?php
$db = new Database();

$id = (int) ($_GET["id"] ?? 0);
$data = $db->getBarangById($id);

if (!$data) {
    echo "<p>Data barang tidak ditemukan.</p>";
    $db->close();
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $kategori = $_POST["kategori"] ?? "";
    $harga_jual = $_POST["harga_jual"] ?? 0;
    $harga_beli = $_POST["harga_beli"] ?? 0;
    $stok = $_POST["stok"] ?? 0;

    $gambar = null;

    if (!empty($_FILES["file_gambar"]["name"])) {
        $folder = __DIR__ . "/../../gambar/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $filename = basename($_FILES["file_gambar"]["name"]);
        $tujuan = $folder . $filename;

        if (move_uploaded_file($_FILES["file_gambar"]["tmp_name"], $tujuan)) {
            $gambar = "gambar/" . $filename;
        }
    }

    $db->updateBarang(
        $id, $nama, $kategori, $harga_jual,
        $harga_beli, $stok, $gambar
    );

    header("Location: /lab10_php_oop/barang/index");
    exit;
}
?>

<h2>Ubah Barang</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Nama Barang</label><br>
    <input type="text" name="nama"
        value="<?= htmlspecialchars($data['nama']); ?>" required><br><br>

    <label>Kategori</label><br>
    <select name="kategori">
        <?php foreach (["Komputer", "Elektronik", "Hand Phone"] as $kategori): ?>
            <option value="<?= $kategori; ?>"
                <?= $data['kategori'] === $kategori ? "selected" : ""; ?>>
                <?= $kategori; ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Harga Jual</label><br>
    <input type="number" name="harga_jual"
        value="<?= $data['harga_jual']; ?>" required><br><br>

    <label>Harga Beli</label><br>
    <input type="number" name="harga_beli"
        value="<?= $data['harga_beli']; ?>" required><br><br>

    <label>Stok</label><br>
    <input type="number" name="stok"
        value="<?= $data['stok']; ?>" required><br><br>

    <label>Ganti Gambar (opsional)</label><br>
    <input type="file" name="file_gambar" accept="image/*"><br><br>

    <button type="submit">Simpan Perubahan</button>
</form>

<?php $db->close(); ?>
