<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav>
        <a href ="beranda"> beranda </a>
    </nav>

    <h1> Profile </h1>
    <p> nama : {{$nama}} </p>
    <p> nim : {{$nim}} </P>
    <p> kelas : {{$kelas}} </p>

    @if ($status === 'aktif')
        <p> Status : Akyif </P>
    @else 
        <p> Status: Tdk </p>
    @endif

</body>

</html> 