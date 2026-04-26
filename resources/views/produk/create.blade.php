<!DOCTYPE html>
<html>
<head>
    <title>Tambah Model Jahitan</title>
</head>
<body style="font-family: sans-serif; margin: 40px; background-color: #f0f8ff;">

    <h1 style="color: #2c3e50;">Tambah Model Jahitan Baru</h1>
    <a href="{{ route('produk.index') }}" style="text-decoration: none; color: #3498db;">⬅ Kembali ke Katalog</a>
    <br><br>

    <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0,0,0,0.1); max-width: 500px;">
        <form action="{{ route('produk.store') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="font-weight: bold; color: #333;">Nama Model Pakaian:</label><br>
                <input type="text" name="nama_produk" placeholder="Contoh: Gamis Syari" required 
                       style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="font-weight: bold; color: #333;">Ongkos Jahit (Rp):</label><br>
                <input type="number" name="harga" placeholder="Contoh: 150000" required 
                       style="width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <button type="submit" style="width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">
                💾 Simpan ke Katalog
            </button>
        </form>
    </div>

</body>
</html>