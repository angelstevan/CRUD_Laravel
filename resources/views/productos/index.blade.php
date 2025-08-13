@extends('layouts.app')

@section('content')
<div class="container">

<h1>Productos</h1>

@if(session('success'))
    <div class="alert alert-sucess">{{ session('success') }}</div>
@endif

<a href="{{ route('productos.create') }}" class="btn btn-sm btn-success">Agregar Producto</a>

<div class="table-responsive">
    <table class="table table-primary">
        <thead>
            <tr>
                <th scope="col">Nombre</th>
                <th scope="col">Precio</th>
                <th scope="col">Marca</th>
                <th scope="col">Stock</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
            <tr class="">

                <td>{{ $producto->nombre }}</td>
                <td>${{ $producto->precio }}</td>
                <td>{{ $producto->marca }}</td>
                <td>{{ $producto->stock }}</td>

                <td>

                    <a href="{{ route('productos.show', $producto) }}" class="btn btn-sm btn-info">Ver</a>
                    <a href="{{ route('productos.edit', $producto) }}" class="btn btn-sm btn-warning">Editar</a>

                    <form action="{{ route('productos.destroy', $producto) }}" method="POST" style="display: inline;">

                        @csrf

                        @method('DELETE')

                        <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar producto?')">Eliminar</button>

                    </form>

                </td>
            </tr>
            @endforeach

            
        </tbody>
    </table>
</div>

</div>
@endsection