<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Categoria;
use View;

class CategoriaController extends Controller
{
    public function index()
    {
        return View('categoria.listado');

    }
    public function datos()
    {
        $Datos = Array();
        $Datos['categoria'] = Categoria::all();
        return response()->json($Datos['categoria']);

    }

    public function formulario($id=0)
    {
        $Datos = Array(); 
        if ($id==0){
            $Datos['categoria'] = new Categoria();
            $Datos['operacion'] = 'Guardar';
        }else{

            $Datos['categoria'] = Categoria::find($id);
            $Datos['operacion'] = 'Guardar Cambios';
        }
        //recuperar datos del jugador a partir del id
       

        return View('categoria.formulario')->with($Datos);
    }
    //CRUD 
    public function save(Request $r)
    {
        $context = $r->all();

        switch ($context['operacion']){
            case 'Guardar':
               $categoria = new Categoria();
               //deben coincidir con
               //<-- tipo de los campos de la bd y los name del formulario -->
               $categoria->nombre = $context['nombre'];
               $categoria->save();
                break ;
            case 'Guardar Cambios':
               $categoria = Categoria::find($context['id']);
               $categoria->nombre = $context['nombre'];
               $categoria->save();
            break;
            case 'Eliminar':
                $categoria = Categoria::find($context['id']);
                $categoria->delete();
            break;

        }
         return redirect()->route('categoria.listado');
    }


}