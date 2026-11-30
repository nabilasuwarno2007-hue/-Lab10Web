<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    echo "<h2>Data Form Berhasil Diterima</h2>";

    echo "<pre>";
    foreach ($_POST as $key => $value) {
        if (is_array($value)) {
            echo htmlspecialchars($key) . ": ";
            echo htmlspecialchars(implode(", ", $value)) . "\n";
        } else {
            echo htmlspecialchars($key) . ": ";
            echo htmlspecialchars($value) . "\n";
        }
    }
    echo "</pre>";
} else {
    echo "Tidak ada data yang dikirim.";
}
?>