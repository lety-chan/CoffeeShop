<?php

namespace App\Http\Controllers;  

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class LoginController extends Controller
{

    public function login()
    {
         return view('auth.login');
    }

    public function redirectPath(){

         $usuario = Auth::user(); // Usuario autenticado

        switch ($usuario->rol) 
        {
            case 2: //si es admin

                return route('dashboard') ;
               
            break;
               
            default:
                return route('profile') ;
            break;
        }
    }

   //procesar el login
    
    // Cerrar sesión
    public function logout()
    {
        Auth::logout();
        return redirect()-> route ('login');
    }
    
    public function iniciar(Request $r)
   {
    $usuario_prueba = \App\Models\Usuario::where('email', $r->email)->first();
    //$context = $r->all(); //recopila los datos del formulario y después intentar acceder manualmente a cada campo
        // Intentar autenticar
        //'password' Laravel la usa para tomar la contraseña enviada por el formulario ($r->password) y compararla con la contraseña encriptada en la base de datos.
        if (Auth::attempt(['email' => $r->email, 'password' => $r->password])) {
            //dd('todo bien');
            // Si las credenciales son correctas
            return redirect()->intended($this->redirectPath()); // Ruta a la que irá después del login
        }else 
        {     
            // Si las credenciales son incorrectas
            return redirect()-> route ('login')->withErrors(['Email' => 'Credenciales incorrectas']);
        }
   }
    
}

