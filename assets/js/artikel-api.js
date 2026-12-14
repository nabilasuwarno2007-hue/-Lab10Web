
const API_URL = '../../api/artikel.php';

// Mengambil dan menampilkan artikel
async function tampilkanArtikel() {
    const response = await fetch(API_URL);
    const hasil = await response.json();

    const daftar = document.getElementById('daftarArtikel');

    if (hasil.success) {
        daftar.innerHTML = '';

        hasil.data.forEach(artikel => {
            daftar.innerHTML += `
                <div>
                    <h4>${artikel.judul}</h4>
                    <p>${artikel.isi}</p>
                </div>
            `;
        });
    }
}

// Menambahkan artikel
document.getElementById('formArtikel').addEventListener('submit', async function(e) {
    e.preventDefault();

    const judul = document.getElementById('judul').value;
    const isi = document.getElementById('isi').value;

    const response = await fetch(API_URL, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify({
            judul: judul,
            isi: isi
        })
    });

    const hasil = await response.json();

    document.getElementById('pesan').textContent = hasil.message;

    if (hasil.success) {
        document.getElementById('formArtikel').reset();
        tampilkanArtikel();
    }
});

// Menampilkan artikel saat halaman dibuka
tampilkanArtikel();
