<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Productos;
use View;

class ProductosController extends Controller
{
    /**SELECT productos.id,
		productos.nombre,
        productos.categoria,
        productos.descripcion,
        categoria.nombre as categoria
        FROM productos
        JOIN categoria on categoria.id = productos.categoria */
    public function index()
    {
        return View ('productos.listado');
    }

    public function datos()
    {
        $Datos = Array();
        $Datos['producto'] = Productos::join('categoria', 'producto.categoria', '=', 'categoria.id')
         -> select (
            'producto.id',
            'producto.foto',
            'producto.nombre',
            'producto.descripcion',
            'producto.precio',
            'categoria.nombre AS categoria'
         )
        ->get();
        return response()->json($Datos['producto']);
    }

    public function formulario($id=0)
    {
        $Datos = Array(); 
        $Datos['categoria'] = Categoria::all();
        

        if ($id==0){
            $Datos['productos'] = new Productos();
            $Datos['operacion'] = 'Guardar';
        }else{

            $Datos['productos'] = Productos::find($id);
            $Datos['operacion'] = 'Guardar Cambios';
        }
        //recuperar datos del producto a partir del id
        return View('productos.formulario')->with($Datos);
    }

    //CRUD 
    public function save(Request $r)
    {
        //paquete de texto
        $context = $r->all();
        //paquete de archivos
        $archivo = $r->file('foto');

        switch ($context['operacion']){
            case 'Guardar':
               $producto = new Productos();
               //deben coincidir con
               //<-- nombre de los campos de la bd y los name del formulario -->
               $producto->nombre = $context['nombre'];
               $producto->categoria = $context['categoria'];
               $producto->descripcion = $context['descripcion'];
               $producto->precio = $context['precio'];
               $producto->foto='';
               $producto->save();
               //subirlo al felesystem
               if($r-> hasfile('foto'))
                {
                    $nombrearchivo = 'foto-'.$producto->id.'.'.$archivo->getClientOriginalExtension();
                    //fotos en el nombre de la carpeta donde se va a guardar 
                    $archivo_subido = $archivo -> storeAs('productos',$nombrearchivo,'public');
                    $producto -> foto = $nombrearchivo;
                    $producto -> save();
                }
                return redirect()->route('producto.listado');
            break;
            case 'Guardar Cambios':
                $producto = Productos::find($context['id']);
               //deben coincidir con
               //<-- nombre de los campos de la bd y los name del formulario -->
               $producto->nombre = $context['nombre'];
               $producto->categoria = $context['categoria'];
               $producto->descripcion = $context['descripcion'];
               $producto->precio = $context['precio'];
               $producto->save();
               If($r-> hasfile('foto'))
                {
                    //eliminar la foto anterior
                    if($producto->foto !='')
                    {
                       //eliminar la foto del filesystem
                        //Storage::delete('public/fotos/' . $producto->foto); no funciona
                       Storage::disk('public')->delete('productos/'.$producto->foto);
                    }  
                    //subir la nueva foto
                    $nombrearchivo = 'foto-'.$producto->id.'.'.$archivo->getClientOriginalExtension();
                    //fotos en el nombre de la carpeta donde se va a guardar 
                    $archivo_subido = $archivo -> storeAs('productos',$nombrearchivo,'public');
                    $producto -> foto = $nombrearchivo;
                    $producto -> save();
                }
               return redirect()->route('producto.listado');
            break;
            case 'Eliminar':
                $producto = Productos::find($context['id']);
                if($producto->foto !='')
                {
                    //eliminar la foto del filesystem
                    //Storage::delete('public/fotos/' . $producto->foto); no me funciona
                   Storage::disk('public')->delete('productos/'.$producto->foto);
                }  

                $producto->delete();
                return redirect()->route('producto.listado');
            break;
            //return redirect()->route('jugadores.listado');
        }
    }

}