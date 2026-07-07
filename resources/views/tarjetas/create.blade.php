<!DOCTYPE html>
<html>
<head>

       <title>Registrar Tarjeta Grafica</title>

</head>
<body>

      <form action="{{ route('tarjetas.store') }}" method="POST">
        @csrf
<label>Marca:</label><br>
<input type="text" name="marca"><br><br>

<label>Modelo:</label><br>
<input type="text" name="modelo"><br><br>

<label>Memoria (GB):</label><br>
<input type="number" name="memoria"><br><br>

<label>Precio:</label><br>
<input type="number" step="0.01" name="precio"><br><br>

<label>Stock:</label><br>
<input type="number" name="stock"><br><br>

<button type="submit">Guardar</button>
</form>

</body>
</html>
