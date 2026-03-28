<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Registration Page</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('app2025/plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{asset('app2025/plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset ('app2025/dist/css/adminlte.min.css')}}">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <style>
    p{
      text-align: center;
      font-family: cursive;
      font-size: 10px;
     
    }
</style>
</head>
<body class="hold-transition register-page">
<div class="register-box">
  

  <div class="card">
    <div class="card-body register-card-body">
      <h5 class="login-box-msg">Registrate</h5>
      
      <form action="{{ route('autoregistro.save') }}" method="post" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="form-group">
          <input class="form-control" type="file" name="foto" >
        </div>

        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Nombre" name="nombre">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="exampleInputEmail1">Genero</label>
            <select class="form-control" name="genero">
              <option  value='No indica'>Prefiero no decir</option>
              <option  value='Femenino'>Mujer</option>
              <option  value='Masculino'>Hombre</option>
            </select>
        </div>

        <div class="input-group mb-3">
          <input type="email" class="form-control" placeholder="Email" name="email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <!-- Campo Password -->
            <div class="input-group mb-3">
              <input type="password" class="form-control" placeholder="Password" name="password">
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-lock"></span>
                </div>
              </div>
            </div>

        <div class="form-group">
                <label for="exampleInputEmail1">Edad</label>
                <select class="form-control" name="edad">
                @foreach ($edad as $edades)
                    <option  value="{{ $edades->id }}">{{ $edades->nombre }}</option>
                @endforeach
                </select>
        </div>
       
        <div class="form-group">
                <label for="exampleInputEmail1">Ocupación</label>
                <select class="form-control" name="ocupacion">
                @foreach ($ocupacion as $ocupaciones)
                    <option  value="{{ $ocupaciones->id }}">{{ $ocupaciones->nombre }}</option>
                @endforeach
                </select>
        </div>

        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Register</button>
          </div>
          <!-- /.col -->
        </div>
        <div class="row">
        
          <div class="col-12">
            <br>
            <a href="{{ route('login') }}" ><p>Ya tengo una cuenta</p></a>
          </div>
          <!-- /.col -->
        </div>
      </form>
    
    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->

<!-- jQuery -->
<script src="{{asset ('app2025/plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset ('app2025/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset ('app2025/dist/js/adminlte.min.js')}}"></script>
</body>
</html>
