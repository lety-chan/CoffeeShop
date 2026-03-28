@extends('app.master')
@section('titulo')
  categoria
@endsection
@section('contenido')
<div class="forms-container">
    <!-- Desde Laravel 8 en adelante, los controladores ya no se llaman así dentro de action() o Route::get().-->
    <form action="{{ route('extras.save') }}" method="post">
      {{ csrf_field() }} 
      <div>
        <input type="hidden" name="id" class="form-control" value="{{$extras->id ?? ''}}">
      </div>
      <div class="form-group">
        <label for="exampleInputEmail1">Nombre</label>
        <input type="text" name="nombre" value="{{$extras->nombre ?? ''}}">
      </div>
      <div class="form-group">
        <label for="exampleInputEmail1">Precio</label>
        <input type="text" name="precio" value="{{$extras->precio ?? ''}}">
      </div>
      <div class="form-group">
        <label for="exampleInputEmail1">Categoría</label>
        <select name="categoria_id">
          @foreach ($categoria as $categoria)
            <option value="{{ $categoria->id }}" 
              @if (isset($extra) && $extra->categoria_id == $categoria->id) selected @endif>
              {{ $categoria->nombre }}
            </option>
          @endforeach
        </select>
      <div>
        <input type="submit" class="btn btn-outline-secondary" name= "operacion" value="{{ $operacion }}">
        @if ($operacion == 'Guardar Cambios')
        <input type="submit" class="btn btn-outline-secondary" name= "operacion" value="Eliminar">
        @endif
      </div>  
    </form>
  </div>
@endsection

