<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
</head>
<body>

<h2>Data Barang</h2>

@if(session('success'))
    <div style="
        background-color: #d1fae5;
        color: #065f46;
        padding: 15px;
        border: 1px solid #6ee7b7;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 15px;
    ">
        ✓ {{ session('success') }}
    </div>
@endif

<a href="{{ route('barang.create') }}">
    + Tambah Barang
</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>No</th>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Kategori Barang</th>
        <th>Status</th>
        <th>Tanggal Dibuat</th>
    </tr>

    @foreach($barangs as $barang)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $barang->kode_barang }}</td>
        <td>{{ $barang->nama_barang }}</td>
        <td>{{ $barang->kategori_barang }}</td>

        <td>
            @if($barang->status == 'Aktif')
                <span style="color:green">
                    Aktif
                </span>
            @else
                <span style="color:red">
                    Tidak Aktif
                </span>
            @endif
        </td>

        <td>{{ $barang->created_at }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>