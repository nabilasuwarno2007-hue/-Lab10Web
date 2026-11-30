<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    $id = 1;

if ($db->deleteUser($id)) {
    echo "Data user berhasil dihapus!";
} else {
    echo "Gagal menghapus data user.";
}
    $nama = "Andi";
$email = "budi@gmail.com";

if ($db->insertUser($nama, $email)) {
    echo "Data user berhasil ditambahkan!";
} else {
    echo "Gagal menambahkan data user.";
}

    $users = $db->getAllUsers();

    echo "<h2>Daftar Data User</h2>";

    if (count($users) > 0) {
        echo "<table border='1' cellpadding='8'>";
        echo "<tr><th>ID</th><th>Nama</th><th>Email</th></tr>";

        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user["id"]) . "</td>";
            echo "<td>" . htmlspecialchars($user["nama"]) . "</td>";
            echo "<td>" . htmlspecialchars($user["email"]) . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "Belum ada data user.";
    }

    $db->close();

} catch (RuntimeException $e) {
    echo $e->getMessage();
}
?>