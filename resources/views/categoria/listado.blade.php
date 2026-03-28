@extends('app.master')

@section('contenido')
<!-- Desde Laravel 8 en adelante, los controladores ya no se llaman así dentro de action() o Route::get().-->
<div id="app" class="p-4 bg-gray-50 min-h-screen">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Listado de categorías</h2>
        <a href="{{ route('categoria.formulario') }}" class="btn btn-outline-secondary">
            Agregar Categoría
        </a>
    </div>

    <div v-if="categorias.length > 0">
        <div v-for="categoria in categorias" :key="categoria.id" class="mb-3">
            <div class="flex items-center justify-between gap-4 rounded-xl border border-gray-200 p-4 shadow-sm bg-white">
                
                <div class="flex flex-col">
                    <a :href="'/categoria/formulario/' + categoria.id" class="text-[#181511] text-lg font-bold hover:text-blue-600">
                        @{{ categoria.nombre }}
                    </a>
                    <span class="text-xs text-gray-400 uppercase">ID: @{{ categoria.id }}</span>
                </div>

                <div 
                    class="w-16 h-16 bg-center bg-cover rounded-lg border border-gray-100 shrink-0"
                    :style="{ backgroundImage: 'url(/storage/Categorias/' + (categoria.foto || 'default.png') + ')' }"
                ></div>
                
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
                   
                   categorias: [],
                   
               }
            }


            ,created(){
                var self = this;
                //cargar los datos iniciales
                var categs= new XMLHttpRequest();
                //se abre la conexion, se indica a que ruta se va a conectar
                categs.open('GET', '{{ route ('categorias.datos') }}', true);
                //se envia la peticion
                //cuando cambia el estado de la peticion
                categs.onreadystatechange = function() {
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
                                self.categorias.push(info[j]);
                            }
                        }
                       
                    }
                     else
                    {
                        console.log("Error en la peticion");
                    }
                };

                categs.send();
                //fin de categorias
        
            }
        });
    </script>
@endsection
@endsection