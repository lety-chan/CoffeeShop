<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Metodo;
use View;

class MetodoController extends Controller
{
    public function index()
    {
        $Datos = Array();
        $Datos['metodo'] = Metodo::all();
        return View ('metodo.listado')->with($Datos);
    }

    public function formulario($id=0)
    {
        $Datos = Array(); 
        if ($id==0){
            $Datos['metodo'] = new Metodo();
            $Datos['operacion'] = 'Guardar';
        }else{

            $Datos['metodo'] = Metodo::find($id);
            $Datos['operacion'] = 'Guardar Cambios';
        }
        //recuperar datos del jugador a partir del id
       

        return View('metodo.formulario')->with($Datos);
    }
    //CRUD 
    public function save(Request $r)
    {
        $context = $r->all();

        switch ($context['operacion']){
            case 'Guardar':
               $metodo = new Metodo();
               //deben coincidir con
               //<-- tipo de los campos de la bd y los name del formulario -->
               $metodo->nombre = $context['nombre'];
               $metodo->save();
                break ;
            case 'Guardar Cambios':
               $metodo = Metodo::find($context['id']);
               $metodo->nombre = $context['nombre'];
               $metodo->save();
            break;
            case 'Eliminar':
                $metodo = Metodo::find($context['id']);
                $metodo ->delete();
            break;

        }
         return redirect()->route('metodo.listado');
    }


}