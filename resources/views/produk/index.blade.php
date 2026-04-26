<!DOCTYPE html>
<html>
<head>
    <title>Katalog Jasa Jahit Alfi</title>
</head>
<body style="font-family: sans-serif; margin: 40px; background-color: #f0f8ff;">

    <h1 style="color: #2c3e50;">Katalog Jasa Jahit</h1>
    <p>Kelola daftar model pakaian wanita.</p>
    
    <a href="{{ route('produk.create') }}" style="padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">
        + Tambah Model Baru
    </a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; background: white;">
        <thead style="background: #3498db; color: white;">
            <tr>
                <th>Nama Model</th>
                <th>Ongkos Jahit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produks as $p)
            <tr>
                <td>{{ $p->nama_produk }}</td>
                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('produk.edit', $p->id) }}" style="color: orange; text-decoration: none; font-weight: bold;">Edit</a> 
                    | 
                    <form action="{{ route('produk.destroy', $p->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin ingin menghapus model ini?')" style="background: none; border: none; color: red; cursor: pointer; font-weight: bold; padding: 0;">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>