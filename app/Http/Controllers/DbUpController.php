<?php

namespace App\Http\Controllers;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Usuario;
use App\Models\Edad;
use App\Models\Ocupacion;
//modelos para orden
use App\Models\Productos;
use App\Models\Extras;
use App\Servicios\ServicioOrden;
use View;

class DbUpController extends Controller
{  
    var $generos = array('Masculino', 'Femenino', 'No indica'); 
    var $canales = array('WEB', 'APP', 'KIOSKO', 'TAQUILLA'); 
    //crear clientes
    public function clientes(){
        //libreria para generar datos ficticios
        $faker = Faker::create();
        $edades = Edad::all();
        $password =  bcrypt('1234');

        $ocupaciones = Ocupacion::all();
        for ($i = 1; $i <= 300; $i++) {
            $usuario = new Usuario();
            $usuario->email = $faker->email();
            $usuario->password = $password;
            $usuario->foto = '';
            $usuario->rol = 1; 
            $usuario->save();
            
            $name = $faker->name();
            $apellido = $faker->lastName();

            $cliente = new Cliente();
            $cliente->nombre = $name.' '.$apellido;
            $cliente->idusuario = $usuario->id ;
            $cliente->edad = $edades->random()->id;
            $cliente->ocupacion = $ocupaciones->random()->id;
            $cliente->genero = $faker->randomElement($this->generos);
            $cliente->fecha = $faker->dateTimeBetween($startDate = '-2 year', $endDate = 'now');
            $cliente->puntos = 0;
            $cliente->save();
        }
    }//fin clientes

    public function ordenes()
    {
        $faker = Faker::create();
        $clientes = Cliente::all();
        $productos = Productos::all();
        $extras = Extras::all();

        for ($i = 1; $i <= 300; $i++) {
            $servicio = new ServicioOrden();
            
            $objeto = new \stdClass();
            $objeto->fecha = $faker->dateTimeBetween($startDate = '-1 year', $endDate = 'now');
            $objeto->idcliente =$clientes->random()->id;
            $objeto->idusuario = 0;
            $objeto->rol =1;
            $objeto->canal =$faker->randomElement($this->canales);
            $objeto->idcanal =0;
            

            $total=0;
            $numeroproductos=0;
            
            $num_produc = $faker->numberBetween(1,count($productos));
            $lista_produc = $productos->random($num_produc);
            $objeto->productos=array();
            
            foreach($lista_produc as $p)
            {
                $num_extras = $faker->numberBetween(1,count($extras));
                $lista_extras= $extras->random($num_extras);
                $miextras=array();
                //agrga extras cada producto
                foreach($lista_extras as $e)
                {
                    $miextras[]=[
                        'id'=>$e->id,
                        'precio'=>$e->precio,
                        'cantidad'=>1
                    ];
                }
                
                $objeto->productos[]=[
                    'id'=>$p->id,
                    'precio'=>$p->precio,
                    'promocion'=>0,
                    'cantidad'=>1,
                    'extras'=>$miextras
                ];
            }
            $servicio->RegistrarOrden($objeto);
        }       
    } //fin ordenes
}