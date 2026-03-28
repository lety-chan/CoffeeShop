<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Usuario;
use App\Models\Cliente;

function probar_helper() {
    return "¡El helper funciona correctamente!";
}

function hoy( $formato = 'Y-m-d H:i:s' ) {
    date_default_timezone_set('America/Merida');
    return date($formato);
}

function dameuser() 
{
    return Auth::id(); // Devuelve el ID directamente o null si no hay sesión
}
function damecliente() 
{
    if (Auth::check() && Auth::user()->rol == 1) {
    // 2. Buscamos al cliente
    $cliente = Cliente::where('idusuario', Auth::id())->first();
    // 3. Verificamos que el cliente exista antes de pedir el ID
        if ($cliente) {
            return $cliente->id;
        }
    }
    return null;
}
function damerol() 
{
    return Auth::check() ? Auth::user()->rol : null;
}

