
<?php
$db = new Database();

$id = (int) ($_GET["id"] ?? 0);

if ($id > 0) {
    $db->deleteBarang($id);
}

$db->close();

header("Location: /lab10_php_oop/barang/index");
exit;
?>
