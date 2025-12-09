<h1>Crear Producto</h1>

<form action="/productos" method="POST">
    @csrf
    <input type="text" name="nombre" placeholder="Nombre"><br>
    <input type="number" step="0.01" name="precio" placeholder="Precio"><br>
    <input type="number" name="stock" placeholder="Stock"><br>
    <input type="text" name="categoria" placeholder="Categoría"><br>
    <button type="submit">Guardar</button>
</form>
