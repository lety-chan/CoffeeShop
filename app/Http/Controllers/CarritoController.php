<?php

namespace App\Http\Controllers;
use stdClass;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Categoria;
use App\Models\Productos;
use App\Models\Horarios;
use App\Models\Extras;
use App\Models\Orden;
use App\Models\Canal;
use App\Models\Categoriaextras;
use App\Servicios\ServicioOrden;
use View;

class CarritoController extends Controller
{
    /**SELECT productos.id,
		productos.nombre,
        productos.categoria,
        productos.descripcion,
        categoria.nombre as categoria
        FROM productos
        JOIN categoria on categoria.id = productos.categoria */
    public function productos()
    {
        $Datos = Array();
        $Datos['producto'] = Productos::join('categoria', 'producto.categoria', '=', 'categoria.id')
         -> select (
            'producto.id',
            'producto.foto',
            'producto.nombre',
            'producto.descripcion',
            'producto.precio',
            'categoria.nombre AS categoria',
            'categoria.id AS categoria_id'
         )
        ->where('categoria.id', '=',5)
        ->get();
        //le digo a laravel que me devuelva en formato json
        return response()->json($Datos['producto']);
    }

    public function categoria()
    {
        $Datos = Array();
        $Datos['categoria'] = Categoria::all();
        $Datos['categoriaextra'] = Categoriaextras::all();
        $Datos['extras'] = Extras::all();
        return View('paradero.profile')->with($Datos);
    }
    
    public function horario()
    {
        $Datos = Array();
        $Datos['horario'] = Horario::all();
        return response()->json($Datos['horario']);
    }
   
    public function ordensave(Request $r)
    {   
        /*return response()->json([
            'status' => 'success',
            'recibido' => $context
            ]);*/
        $context = $r->all();
        //aqui se haria la logica para guardar la orden 
        // y el detalle de la orden, se puede usar el servicio para eso
        $s=new ServicioOrden();
            $orden=new StdClass();
            $orden->idcliente = damecliente();//aqui se deberia obtener el id del cliente y si no es null
            $orden->idusuario =dameuser();//aqui se deberia obtener el id del usuario logueado
            $orden->rol=damerol();//aqui se deberia obtener el rol del usuario logueado
            $orden->canal = 'web';
            $orden->idcanal = 0;
            $orden->productos = $context;
        $s->RegistrarOrden($orden);
    }

}