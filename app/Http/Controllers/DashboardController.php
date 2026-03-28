<?php

namespace App\Http\Controllers;
use stdClass;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Categoria;
use App\Models\Productos;
use App\Models\Tamano;
use App\Models\Edad;
use App\Models\Ocupacion;
use App\Models\Extras;
use App\Models\Orden;
use App\Models\Canal;
use App\Models\Categoriaextras;
use App\Servicios\ServicioKpi;
use View;

class DashboardController extends Controller
{

    public function index()
    {
        $datos = array();
        $datos['productos'] = Productos::all();
        $datos['canales'] = Canal::all();
        $datos['categorias'] = Categoria::all();
        $datos['edades'] = Edad::all();
        $datos['ocupaciones'] = Ocupacion::all();
        $datos['generos'] =array('Masculino', 'Femenino', 'No indica');
        return view('dashboard.dashboard')->with($datos);
    }
    public function total_ventas(Request $r)
    {   
        $context = $r->all();
        //dd($context);
        $servicio=new ServicioKpi();
        $objeto=new StdClass();
        if(isset($context['idproducto'])){
            $objeto->idproducto=$context['idproducto'];
        }
        if(isset($context['canal'])){
            $objeto->canal=$context['canal'];
        }
        $info=$servicio->total_ventas($objeto);
       
        $objeto1=new StdClass();
        $objeto1->tendencias=true;
        if(isset($context['idproducto'])){
            $objeto1->idproducto=$context['idproducto'];
        }
        if(isset($context['canal'])){
            $objeto1->canal=$context['canal'];
        }
        //$objeto1->meses=3;
        $info=$servicio->total_ventas($objeto);
        $info2=$servicio->total_ventas($objeto1);
        //dd($info[0]->total);

        $resultado=new stdClass();
        $resultado->total=$info[0]->total;
        $resultado->tendencias=$info2;
        return response()->json($resultado);
    }

    public function ventas_categoria(Request $r)
    {   
        $context = $r->all();
        $servicio=new ServicioKpi();
        $objeto=new StdClass();
        if(isset($context['genero'])){
            $objeto->genero=$context['genero'];
        }
        $resultado=new stdClass();
        $info=$servicio-> ventas_categoria($objeto);
        $resultado->categorias=$info;
        return response()->json($resultado);
    }
    //por producto con filtro
    public function ventas_producto(Request $r)
    {   
        $context = $r->all();
        $servicio=new ServicioKpi();
        $objeto=new StdClass();
        if(isset($context['genero'])){
            $objeto->genero=$context['genero'];
        }
        $resultado=new stdClass();
        $info=$servicio-> ventas_productos($objeto);
        $resultado->productos=$info;
        return response()->json($resultado);
    }

    public function demografico_genero (Request $r){
        $context = $r->all();
        $servicio=new ServicioKpi();
        $objeto=new StdClass();
        if(isset($context['idedad'])){
            $objeto->idedad=$context['idedad'];
        }
        if(isset($context['idocupacion'])){
            $objeto->idocupacion=$context['idocupacion'];
        }
        $resultado=new stdClass();
        $resultado=$servicio->Demograficos_clientes($objeto);
        //dd($resultado);
        return response()->json($resultado);
    }

    public function demografico_edades (Request $r){
        $context = $r->all();
        $servicio=new ServicioKpi();
        $objeto=new StdClass();
        if(isset($context['genero'])){
            $objeto->genero=$context['genero'];
        }
        if(isset($context['idocupacion'])){
            $objeto->idocupacion=$context['idocupacion'];
        }
        $resultado=new stdClass();
        $resultado=$servicio->Demograficos_edad($objeto);
        //dd($resultado);
        return response()->json($resultado);
    }
    
}