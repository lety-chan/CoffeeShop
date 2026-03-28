<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Rol;
use App\Models\Usuario;
use App\Models\Cliente;
use App\Models\Edad;
use App\Models\Ocupacion;
use Illuminate\Support\Facades\Storage;
use View;

class UsuarioController extends Controller
{
    public function index()
    {
        $Datos = Array();
        /* SELECT usuarios.id ,
            usuarios.foto ,
            usuarios.nombre ,
            usuarios.email, 
            usuarios.telefono, 
            usuarios.puntos, 
            rol.nombre AS rol  
        from usuarios 
        JOIN rol
        on rol.id = usuarios.rol;
         */
        //$Datos['jugadores'] = Jugador::all();
        $Datos['usuarios'] = Usuario::join('rol', 'usuarios.rol', '=', 'rol.id')
         -> select (
            'usuarios.id',
            'usuarios.foto',
            'usuarios.email',
            'rol.nombre AS rol'
         )
         -> get();
        return View ('usuario.listado')->with($Datos);
    }
    
    public function clienteindex()
    {
        $Datos = Array();
        /* SELECT cliente.nombre,
       cliente.genero,
       cliente.puntos,
       cliente.ocupacion,
       usuarios.email,
       edad.nombre as edad,
       ocupacion.nombre as ocupacion
       from cliente 
       JOIN usuarios on cliente.idusuario=usuarios.id
       JOIN edad on cliente.edad=edad.id
       JOIN ocupacion on cliente.ocupacion=ocupacion.id;
         */
        //$Datos['jugadores'] = Jugador::all();
        $Datos['cliente'] =
        Usuario::join('usuarios', 'usuarios.id', '=', 'cliente.idusuario');
        Usuario::join('edad', 'cliente.edad', '=', 'edad.id');
        Usuario::join('ocupacion', 'cliente.ocupacion', '=', 'ocupacion.id')
         -> select (
            'cliente.id',
            'cliente.nombre',
            'cliente.genero',
            'cliente.puntos',
            'cliente.ocupacion',
            'usuarios.foto',
            'usuarios.email',
            'edad.nombre AS edad',
            'ocupacion.nombre AS ocupacion'
         )
         -> get();
        return View ('usuario.listado')->with($Datos);
    }

    public function formulario($id=0)
    {
        $Datos = Array(); 
        $Datos['roles'] = Rol::all();

        if ($id==0){
            $Datos['usuario'] = new Usuario();
            $Datos['operacion'] = 'Guardar';
        }else{
           
            $Datos['usuario'] = Usuario::find($id);
            $Datos['operacion'] = 'Guardar Cambios';
        }
        //recuperar datos del jugador a partir del id

        return View('usuario.formulario')->with($Datos);
    }
//CRUD
    public function save(Request $r)
    {
        //paquete de texto
        $context = $r->all();
        //paquete de archivos
        $archivo = $r->file('foto');

        switch ($context['operacion']){
            case 'Guardar':
               $usuario = new Usuario();
               //deben coincidir con
               //<-- nombre de los campos de la bd y los name del formulario -->
               $usuario->email = $context['email'];
               $usuario->password = bcrypt($context['password']);
               $usuario->rol = 2;
               $usuario->foto='';
               $usuario->save();
               //subirlo al felesystem
               if($r-> hasfile('foto'))
                {
                    $nombrearchivo = 'foto-'.$usuario->id.'.'.$archivo->getClientOriginalExtension();
                    //fotos en el nombre de la carpeta donde se va a guardar 
                    $archivo_subido = $archivo -> storeAs('Perfiles',$nombrearchivo,'public');
                    $usuario -> foto = $nombrearchivo;
                    $usuario -> save();
                }
                return redirect()->route('usuario.listado');
            break;
            case 'Guardar Cambios':
                $usuario = Usuario::find($context['id']);
               //deben coincidir con
               //<-- nombre de los campos de la bd y los name del formulario -->
               $usuario->email = $context['email'];
               $usuario->password = bcrypt($context['password']);
               $usuario->save();
               If($r-> hasfile('foto'))
                {
                    //eliminar la foto anterior
                    if($usuario->foto !='')
                    {
                       //eliminar la foto del filesystem
                        //Storage::delete('public/fotos/' . $usuario->foto); no funciona
                       Storage::disk('public')->delete('Perfiles/'.$usuario->foto);
                    }  
                    //subir la nueva foto
                    $nombrearchivo = 'foto-'.$usuario->id.'.'.$archivo->getClientOriginalExtension();
                    //fotos en el nombre de la carpeta donde se va a guardar 
                    $archivo_subido = $archivo -> storeAs('Perfiles',$nombrearchivo,'public');
                    $usuario -> foto = $nombrearchivo;
                    $usuario -> save();
                }
               return redirect()->route('usuario.listado');
            break;
            case 'Eliminar':
                $usuario = Usuario::find($context['id']);
                if($usuario->foto !='')
                {
                    //eliminar la foto del filesystem
                    //Storage::delete('public/fotos/' . $usuario->foto); no me funciona
                   Storage::disk('public')->delete('Perfiles/'.$usuario->foto);
                }  

                $usuario->delete();
                return redirect()->route('usuario.listado');
            break;
            //return redirect()->route('jugadores.listado');
        }
    }

    public function autoregistro()
    {
        $Datos = Array(); 
        $Datos['usuarios'] = usuario::all();
        
        $Datos['rol'] = rol::all();
        $Datos['edad'] = edad::all();
        $Datos['ocupacion'] = ocupacion::all();
        
        return view ('usuario.autoregistro')->with($Datos);
    }

    public function saveautoregistro(Request $r)
    {
        $context = $r->all();
        $archivo = $r->file('foto');

        $usuario = new Usuario();
        $usuario->email = $context['email'];
        $usuario->password = bcrypt($context['password']);
        $usuario->foto = '';
        $usuario->rol = 1; 
        $usuario->save();
        
        $cliente = new Cliente();
        $cliente->nombre = $context['nombre'];
        $cliente->idusuario = $usuario->id;
        $cliente->edad = $context['edad'];
        $cliente->puntos = 0;
        $cliente->fecha = hoy();
        $cliente->ocupacion = $context['ocupacion'];
        $cliente->genero = $context['genero'];
        $cliente->save();

        
        if($r->hasfile('foto'))
        {
            $nombrearchivo = 'foto-'.$usuario->id.'.'.$archivo->getClientOriginalExtension();
            $archivo->storeAs('Perfiles', $nombrearchivo, 'public');
            $usuario->foto = $nombrearchivo;
            $usuario->save();
        }

        // 1. Loguear al usuario
        Auth::login($usuario);

        // 2. IMPORTANTE: Regenerar la sesión para que el perfil lo reconozca
        $r->session()->regenerate();

        // 3. Redirigir usando el nombre de la ruta
        return redirect()->route('profile');
    }

    public function profile()
    {    
        // 1. Verificamos si hay un usuario logueado
        $usuario = Auth::user();

        if (!$usuario) {
            // Si no hay usuario, lo mandamos al login con un mensaje
            return redirect()->route('login')->withErrors(['login' => 'Inicia sesión para ver tu perfil']);
        }

        // 2. Pasamos el objeto usuario directamente a la vista
        return view('usuario.profile', compact('usuario'));
    }  

    
}