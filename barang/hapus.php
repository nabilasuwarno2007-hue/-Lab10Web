
<?php
$db = new Database();

$id = (int) ($_GET["id"] ?? 0);

if ($id > 0) {
    $db->deleteBarang($id);
    $_SESSION["pesan"] = "Data barang berhasil dihapus.";
}

$db->close();

header("Location: /lab10_php_oop/barang/index");
exit;
?>
