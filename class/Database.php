
<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        $config = require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // Fungsi User lama
    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM user"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO user (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function insertArtikel($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $judul, $isi);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM user WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Fungsi Barang
    public function getAllBarang()
    {
        $result = $this->conn->query(
            "SELECT * FROM data_barang ORDER BY id_barang DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function insertBarang($nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang
            (nama, kategori, harga_jual, harga_beli, stok, gambar)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssddis",
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar
        );

        return $stmt->execute();
    }

    public function updateBarang($id, $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar = null)
    {
        if ($gambar !== null) {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang
                SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?, gambar=?
                WHERE id_barang=?"
            );

            $stmt->bind_param(
                "ssddisi",
                $nama,
                $kategori,
                $harga_jual,
                $harga_beli,
                $stok,
                $gambar,
                $id
            );
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang
                SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?
                WHERE id_barang=?"
            );

            $stmt->bind_param(
                "ssddii",
                $nama,
                $kategori,
                $harga_jual,
                $harga_beli,
                $stok,
                $id
            );
        }

        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

public function findUserByEmail($email)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, password_hash, role
         FROM user WHERE email = ? LIMIT 1"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->fetch_assoc() ?: null;
}

public function registerUser($nama, $email, $passwordHash)
{
    $role = "user";

    $stmt = $this->conn->prepare(
        "INSERT INTO user (nama, email, password_hash, role)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);

    return $stmt->execute();
}
    public function close()
    {
        $this->conn->close();
    }
}
?>
