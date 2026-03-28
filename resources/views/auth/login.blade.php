<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Iniciar Sesión</title>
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
  
</head>
<body class="hold-transition register-page">
  <div id="app" class="register-box">
    <!-- /.register-box -->
    <!-- /.register-box admi-->
    <div  class="register-box">
      <div class="card">
        <div class="card-body register-card-body">
          <h5 class="login-box-msg">Iniciar Sesión</h5>
          
          <!-- Bloque de errores -->
          @if ($errors->any())
            <div class="alert alert-danger" role="alert">Contraseña o usuario incorrecto</div>
          @endif

          <!-- Inicio del Formulario con tu ruta y el token -->
          <form action="{{ route('iniciar') }}" method="POST">
            @csrf
            <!-- Campo Email -->
            <div class="input-group mb-3">
              <input type="email" class="form-control" placeholder="Email" name="email" value="{{ old('email') }}">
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
            
            <!-- Botón Submit -->
            <div class="row">
              <div class="col-12">
                <input type="submit" class="btn btn-primary btn-block" name="operacion" value="Iniciar Sesión">
              </div>
            </div>

          </form>
        
        </div>
        <!-- /.form-box -->
      </div><!-- /.card -->
    </div>
  </div>
  <!-- jQuery -->
  <script src="{{asset ('app2025/plugins/jquery/jquery.min.js')}}"></script>
  <!-- Bootstrap 4 -->
  <script src="{{asset ('app2025/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <!-- AdminLTE App -->
  <script src="{{asset ('app2025/dist/js/adminlte.min.js')}}"></script>
</body>
</html>