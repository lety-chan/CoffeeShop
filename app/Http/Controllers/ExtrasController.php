<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Categoriaextras;
use App\Models\Extras;
use View;

class ExtrasController extends Controller
{
    public function index()
    {
        return View('extras.listado');
    }
    public function datos()
    {
        $Datos = Array();
        /**SELECT extra.id,
	   extra.nombre,
       extra.precio,
       extra.idcategoria,
       categoriaextra.nombre,
       categoriaextra.id
       FROM extra
       JOIN categoriaextra on categoriaextra.id=extra.idcategoria */
       $Datos['extras'] = Extras::join('categoriaextra', 'extra.idcategoria', '=', 'categoriaextra.id')
         -> select (
            'extra.id',
            'extra.nombre',
            'extra.precio',
            'categoriaextra.nombre AS categoria',
            'categoriaextra.id AS categoria_id'
         )
        ->get();
            
        return response()->json($Datos['extras']); 

    }

    public function formulario($id=0)
    {
        $Datos = Array(); 
        $Datos['categoria'] = Categoriaextras::all();
    
        if ($id==0){
            $Datos['extras'] = new Extras();
            $Datos['operacion'] = 'Guardar';
        }else{

            $Datos['extras'] = Extras::find($id);
            $Datos['operacion'] = 'Guardar Cambios';
        }
        //recuperar datos del jugador a partir del id
       

        return View('extras.formulario')->with($Datos);
    }
    //CRUD 
    public function save(Request $r)
    {
        $context = $r->all();
        switch ($context['operacion']){
            case 'Guardar':
               $extras = new Extras();
               //deben coincidir con
               //<-- tipo de los campos de la bd y los name del formulario -->
               $extras->nombre = $context['nombre'];
               $extras->precio = $context['precio'];
               $extras->idcategoria = $context['categoria_id'];
               $extras->save();
                break ;
            case 'Guardar Cambios':
               $extras = Extras::find($context['id']);
               $extras->nombre = $context['nombre'];
               $extras->precio = $context['precio'];
               $extras->idcategoria = $context['categoria_id'];
               $extras->save();
            break;
            case 'Eliminar':
                $extras = Extras::find($context['id']);
                $extras->delete();
            break;

        }
         return redirect()->route('extras.listado');
    }


}