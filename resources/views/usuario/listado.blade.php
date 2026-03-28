@extends('app.master')

@section('contenido')
<div id="app" class="p-4 bg-gray-50 min-h-screen">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Listado de Usuarios</h2>
        <a href="{{ route('usuario.formulario') }}" class="btn btn-outline-secondary">
            Agregar Usuario
        </a>
    </div>
  
    <div v-if="usuarios.length > 0">
        <div v-for="user in usuarios" :key="user.id" class="mb-3">
            <div class="flex items-center justify-between gap-4 rounded-xl border border-gray-200 p-4 shadow-sm bg-white hover:shadow-md transition">
                
                <div class="flex flex-col gap-1">
                    <input type="hidden" name="id" value="@{{ user.id }}">
                    <a :href="'/usuario/formulario/' + user.id" class="text-[#181511] text-lg font-bold hover:text-blue-600">
                        @{{ user.email }}
                    </a>
                    <div class="text-sm text-gray-500">
                        <p class="text-xs uppercase font-semibold text-gray-400">Rol: @{{ user.rol }}</p>
                    </div>
                </div>

                <div 
                    class="w-16 h-16 bg-center bg-cover rounded-full border border-gray-100 shadow-inner shrink-0"
                    :style="{ backgroundImage: 'url(/storage/perfiles/' + (user.foto || 'user-icon.avif') + ')' }"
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
                   //la $variable debe coincidor con como definiste los datos en tu controller
                   usuarios: <?php echo json_encode($usuarios); ?>,
                   
               }
            }


        });
    </script>
    @endsection
    @endsection