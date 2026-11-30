<?php
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$db = new Database();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Nama dan email harus diisi dengan benar.";
    } else {
        if ($db->insertUser($nama, $email)) {
            echo "Data berhasil disimpan!";
        } else {
            echo "Gagal menyimpan data.";
        }
    }
}

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "text", [], true);

$form->displayForm();

$db->close();
?>