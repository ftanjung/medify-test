<html>
<head>
<style>
    body { font-family: sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #000; padding: 5px; text-align: left; }
    footer { position: fixed; bottom: 0; font-size: 10px; }
</style>
</head>
<body>
    <footer>Dicetak pada: {{$waktu}} WIB</footer>
    <h2>Kategori Item</h2>
    <p>Kode: {{$data->kode}}<br>Nama: {{$data->nama}}</p>
    <table>
        <tr><th>No</th><th>Kode</th><th>Nama</th><th>Jenis</th><th>Supplier</th></tr>
        @foreach($data->items as $item)
        <tr><td>{{$loop->iteration}}</td><td>{{$item->kode}}</td><td>{{$item->nama}}</td><td>{{$item->jenis}}</td><td>{{$item->supplier}}</td></tr>
        @endforeach
    </table>
</body>
</html>