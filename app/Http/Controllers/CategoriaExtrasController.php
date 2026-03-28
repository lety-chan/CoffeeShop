<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Categoriaextras;
use View;

class CategoriaExtrasController extends Controller
{
    public function index()
    {
        return View('categoriaextras.listado');
    }
    public function datos()
    {
        $Datos = Array();
        $Datos['categoria'] = Categoriaextras::all();
        return response()->json($Datos['categoria']);

    }

    public function formulario($id=0)
    {
        $Datos = Array(); 
        if ($id==0){
            $Datos['categoria'] = new Categoriaextras();
            $Datos['operacion'] = 'Guardar';
        }else{

            $Datos['categoria'] = Categoriaextras::find($id);
            $Datos['operacion'] = 'Guardar Cambios';
        }
        //recuperar datos del jugador a partir del id
       

        return View('categoriaextras.formulario')->with($Datos);
    }
    //CRUD 
    public function save(Request $r)
    {
        $context = $r->all();

        switch ($context['operacion']){
            case 'Guardar':
               $categoria = new Categoriaextras();
               //deben coincidir con
               //<-- tipo de los campos de la bd y los name del formulario -->
               $categoria->nombre = $context['nombre'];
               $categoria->save();
                break ;
            case 'Guardar Cambios':
               $categoria = Categoriaextras::find($context['id']);
               $categoria->nombre = $context['nombre'];
               $categoria->save();
            break;
            case 'Eliminar':
                $categoria = Categoriaextras::find($context['id']);
                $categoria->delete();
            break;

        }
         return redirect()->route('categoriaextras.listado');
    }


}