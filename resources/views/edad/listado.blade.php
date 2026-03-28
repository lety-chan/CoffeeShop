@extends('app.master')

@section('contenido')
<div id="app" class="p-4 bg-gray-50 min-h-screen">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Rango de Edades</h2>
        <a href="{{ route('edad.formulario') }}" class="btn btn-outline-secondary">
            Agregar Rango de Edad
        </a>
    </div>

    <div v-if="edad.length > 0">
        <div v-for="edad in edad" :key="edad.id" class="mb-3">
            <div class="flex items-center justify-between gap-4 rounded-xl border border-gray-200 p-4 shadow-sm bg-white hover:shadow-md transition">
                
                <div class="flex flex-col gap-1">
                    <a :href="'/edad/formulario/' + edad.id" class="text-[#181511] text-lg font-bold hover:text-blue-600 transition">
                        @{{edad.nombre}}
                    </a>
                   
                </div>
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
                   edad: <?php echo json_encode($edad); ?>,
               }
            }
        });
    </script>
@endsection
@endsection