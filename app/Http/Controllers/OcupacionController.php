<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Ocupacion;
use View;

class OcupacionController extends Controller
{
    public function index()
    {
        $Datos = Array();
        $Datos['ocupacion'] = Ocupacion::all();
        return View ('ocupacion.listado')->with($Datos);
    }

    public function formulario($id=0)
    {
        $Datos = Array(); 
        if ($id==0){
            $Datos['ocupacion'] = new Ocupacion();
            $Datos['operacion'] = 'Guardar';
        }else{

            $Datos['ocupacion'] = Ocupacion::find($id);
            $Datos['operacion'] = 'Guardar Cambios';
        }
        //recuperar datos del jugador a partir del id
       

        return View('ocupacion.formulario')->with($Datos);
    }
    //CRUD 
    public function save(Request $r)
    {
        $context = $r->all();

        switch ($context['operacion']){
            case 'Guardar':
               $ocupacion = new Ocupacion();
               //deben coincidir con
               //<-- tipo de los campos de la bd y los name del formulario -->
               $ocupacion->nombre = $context['nombre'];
               $ocupacion->save();
                break ;
            case 'Guardar Cambios':
               $ocupacion = Ocupacion::find($context['id']);
               $ocupacion->nombre = $context['nombre'];
               $ocupacion->save();
            break;
            case 'Eliminar':
                $ocupacion = Ocupacion::find($context['id']);
                $ocupacion ->delete();
            break;

        }
         return redirect()->route('ocupacion.listado');
    }


}