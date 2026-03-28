<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Edad;
use View;

class EdadController extends Controller
{
    public function index()
    {
        $Datos = Array();
        $Datos['edad'] = Edad::all();
        return View ('edad.listado')->with($Datos);
    }

    public function formulario($id=0)
    {
        $Datos = Array(); 
        if ($id==0){
            $Datos['edad'] = new Edad();
            $Datos['operacion'] = 'Guardar';
        }else{

            $Datos['edad'] = Edad::find($id);
            $Datos['operacion'] = 'Guardar Cambios';
        }
        //recuperar datos del jugador a partir del id
       

        return View('edad.formulario')->with($Datos);
    }
    //CRUD 
    public function save(Request $r)
    {
        $context = $r->all();

        switch ($context['operacion']){
            case 'Guardar':
               $edad = new Edad();
               //deben coincidir con
               //<-- tipo de los campos de la bd y los name del formulario -->
               $edad->nombre = $context['nombre'];
               $edad->save();
                break ;
            case 'Guardar Cambios':
               $edad = Edad::find($context['id']);
               $edad->nombre = $context['nombre'];
               $edad->save();
            break;
            case 'Eliminar':
                $edad = Edad::find($context['id']);
                $edad ->delete();
            break;

        }
         return redirect()->route('edad.listado');
    }


}