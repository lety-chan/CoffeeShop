@extends('app.master')
@section('titulo')
Productos
@endsection
@section('contenido')
<div class="forms-container">
    <!-- Desde Laravel 8 en adelante, los controladores ya no se llaman así dentro de action() o Route::get().-->
    <form action="{{ route('producto.save') }}" method="post" enctype="multipart/form-data">
      {{ csrf_field() }} 
      <div>
        <input type="hidden" name="id" class="form-control" value="{{$productos->id ?? ''}}">
      </div>
      <div class="form-group">
        <label for="exampleInputEmail1">Foto</label>
        <input type="file" name="foto" value="{{$productos->foto ?? ''}}">
      </div>
      <div class="form-group">
        <label for="exampleInputEmail1">Nombre</label>
        <input type="text" name="nombre" value="{{$productos->nombre ?? ''}}">
      </div>
      <div class="form-group">
        <label for="exampleInputEmail1">Categoría</label>
        <select name="categoria">
           @foreach ($categoria as $categoria)
              <option  value="{{ $categoria->id }}" {{ $productos->categoria == $categoria->id ? 'selected' : '' }}>{{ $categoria->nombre }}</option>
           @endforeach
          </select>
      </div>
      <div class="form-group">
        <label for="exampleInputEmail1">Descripción</label>
        <input type="text" name="descripcion" value="{{$productos->descripcion ?? ''}}">
      </div>
      <div class="form-group">
        <label for="exampleInputEmail1">Precio</label>
        <input type="text" name="precio" value="{{$productos->precio ?? ''}}">
      </div>
      <div>
        <input type="submit" class="btn btn-outline-secondary" name= "operacion" value="{{ $operacion }}">
        @if ($operacion == 'Guardar Cambios')
        <input type="submit" class="btn btn-outline-secondary" name= "operacion" value="Eliminar">
        @endif
      </div>  
    </form>
  </div>
@endsection

