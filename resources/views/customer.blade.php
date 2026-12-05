<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Nama Pelanggan</h2>
    <table border="1" cellpading="8" cellspace="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Telepon</th>
                <th>Alamat</th>
            </tr>
        </thead> 
        <tbody>
            @foreach ($dataCustomer as $index => $item)
            <tr>
                <td>{{ $index + 1}}</td>
                <td>{{ $item -> name}}</td>
                <td>{{ $item -> phone}}</td>
                <td>{{ $item -> Address }}</td>
            </tr>
            @endforeach
        </tbody>
</body>
</html>