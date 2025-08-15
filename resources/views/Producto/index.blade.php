<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

</head>
<body class="">

    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body{
            font-family: "Play", sans-serif;
        }
        thead {
            background: linear-gradient(90deg, #0d6efd, #6610f2);
            color: white;
        }
        thead th {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

    </style>
    <div class="container mt-4">

        <h1>📊 Gestion de Productos</h1>


        <table class="table">
            <thead class="table-primary" >
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th class="text-center" >Descripcion</th>
                <th>Precio</th>
                <th>Precio Venta</th>
                <th>Stock</th>
                <th>Acciones</th>
                <th></th>
            </tr>
        </thead>
        <tbody class="table">
                @foreach($productos as $producto)
                <tr>
                    <td class="table-info">{{$producto->id}}</td>
                    <td>{{$producto->nombre}}</td>
                    <td class="text-center">{{$producto->descripcion}}</td>
                    <td>{{$producto->precio}}</td>
                    <td>{{$producto->precio_compra}}</td>
                    <td>{{$producto->stock}}</td>
                    <td>                        
                        <a href="{{ route('producto.editar', $producto->id) }}"class = "btn btn-success btn-sm"> 🔄 Actualizar</a>
                    </td>
                    <td>
                       <form action="{{ route('producto.eliminar', $producto->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">🗙 Eliminar</button>
                        </form> 
                    </td>
                </tr>
                @endforeach       
        </tbody>
        </table>
    <div class="text-end">
        <a href="{{ route('producto.welcome') }}" class="btn btn-info btn-sm">◀️ Volver al menu</a>
        <a href="{{ route('producto.crear') }}" class="btn btn- btn-sm">➕ Agregar Producto</a>

    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
<footer>
     
</footer>
</div>
</html>