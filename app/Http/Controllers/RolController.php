<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Rol;
use View;

class RolController extends Controller
{
    public function index()
    {
        return View ('rol.listado');
    }
    
    public function datos()
    {
        $Datos = Array();
        $Datos['rol'] = Rol::all();
        return response()->json($Datos['rol']);

    }

    public function formulario($id=0)
    {
        $Datos = Array(); 
        if ($id==0){
            $Datos['rol'] = new Rol();
            $Datos['operacion'] = 'Guardar';
        }else{

            $Datos['rol'] = Rol::find($id);
            $Datos['operacion'] = 'Guardar Cambios';
        }
        //recuperar datos del jugador a partir del id
       

        return View('rol.formulario')->with($Datos);
    }
    //CRUD 
    public function save(Request $r)
    {
        $context = $r->all();

        switch ($context['operacion']){
            case 'Guardar':
               $rol = new Rol();
               //deben coincidir con
               //<-- tipo de los campos de la bd y los name del formulario -->
               $rol->nombre = $context['nombre'];
               $rol->save();
                break ;
            case 'Guardar Cambios':
               $rol = Rol::find($context['id']);
               $rol->nombre = $context['nombre'];
               $rol->save();
            break;
            case 'Eliminar':
                $rol = Rol::find($context['id']);
                $rol->delete();
            break;

        }
         return redirect()->route('rol.listado');
    }


}