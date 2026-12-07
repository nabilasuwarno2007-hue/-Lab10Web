<?php
Auth::requireLogin();

$user = Auth::user();
?>

<h2>Profil Pengguna</h2>

<p>Nama: <?= htmlspecialchars($user["nama"]) ?></p>
<p>Email: <?= htmlspecialchars($user["email"]) ?></p>
<p>Role: <?= htmlspecialchars($user["role"]) ?></p>