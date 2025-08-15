<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body{
            font-family: "Play", sans-serif;
        }
    </style>
    <div class="container mt-4">
        <form action="{{  route('producto.actualizar', $producto->id)}}" method="POST" class="container d-flex flex-column col-md-4 gap-4 bg-light border border-1 p-4 rounded shadow sm">

            @csrf

                <h1>🔄 Actualizar Producto</h1>
                <div class="m-2">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" value="{{ $producto->nombre }}" name="nombre" placeholder="Nombre" required>
                </div>
                <div class="m-2">
                        <label for="descripcion" class="form-label">Descripcion:</label>
                        <input type="text" class="form-control" id="descripcion" value="{{ $producto->descripcion }}" name="descripcion" placeholder="Descripcion" required>
                </div>
                <div class="m-2">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" class="form-control" id="precio" value="{{ $producto->precio }}" name="precio" placeholder="Precio" required>
                </div>
                <div class="m-2">
                        <label for="precio_compra" class="form-label">Precio Compra:</label>
                        <input type="number" class="form-control" id="precio_compra" value="{{ $producto->precio_compra }}" name="precio_compra" placeholder="Precio Compra" required>
                </div>
                <div class="m-2">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" class="form-control" id="stock" value="{{ $producto->stock }}" name="stock" placeholder="Stock" required>
                </div>
                <div class="text-end m-2">
                        <a href="{{ route('producto.index') }}" class="btn btn-info">◀️ Regresar</a>
                        <button type="submit" class="btn btn-primary">🔃 Actualizar</button>
                </div>
        </form>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>