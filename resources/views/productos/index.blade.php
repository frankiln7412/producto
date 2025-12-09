<h1>Lista de Productos</h1>

<a href="/productos/create">Crear Producto</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Categoría</th>
    </tr>

    @foreach($productos as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->nombre }}</td>
        <td>{{ $p->precio }}</td>
        <td>{{ $p->stock }}</td>
        <td>{{ $p->categoria }}</td>
    </tr>
    @endforeach
</table>
