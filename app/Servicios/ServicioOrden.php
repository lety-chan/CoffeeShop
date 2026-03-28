<?php

namespace App\Servicios;
use Illuminate\Support\Facades\DB;
use App\Models\Orden;
use App\Models\Detalle_Orden;
use App\Models\Extra_Orden;
use App\Models\Canal;

class ServicioOrden
{   /*un objeto que contiene
     *idcliente quin compro
     *idusuario y idrol del cliente que hace la$o
     *canal (opcional) por donde se hizo la$o
     *idcanal (opcional) identificador del canal
     *fecha(opcional, si no se manda se pone la fecha actual)
     *status(opcional, si no se manda se pone 1=emitida
    */
    public function RegistrarOrden($objeto)
    {
        
        $o = new Orden();
        //opcional
        if(isset($objeto->fecha))
            $o->fecha = $objeto->fecha;
        else
            $o->fecha = hoy();
        $o->idcliente = $objeto->idcliente ?? 0;
        $o->idusuario = $objeto->idusuario;
         
        if(isset($objeto->canal))
            $o->idrol = $objeto->rol;
        else
            $o->idrol = 1;//aqui se deberia obtener el rol del usuario, pero por simplicidad lo dejo asi
        //opcional
        if(isset($objeto->canal))
            $o->canal = $objeto->canal;
        else
            $o->canal ='Web';
        //opcional
        if(isset($objeto->idcanal))
            $o->idcanal = $objeto->idcanal;
        else 
            $o->idcanal =0;

        $o->numeroproductos=0;
        $o->total=0;
        //opcional
        if(isset($objeto->status))
            $o->status = $objeto->status;
        else
            $o->status =1;//1=emitida, 2=proceso, 3=concluida/entregada
        $o->save();

        $total=0;
        $numeroproductos=0;
        
        foreach($objeto->productos as $elemento){
            $d = new Detalle_Orden();
            $d->idorden=$o->id;
            $d->idproducto=$elemento['id'];
            if(isset($elemento['cantidad']))
                $d->cantidad=$elemento['cantidad'];
            else
                $d->cantidad=1;   
            $d->precio=$elemento['precio'];
            if(isset($elemento['promocion']))
                $d->promocion=$elemento['promocion'];
            else
                $d->promocion=0;   
            //suma de precios
            $total=$total+($d->cantidad*$d->precio);
            $numeroproductos=$numeroproductos+$d->cantidad;
            $d->save();
            foreach($elemento['extras'] as $extra){
                $e=new Extra_Orden();
                $e->idextra=$extra['id'];
                $e->precio=$extra['precio'];
                $e->iddetalleorden=$d->id;   
                if(isset($extra['cantidad']))
                    $e->cantidad=$extra['cantidad'];
                else
                    $e->cantidad=1;
                $total=$total+($e->cantidad*$e->precio);
                $e->save();
            }
        }
        $o->total=$total;
        $o->numeroproductos=$numeroproductos;
        $o->save();
    }
}