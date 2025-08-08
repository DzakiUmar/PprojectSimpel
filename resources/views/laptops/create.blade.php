<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f0f8ff;
        margin: 0;
        padding: 0;
    }

    #laptopForm {
        max-width: 600px;
        margin: 30px auto;
        padding: 30px;
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0, 123, 255, 0.2);
        border: 1px solid #dbe9ff;
    }

    #laptopForm label {
        display: block;
        margin-top: 15px;
        color: #0056b3;
        font-weight: bold;
    }

    #laptopForm input[type="text"],
    #laptopForm input[type="number"],
    #laptopForm input[type="file"],
    #laptopForm textarea {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #b3d7ff;
        border-radius: 5px;
        background: #f8fbff;
        transition: border 0.3s ease;
    }

    #laptopForm input:focus,
    #laptopForm textarea:focus {
        outline: none;
        border-color: #3399ff;
        box-shadow: 0 0 5px rgba(51, 153, 255, 0.4);
    }

    #laptopForm button {
        margin-top: 20px;
        padding: 12px 20px;
        background-color: #007bff;
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    #laptopForm button:hover {
        background-color: #0056b3;
    }

    @media screen and (max-width: 768px) {
        #laptopForm {
            padding: 20px;
        }
    }
</style>

<form id="laptopForm" action="{{ route('laptops.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Nama</label>
    <input type="text" name="nama" required>

    <label>Merk</label>
    <input type="text" name="merk" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" required></textarea>

    <label>Harga</label>
    <input type="number" name="harga" required>

    <label>Prosesor</label>
    <input type="text" name="prosesor" required>

    <label>RAM (GB)</label>
    <input type="number" name="ram" required>

    <label>Penyimpanan (GB)</label>
    <input type="number" name="penyimpanan" required>

    <label>Gambar (opsional)</label>
    <input type="file" name="gambar">

    <button type="submit">Simpan</button>
</form>

<script>
    document.getElementById('laptopForm').addEventListener('submit', function(event) {
        let form = event.target;
        let valid = true;
        let errors = [];

        let nama = form.nama.value.trim();
        let merk = form.merk.value.trim();
        let deskripsi = form.deskripsi.value.trim();
        let harga = parseFloat(form.harga.value);
        let prosesor = form.prosesor.value.trim();
        let ram = parseInt(form.ram.value);
        let penyimpanan = parseInt(form.penyimpanan.value);
        let gambar = form.gambar.files[0];

        if (!nama) {
            valid = false;
            errors.push("Nama harus diisi.");
        }

        if (!merk) {
            valid = false;
            errors.push("Merk harus diisi.");
        }

        if (!deskripsi) {
            valid = false;
            errors.push("Deskripsi harus diisi.");
        }

        if (isNaN(harga) || harga < 0) {
            valid = false;
            errors.push("Harga harus berupa angka lebih dari 0.");
        }

        if (!prosesor) {
            valid = false;
            errors.push("Prosesor harus diisi.");
        }

        if (isNaN(ram) || ram <= 0) {
            valid = false;
            errors.push("RAM harus angka dan lebih dari 0.");
        }

        if (isNaN(penyimpanan) || penyimpanan <= 0) {
            valid = false;
            errors.push("Penyimpanan harus angka dan lebih dari 0.");
        }

        if (gambar) {
            const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            if (!allowedTypes.includes(gambar.type)) {
                valid = false;
                errors.push("Gambar harus berupa file JPG, JPEG, PNG, atau GIF.");
            }
            if (gambar.size > 2 * 1024 * 1024) {
                valid = false;
                errors.push("Ukuran gambar tidak boleh lebih dari 2MB.");
            }
        }

        if (!valid) {
            event.preventDefault();
            alert("Terjadi kesalahan:\n\n" + errors.join("\n"));
        }
    });
</script>