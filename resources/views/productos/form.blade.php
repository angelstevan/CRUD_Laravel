@csrf

<div class="col-12">
<label for="">Nombre</label>
<input type="text" name="nombre" class="form-control" value="{{ old('nombre', $producto->nombre ?? '' ) }}">
</div>

<div class="col-12">
<label for="">Precio</label>
<input type="number" name="precio" class="form-control" value="{{ old('precio', $producto->precio ?? '' ) }}">
</div>

<div class="col-12">
<label for="">Descripcion</label>
<textarea name="descripcion" class="form-control">{{ old('nombre', $producto->descripcion ?? '') }}</textarea>
</div>

<button class="btn btn-success">Guardar</button>