@extends('app.master')
@section('titulo')
Productos
@endsection
@section('contenido')
    <div id="app" class="container">
        <!-- Desde Laravel 8 en adelante, los controladores ya no se llaman así dentro de action() o Route::get().-->
        <div>
           <button type="button" class="btn btn-outline-secondary"><a href="{{ route('producto.formulario') }} " style="text-decoration: none;">Agregar</a></button>
        </div>
        
       
           
            <div v-for="producto in productos" class="p-4">
                <div class="flex items-center justify-between gap-6 rounded-xl border border-[#e5e7eb] p-4 shadow-sm bg-white">
                    <div class="flex flex-[2_2_0px] flex-col gap-4">
                        <div class="flex flex-col gap-1">
                            <p class="text-[#897961] text-sm font-normal leading-normal"> @{{ producto.categoria }}</>
                            <p class="text-[#181511] text-base font-bold leading-tight"><a class="text-black hover:no-underline" :href="'/productos/formulario/' + producto.id">@{{ producto.nombre }}</a> - $@{{ producto.precio }}</p>
                            <p class="text-[#897961] text-sm font-normal leading-normal">@{{ producto.descripcion }}</p>
                        </div>
                    </div>
                    <div 
                        class="w-24 h-24 bg-center bg-no-repeat bg-cover rounded-lg border border-gray-100 shadow-inner shrink-0" 
                        v-if="producto.foto != ''" 
                        :style="{ backgroundImage: `url(/storage/productos/${producto.foto})` }">
                    </div>
                    
                </div>
            </div>
      
        
    </div>
    @section('script')
<script>
        var app = new Vue({
            el: '#app',
            //estado inicial de los datos
            data: function() {
               return {
                   
                   productos: [],
               }
            }


            ,created(){
                var self = this;
                //cargar los datos iniciales
                var producs= new XMLHttpRequest();
                //se abre la conexion, se indica a que ruta se va a conectar
                producs.open('GET', '{{ route ('productos.datos') }}', true);
                //se envia la peticion
                //cuando cambia el estado de la peticion
                producs.onreadystatechange = function() {
                 //preguntar si la peticion se a terminado
                    if(this.readyState == 4)
                    {   
                        //preguntar si la respuesta es correcta  
                        if(this.status == 200)
                        {
                            //contenido de la ruta  
                            info=JSON.parse(this.responseText);
                            //asignar a la variable productos el resultado de la peticion
                            for(j=0;j<info.length;j++)
                            {
                                self.productos.push(info[j]);
                            }
                        }
                       else
                    {
                        console.log("Error en la peticion");
                    }
                    }
                     
                };

                producs.send();
                //fin de productos
        
            }
        });
    </script>
@endsection
@endsection