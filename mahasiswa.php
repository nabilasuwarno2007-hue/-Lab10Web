<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mahasiswa1 = new Mahasiswa("20261001", "Andi", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("20261002", "Budi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("20261003", "Citra", "Manajemen");

echo "<h3>Mahasiswa 1</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Mahasiswa 2</h3>";
$mahasiswa2->tampilkanData();

echo "<h3>Mahasiswa 3</h3>";
$mahasiswa3->tampilkanData();

$mahasiswa1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Mahasiswa 1 Setelah Mengubah Program Studi</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Mahasiswa 2 Setelah Perubahan Mahasiswa 1</h3>";
$mahasiswa2->tampilkanData();
?>
