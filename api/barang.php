
<?php
session_start();

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = new Database();

    // METHOD GET: Mengambil data barang
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $data = $db->getAllBarang();

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // METHOD POST: Menambahkan barang
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Token CSRF tidak valid.'
    ]);
    exit;
}

        // Memeriksa login
        if (!Auth::check()) {
            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);

            exit;
        }

        // Membaca JSON dari browser
        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);

            exit;
        }

        $nama = trim($input['nama'] ?? '');
        $kategori = trim($input['kategori'] ?? '');
        $harga_jual = $input['harga_jual'] ?? '';
        $harga_beli = $input['harga_beli'] ?? '';
        $stok = $input['stok'] ?? '';
        $gambar = trim($input['gambar'] ?? '');

        // Validasi input
        if (
            $nama === '' ||
            $kategori === '' ||
            !is_numeric($harga_jual) ||
            !is_numeric($harga_beli) ||
            !filter_var($stok, FILTER_VALIDATE_INT) ||
            (int)$stok < 0 ||
            (float)$harga_jual < 0 ||
            (float)$harga_beli < 0
        ) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Data barang tidak valid atau belum lengkap'
            ]);

            exit;
        }

        // Menyimpan data
        $berhasil = $db->insertBarang(
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar
        );

        if ($berhasil) {
            http_response_code(201);

            echo json_encode([
                'success' => true,
                'message' => 'Barang berhasil ditambahkan'
            ]);
        } else {
            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan barang'
            ]);
        }

        exit;
    }
    // METHOD PATCH: Memperbarui sebagian data barang
if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {

    if (!Auth::check()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }

    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Token CSRF tidak valid'
        ]);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    $id = $input['id_barang'] ?? '';
    $harga_jual = $input['harga_jual'] ?? '';

    if (
        !filter_var($id, FILTER_VALIDATE_INT) ||
        (int)$id <= 0 ||
        !is_numeric($harga_jual) ||
        (float)$harga_jual < 0
    ) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID atau harga jual tidak valid'
        ]);
        exit;
    }

    $barang = $db->getBarangById((int)$id);

    if (!$barang) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Barang tidak ditemukan'
        ]);
        exit;
    }

    $berhasil = $db->updateBarang(
        (int)$id,
        $barang['nama'],
        $barang['kategori'],
        $harga_jual,
        $barang['harga_beli'],
        $barang['stok']
    );

    if ($berhasil) {
        echo json_encode([
            'success' => true,
            'message' => 'Harga jual berhasil diperbarui'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal memperbarui harga'
        ]);
    }

    exit;
}
    // METHOD PUT: Memperbarui seluruh data barang
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {

    if (!Auth::check()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }

    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Token CSRF tidak valid'
        ]);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    $id = $input['id_barang'] ?? '';
    $nama = trim($input['nama'] ?? '');
    $kategori = trim($input['kategori'] ?? '');
    $harga_jual = $input['harga_jual'] ?? '';
    $harga_beli = $input['harga_beli'] ?? '';
    $stok = $input['stok'] ?? '';
    $gambar = trim($input['gambar'] ?? '');

    if (
        !filter_var($id, FILTER_VALIDATE_INT) || (int)$id <= 0 ||
        $nama === '' ||
        $kategori === '' ||
        !is_numeric($harga_jual) ||
        !is_numeric($harga_beli) ||
        !filter_var($stok, FILTER_VALIDATE_INT) ||
        (int)$stok < 0 ||
        (float)$harga_jual < 0 ||
        (float)$harga_beli < 0
    ) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Data barang tidak valid atau belum lengkap'
        ]);
        exit;
    }

    $berhasil = $db->updateBarang(
        (int)$id,
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok,
        $gambar
    );

    if ($berhasil) {
        echo json_encode([
            'success' => true,
            'message' => 'Barang berhasil diperbarui'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal memperbarui barang'
        ]);
    }

    exit;
}
   // METHOD DELETE: Menghapus barang
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {

    if (!Auth::check()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }

    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Token CSRF tidak valid'
        ]);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id_barang'] ?? '';

    if (!filter_var($id, FILTER_VALIDATE_INT) || (int)$id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID barang tidak valid'
        ]);
        exit;
    }

    $berhasil = $db->deleteBarang((int)$id);

    if ($berhasil) {
        echo json_encode([
            'success' => true,
            'message' => 'Barang berhasil dihapus'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menghapus barang'
        ]);
    }

    exit;
}

// Method selain GET, POST, dan DELETE
http_response_code(405);

echo json_encode([
    'success' => false,
    'message' => 'Method tidak diizinkan'
]);

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}

