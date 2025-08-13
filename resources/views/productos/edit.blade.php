@extends('layouts.app')

@section('content')

<div class="container">

<h1>Editar Producto</h1>

<form  action="{{ route('productos.update', $producto) }}" method="POST">

@include('productos.form', ['producto' => $producto])
@csrf
@method('PUT')

</form>

</div>
@endsection