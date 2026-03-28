<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Tamano;
use View;

class TamanoController extends Controller
{
    public function index()
    {
        return View ('tamano.listado');
    }

    public function datos()
    {
        $Datos = Array();
        $Datos['tamano'] = Tamano::all();
        return response()->json($Datos['tamano']);
    }

    public function formulario($id=0)
    {
        $Datos = Array(); 
        if ($id==0){
            $Datos['tamano'] = new Tamano();
            $Datos['operacion'] = 'Guardar';
        }else{

            $Datos['tamano'] = Tamano::find($id);
            $Datos['operacion'] = 'Guardar Cambios';
        }
        //recuperar datos del jugador a partir del id
       

        return View('tamano.formulario')->with($Datos);
    }
    //CRUD 
    public function save(Request $r)
    {
        $context = $r->all();

        switch ($context['operacion']){
            case 'Guardar':
               $tamano = new Tamano();
               //deben coincidir con
               //<-- tipo de los campos de la bd y los name del formulario -->
               $tamano->nombre = $context['nombre'];
               $tamano->save();
                break ;
            case 'Guardar Cambios':
               $tamano = Tamano::find($context['id']);
               $tamano->nombre = $context['nombre'];
               $tamano->save();
            break;
            case 'Eliminar':
                $tamano = Tamano::find($context['id']);
                $tamano ->delete();
            break;

        }
         return redirect()->route('tamano.listado');
    }


}