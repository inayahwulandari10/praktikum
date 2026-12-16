<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
</head>
<body>

<h2>Form Tambah Barang</h2>

<form action="{{ route('barang.store') }}" method="POST">
    @csrf

    <label>Kode Barang</label><br>
    <input type="text" name="kode_barang"
           placeholder="BRG-001">
    @error('kode_barang')
        <p style="color:red">{{ $message }}</p>
    @enderror
    <br><br>

    <label>Nama Barang</label><br>
    <input type="text" name="nama_barang">
    <br><br>

    <label>Kategori Barang</label><br>
    <select name="kategori_barang">
        <option value="">Pilih Kategori</option>
        <option value="Elektronik">Elektronik</option>
        <option value="Alat Tulis">Alat Tulis</option>
        <option value="Perabot">Perabot</option>
        <option value="Pakaian">Pakaian</option>
        <option value="Lainnya">Lainnya</option>
    </select>
    <br><br>

    <label>Status</label><br>
    <select name="status">
        <option value="Aktif">Aktif</option>
        <option value="Tidak Aktif">Tidak Aktif</option>
    </select>
    <br><br>

    <button type="submit">Simpan</button>

    <a href="/barang">Kembali</a>

</form>

</body>
</html>