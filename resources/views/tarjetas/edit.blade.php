<!DOCTYPE html>
<html>
<head>
         <title>Editar Tarjeta Grafica</title>

</head>
<body>

<h1>Editar Tarjeta Grafica</h1>

<form action="{{ route('tarjetas.update', $tarjeta->id) }}" method="POST">
@csrf
@method('PUT')

<label>Marca:</label><br>
<input type="text" name="marca" value="{{ $tarjeta->marca }}"><br><br>

<label>Modelo:</label><br>
<input type="text" name="modelo" value="{{ $tarjeta->modelo }}"><br><br>

<label>Memoria (GB):</label><br>
<input type="text" name="memoria" value="{{ old('memoria', $tarjeta->getAttribute('memoria')) }}"<br><br>

<label>Precio:</label><br>
<input type="number" step="0.01" name="precio" value="{{ $tarjeta->precio }}"><br><br>

<label>Stock:</label><br>
<input type="number" name="stock" value="{{ $tarjeta->stock }}"><br><br>

<button type="submit">Actualizar</button>
</form>

</body>
</html>

