
async function loadBarang() {
    const container = document.getElementById('daftar-barang');

    container.textContent = 'Memuat data...';

    try {
        const response = await fetch('/lab10_php_oop/api/barang.php');

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error('Gagal mengambil data');
        }

        container.replaceChildren();

        result.data.forEach((barang) => {
            const item = document.createElement('article');
            const nama = document.createElement('h3');
            const kategori = document.createElement('p');
            const harga = document.createElement('p');
            const stok = document.createElement('p');

            nama.textContent = barang.nama;
            kategori.textContent = 'Kategori: ' + barang.kategori;
            harga.textContent = 'Harga jual: Rp' + barang.harga_jual;
            stok.textContent = 'Stok: ' + barang.stok;

           const tombolHapus = document.createElement('button');
tombolHapus.textContent = 'Hapus';

tombolHapus.addEventListener('click', async function () {
    if (!confirm('Yakin ingin menghapus ' + barang.nama + '?')) {
        return;
    }

    try {
        const token = document.getElementById('csrf-token').value;

        const response = await fetch('/lab10_php_oop/api/barang.php', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': token
            },
            body: JSON.stringify({
                id_barang: barang.id_barang
            })
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal menghapus barang');
        }

        alert(result.message);
        await loadBarang();

    } catch (error) {
        alert(error.message);
    }
});

const tombolEdit = document.createElement('button');
tombolEdit.textContent = 'Edit Semua Data';

tombolEdit.addEventListener('click', async function () {
    const id = barang.id_barang;
    const namaBaru = prompt('Nama barang:', barang.nama);
    if (namaBaru === null) return;

    const kategoriBaru = prompt('Kategori:', barang.kategori);
    if (kategoriBaru === null) return;

    const beliBaru = prompt('Harga beli:', barang.harga_beli);
    if (beliBaru === null) return;

    const jualBaru = prompt('Harga jual:', barang.harga_jual);
    if (jualBaru === null) return;

    const stokBaru = prompt('Stok:', barang.stok);
    if (stokBaru === null) return;

    await kirimPerubahan('PUT', {
        id_barang: id,
        nama: namaBaru,
        kategori: kategoriBaru,
        harga_beli: beliBaru,
        harga_jual: jualBaru,
        stok: stokBaru,
        gambar: barang.gambar || ''
    });
});

const tombolPatch = document.createElement('button');
tombolPatch.textContent = 'Ubah Harga Saja';

tombolPatch.addEventListener('click', async function () {
    const hargaBaru = prompt('Masukkan harga jual baru:', barang.harga_jual);
    if (hargaBaru === null) return;

    await kirimPerubahan('PATCH', {
        id_barang: barang.id_barang,
        harga_jual: hargaBaru
    });
});

item.append(nama, kategori, harga, stok, tombolEdit, tombolPatch, tombolHapus);
container.appendChild(item);
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada barang.';
        }

    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', loadBarang);
const formBarang = document.getElementById('form-barang');

if (formBarang) {
    formBarang.addEventListener('submit', async function (event) {
        event.preventDefault();

        const pesan = document.getElementById('pesan-api');

        const dataBarang = {
            nama: document.getElementById('nama').value,
            kategori: document.getElementById('kategori').value,
            harga_beli: document.getElementById('harga_beli').value,
            harga_jual: document.getElementById('harga_jual').value,
            stok: document.getElementById('stok').value,
            gambar: document.getElementById('gambar').value
        };

        const token = document.getElementById('csrf-token').value;

        try {
            const response = await fetch('/lab10_php_oop/api/barang.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': token
                },
                body: JSON.stringify(dataBarang)
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal menyimpan barang.');
            }

            pesan.textContent = result.message;
            formBarang.reset();
            await loadBarang();

        } catch (error) {
            pesan.textContent = error.message;
        }
    });
}
async function kirimPerubahan(method, data) {
    const pesan = document.getElementById('pesan-api');
    const token = document.getElementById('csrf-token').value;

    try {
        const response = await fetch('/lab10_php_oop/api/barang.php', {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': token
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal memperbarui barang');
        }

        pesan.textContent = result.message;
        await loadBarang();

    } catch (error) {
        pesan.textContent = error.message;
    }
}