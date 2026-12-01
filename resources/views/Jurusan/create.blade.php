<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurusan</title>
</head>
<body>
    <h1>Tambah Data Jurusan</h1>

    <form action="{{ route('jurusan.store') }}" method="POST">
    @csrf
    <div>
        <label>Kode Jurusan</label>
        <input type="text" name="kode"
            value="{{ old('kode') }}">
        @error('kode')
            <p style="color:red">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label>Nama Jurusan</label>
        <input type="text" name="nama"
            value="{{ old('nama') }}">
        @error('nama')
            <p style="color:red">{{ $message }}</p>
        @enderror
    </div>
    <label>Jenjang</label><br>
<select name="jenjang" required>
    <option value="">Pilih Jenjang</option>
    <option value="S1">S1</option>
    <option value="S2">S2</option>
    <option value="S3">S3</option>
</select>

<br><br>

<label>Akreditasi</label><br>
<select name="akreditasi" required>
    <option value="">Pilih Akreditasi</option>
    <option value="Unggul">Unggul</option>
    <option value="A">A</option>
    <option value="B">B</option>
    <option value="C">C</option>
</select>

<br><br>

<label>Keterangan</label><br>
<textarea name="keterangan"></textarea>

<br><br>

    <button type="submit">Simpan</button>
    <a href="{{ route('jurusan.index') }}">Kembali</a>
</form>
</body>
</html>