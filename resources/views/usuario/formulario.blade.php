@extends('app.master')
@section('titulo')
 Crear/Editar Usuario
@endsection
@section('contenido')
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">

      <div class="card shadow">
        <div class="card-body">

          <h5 class="card-title text-center mb-4">
            Crear Administrador
          </h5>

          <form action="{{ route('usuario.save') }}" method="POST" enctype="multipart/form-data">
              @csrf
              @if ($operacion == 'Guardar Cambios')
                  <input type="hidden" name="id" value="{{ $usuario->id }}">
              @endif
              <div class="form-group">
                <input class="form-control" type="file" name="foto" >
              </div>
              <!---->
              <div class="form-group">
                <label for="exampleInputEmail1">Nombre</label>
                <input type="text" class="form-control" id="exampleInputEmail1"  name="nombre" value="{{$usuario->nombre ?? ''}}">
              </div>
              <!---->
              <div class="form-group">
                <label for="exampleInputEmail1">Email address</label>
                <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email" value="{{$usuario->email ?? ''}}">
              </div>
              <!---->
              <div class="form-group">
                <label for="exampleInputPassword1">Password</label>
                <input type="password" class="form-control" id="exampleInputPassword1" name="password" value="">
              </div>
              <!---->
              <div class="form-group">
                <label for="exampleInputEmail1">Tipo</label>
                <select name="rol">
                @foreach ($roles as $rol)
                    <option  value="{{ $rol->id }}" {{ $usuario->rol == $rol->id ? 'selected' : '' }}>{{ $rol->nombre }}</option>
                @endforeach
                </select>
            </div>
              <!---->
              <div class="form-group">
                <label for="exampleInputPassword1">Telefono</label>
                <input type="text" class="form-control"  name="telefono" value="">
              </div>
              <!---->
              <input type="submit" class="btn btn-primary" name= "operacion" value="{{ $operacion }}">
              @if ($operacion == 'Guardar Cambios')
              <input type="submit" class="btn btn-primary" name= "operacion" value="Eliminar">
              @endif
          </form>

        </div>
      </div>

    </div>
  </div>
</div>


@endsection