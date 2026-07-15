<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista 02</title>
    <link rel="stylesheet" href="{{ asset('css/vista02.css') }}">
</head>
<body>

<div class="contenedor">
    
    <h1> Perfil de usuario </h1>

    <h2>Nombre: {{ $nombre }}</h2>
    <p>Edad: {{ $edad }} años</p>

</div>
    
</body>
</html>