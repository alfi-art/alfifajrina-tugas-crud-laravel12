<h1>Edit Model Jahitan</h1>
<form action="{{ route('produk.update', $produk->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nama Model:</label><br>
    <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}"><br><br>
    
    <label>Harga:</label><br>
    <input type="number" name="harga" value="{{ $produk->harga }}"><br><br>
    
    <button type="submit">Update Data</button>
</form>