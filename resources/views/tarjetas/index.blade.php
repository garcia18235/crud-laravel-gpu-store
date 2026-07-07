<!DOCTYPE html>
<html>
<head>
             <title> GPU Store</title>
</head>
<body>
           <h1>GPU Store</h1>
            <a href="{{ route('tarjetas.create') }}">Agregar Tarjeta Grafica</a>
           

<br><br>

<table border="1">
<tr>

<th>ID</th>
<th>Marca</th>
<th>Modelo</th>
<th>Memoria</th>
<th>Precio</th>
<th>Stock</th>
<th>Acciones</th>
</tr>
@foreach($tarjetas as $tarjeta)
<tr>

<td>{{ $tarjeta->id }}</td>
<td>{{ $tarjeta->marca }}</td>
<td>{{ $tarjeta->modelo }}</td>
<td>{{ $tarjeta->memoria }}</td>
<td>{{ $tarjeta->precio }}</td>
<td>{{ $tarjeta->stock }}</td>
<td>
<a href="{{ route('tarjetas.edit', $tarjeta->id) }}">EDITAR</a>
<form action="{{ route('tarjetas.destroy', $tarjeta->id) }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')
<button type="submit">ELIMINAR</button>
</form>
</td>
</tr>
@endforeach
</table>

</body>
</html>
