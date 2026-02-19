<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    @foreach ($data as $item)
        <li>{{ $item->sku }}</li>
        <li>{{ $item->nama_barang }}</li>
        <li>{{ $item->harga_beli }}</li>
        <li>{{ $item->kategori->nama_kategori }}</li>
        <li>{{ $item->kategori->deskripsi }}</li>
        <li>{{ $item->stok }}</li>
        <li>{{ $item->expired_date }}</li>
        <br>
    @endforeach


</body>

</html>
