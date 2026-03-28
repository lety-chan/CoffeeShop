<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Canal;
use View;

class CanalController extends Controller
{
    public function index()
    {
        $Datos = Array();
        $Datos['canal'] = Canal::all();
        return View ('Canal.listado')->with($Datos);
    }

    public function formulario($id=0)
    {
        $Datos = Array(); 
        if ($id==0){
            $Datos['canal'] = new Canal();
            $Datos['operacion'] = 'Guardar';
        }else{

            $Datos['canal'] = Canal::find($id);
            $Datos['operacion'] = 'Guardar Cambios';
        }
        //recuperar datos del jugador a partir del id
       

        return View('Canal.formulario')->with($Datos);
    }
    //CRUD 
    public function save(Request $r)
    {
        $context = $r->all();

        switch ($context['operacion']){
            case 'Guardar':
               $canal = new Canal();
               //deben coincidir con
               //<-- tipo de los campos de la bd y los name del formulario -->
               $canal->nombre = $context['nombre'];
               $canal->save();
                break ;
            case 'Guardar Cambios':
               $canal = Canal::find($context['id']);
               $canal->nombre = $context['nombre'];
               $canal->save();
            break;
            case 'Eliminar':
                $canal = Canal::find($context['id']);
                $canal ->delete();
            break;

        }
         return redirect()->route('canal.listado');
    }


}