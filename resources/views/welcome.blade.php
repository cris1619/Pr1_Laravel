<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body{
            font-family: "Play", sans-serif;
        }

        .image-container {
            background-image: url('https://cdn-icons-png.flaticon.com/512/10635/10635076.png');
            text-align: center;
            background-size: 300px;
            background-position: center;
            padding: 100px;
            border-radius: 15px;
        }
  

    </style>

    <div class="container mt-4">
        <h1>🗂️ Administracion</h1>
        <div class="d-grid gap-2 btn btn-lg" >
            <a href="{{ route('producto.index') }}" class="btn btn-info btn-lg">📊 Ir a gestionar Productos</a>
        </div>
        <div class="image-container">
            <img src="https://cdn-icons-png.flaticon.com/512/10635/10635076.png" alt="Imagen de ejemplo">
        </div>
    </div>
   
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>