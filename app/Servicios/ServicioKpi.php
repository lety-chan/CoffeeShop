<?php

namespace App\Servicios;
use Illuminate\Support\Facades\DB;
use App\Models\Orden;
use App\Models\Detalle_Orden;
use App\Models\Extra_Orden;
use App\Models\Canal;
use App\Models\Edad;

class ServicioKpi
{   /*
        //consulta base de  total de ventas 
        select sum(orden.total) as total 
        from orden
        where orden.fecha >= date_sub(now(), interval 3 month);
        ->ventas por producto
            select sum(detalle_orden.precio*detalle_orden.cantidad) as total 
            from orden
            join detalle_orden on detalle_orden.idorden = orden.id
            where orden.fecha >= date_sub(now(), interval 3 month) 
            and detalle_orden.idproducto = 1

        //consulta*mes de  total de ventas 
        select  date_format(orden.fecha, '%Y-%M') as mes,
                sum(orden.total) as total 
        from orden
        where orden.fecha >= date_sub(now(), interval 3 month);
        Group by mes
        order by mes asc
        ->ventas por producto por mes
            select sum(detalle_orden.precio*detalle_orden.cantidad) as total 
            from orden
            join detalle_orden on detalle_orden.idorden = orden.id
            where orden.fecha >= date_sub(now(), interval 3 month) 
            and detalle_orden.idproducto = 1
            Group by mes
            order by mes asc*/
    function total_ventas($objeto){
        if(!isset($objeto->meses)){
            $objeto->meses = 3;
        }
        if(!isset($objeto->tendencias)){
            $objeto->tendencias = false;
        }
        if(!isset($objeto->idproducto)){
            $objeto->idproducto = 0;
        }
        if(!isset($objeto->canal)){
            $objeto->canal ='';
        }

        
        //1-defino la consulta BASE
        if($objeto->idproducto == 0){
        $consulta=Db::table('orden')
            ->select(DB::raw('sum(orden.total) as total'))
            //crudo
            ->whereRaw("orden.fecha >= DATE_SUB(now(), INTERVAL ".$objeto->meses." MONTH)");    
        }
        else{
            $consulta=Db::table('orden')
            ->join('detalle_orden', 'orden.id', '=', 'detalle_orden.idorden')
            ->select(DB::raw('sum(detalle_orden.precio*detalle_orden.cantidad) as total'))
            //crudo
            ->whereRaw("orden.fecha >= DATE_SUB(now(), INTERVAL ".$objeto->meses." MONTH)")
            ->where('detalle_orden.idproducto', '=', $objeto->idproducto);
        }
        if($objeto->canal != ''){
            $consulta->where('orden.canal', '=', $objeto->canal); 
        }
        //2-configuro la consulta    
            if($objeto->tendencias){
                $consulta->addselect(DB::raw('date_format(orden.fecha, "%M-%Y") as mes'))
                        ->groupBy(DB::raw('mes'))
                        ->orderBy(DB::raw('date_format(orden.fecha, "%Y-%m")'), 'asc');
            }
        //3-ejecuto la consulta
        return $consulta->get();
    }
    
    /*
        //consulta sin filtr 
        select  categoria.nombre as categoria,
                sum(detalle_orden.precio*detalle_orden.cantidad ) as total 
        from detalle_orden
        join orden on orden.id=detalle_orden.orden_id
        join producto on producto.id=detalle_orden.producto_id
        join categoria on producto.categoria=categoria.id
        where orden.fecha >= date_sub(now(), interval 3 month)
        Group by categoria.id

        //consulta filtro genero
        select  categoria.nombre as categoria,
                sum(detalle_orden.precio*detalle_orden.cantidad) as total 
        from detalle_orden
        join orden on orden.id=detalle_orden.orden_id
        join producto on producto.id=detalle_orden.producto_id
        join categoria on producto.categoria=categoria.id
        jin cliente on cliente.id=orden.cliente_id
        where orden.fecha >= date_sub(now(), interval 3 month) and cliente.genero = 'masculino'
        Group by categoria.id
    */

    function ventas_categoria($objeto){
         if(!isset($objeto->meses)){
            $objeto->meses = 3;
        }
        
        if(!isset($objeto->genero)){
            $objeto->genero = '';
        }
       
        //1-defino la consulta BASE
        $consulta=Db::table('orden')
            ->join('detalle_orden', 'orden.id', '=', 'detalle_orden.idorden')
            ->join('producto', 'producto.id', '=', 'detalle_orden.idproducto') 
            ->join('categoria', 'categoria.id', '=', 'producto.categoria') 
            ->select(DB::raw(
                'categoria.nombre as categoria,
                 sum(detalle_orden.precio*detalle_orden.cantidad) as total'))
            //crudo
            ->whereRaw("orden.fecha >= DATE_SUB(now(), INTERVAL ".$objeto->meses." MONTH)")
            ->groupBy(DB::raw('categoria.id, categoria.nombre'));

        //2-configuro la consulta    
            if($objeto->genero != ''){
                $consulta->join('cliente', 'cliente.id', '=', 'orden.idcliente') 
                ->where('cliente.genero', '=', $objeto->genero);
            }
        //3-ejecuto la consulta
        return $consulta->get();
    }

    /*
    consulta base
        SELECT COUNT(cliente.id)
        FROM cliente 
    */
    function Demograficos_clientes($objeto){
        if(!isset($objeto->idedad)){
            $objeto->idedad = 0;
        }
        if(!isset($objeto->idocupacion)){
            $objeto->idocupacion = 0;
        }
        
         $consulta=Db::table('cliente')
            ->select(DB::raw('cliente.genero,
            count(cliente.id) as total'))
            ->groupBy(DB::raw('cliente.genero'));
        if($objeto->idedad != 0){
            $consulta->where('cliente.edad', '=', $objeto->idedad); 
        }
        if($objeto->idocupacion != 0){
            $consulta->where('cliente.ocupacion', '=', $objeto->idocupacion); 
        }

        return $consulta->get();

    }
    
    /* ventas por productos
        select  producto.nombre as producto,
                sum(detalle_orden.precio*detalle_orden.cantidad) as total 
        from detalle_orden
        join orden on orden.id=detalle_orden.orden_id
        join producto on producto.id=detalle_orden.producto_id
        where orden.fecha >= date_sub(now(), interval 3 month)
        Group by producto.id
        ->con filtro de genero
        select  producto.nombre as producto,
                sum(detalle_orden.precio*detalle_orden.cantidad) as total 
        from detalle_orden
        join orden on orden.id=detalle_orden.orden_id
        join producto on producto.id=detalle_orden.producto_id
        join cliente on cliente.id=orden.cliente_id
        where orden.fecha >= date_sub(now(), interval 3 month) and cliente.genero = 'masculino'
        Group by producto.id
    */
    function ventas_productos($objeto){
        if(!isset($objeto->meses)){
            $objeto->meses = 3;
        }
        
        if(!isset($objeto->genero)){
            $objeto->genero = '';
        }
        

        //1-defino la consulta BASE
        $consulta=Db::table('orden')
            ->join('detalle_orden', 'orden.id', '=', 'detalle_orden.idorden')
            ->join('producto', 'producto.id', '=', 'detalle_orden.idproducto') 
            ->select(DB::raw(
                'producto.nombre as producto,
                 sum(detalle_orden.precio*detalle_orden.cantidad) as total'))
            //crudo
            ->whereRaw("orden.fecha >= DATE_SUB(now(), INTERVAL ".$objeto->meses." MONTH)")
            ->groupBy(DB::raw('producto.id, producto.nombre'));
        if($objeto->genero != ''){
            $consulta->join('cliente', 'cliente.id', '=', 'orden.idcliente') 
            ->where('cliente.genero', '=', $objeto->genero);
        }
        //3-ejecuto la consulta
        return $consulta->get();
    }         

     /* analisis de edades
        consulta base
            SELECT edad.nombre as edad,
                  COUNT(cliente.id)
            FROM cliente 
            JOIN edad on cliente.edad=edad.id
            GROUP BY edad.id

        consulta filtro 
            SELECT edad.nombre as edad,
                  COUNT(cliente.id)
            FROM cliente 
            JOIN edad on cliente.edad=edad.id
            WHERE cliente.genero = 'masculino'
            GROUP BY edad.id
    */

    function Demograficos_edad($objeto){
        if(!isset($objeto->genero)){
            $objeto->genero = '';
        }
        if(!isset($objeto->idocupacion)){
            $objeto->idocupacion = 0;
        }
        
         $consulta=Db::table('cliente')
            ->join('edad', 'edad.id', '=', 'cliente.edad')
            ->select(DB::raw('edad.nombre as edad,
            count(cliente.id) as total'))
            ->groupBy(DB::raw('edad.id, edad.nombre'));


        if($objeto->genero != ''){
            $consulta->where('cliente.genero', '=', $objeto->genero); 
        }
        if($objeto->idocupacion != 0){
            $consulta->where('cliente.ocupacion', '=', $objeto->idocupacion); 
        }

        return $consulta->get();

    }
}