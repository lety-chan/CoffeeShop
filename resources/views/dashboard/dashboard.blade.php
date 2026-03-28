@extends('app.master')

@section('contenido')
<div  class="justify-center">
    <div id="app" class="layout-content-container flex flex-col  flex-1">
        <div class="flex flex-wrap justify-between gap-3 p-4">
            <div class="flex min-w-72 flex-col gap-3">
                <p class="text-[#897961] text-sm font-normal leading-normal">Entraste como administrador</p>
                <p class="text-[#181511] tracking-light text-[32px] font-bold leading-tight">Consola Ecommerce</p>
                <p class="text-[#897961] text-sm font-normal leading-normal">Overview of key performance indicators for your coffee shop.</p>
            </div>
            <div class="flex min-w-72 flex-col gap-3">
                <div class="dropdown">
                    <button class="btn btn-light border dropdown-toggle w-100 text-start d-flex justify-content-between align-items-center" 
                            type="button" 
                            data-bs-toggle="dropdown" 
                            aria-expanded="false">
                        Catalogos
                    </button>

                    <ul class="dropdown-menu w-100">
                        <li>
                            <a class="dropdown-item" href="{{ route('categoria.listado') }}">
                                <i class="bi bi-list-ul me-2"></i> Categorias
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('categoriaextras.listado') }}">
                                <i class="bi bi-list-ul me-2"></i> Categorias de Extras
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('extras.listado') }}">
                                <i class="bi bi-list-ul me-2"></i> Extras
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('producto.listado') }}">
                                <i class="bi bi-list-ul me-2"></i> Productos
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('metodo.listado') }}">
                                <i class="bi bi-list-ul me-2"></i> Metodos de Pago
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('canal.listado') }}">
                                <i class="bi bi-list-ul me-2"></i> Canales
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('edad.listado') }}">
                                <i class="bi bi-list-ul me-2"></i> Edades
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('ocupacion.listado') }}">
                                <i class="bi bi-list-ul me-2"></i> Ocupaciones
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('tamano.listado') }}">
                                <i class="bi bi-list-ul me-2"></i> Tamaños
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('rol.listado') }}">
                                <i class="bi bi-list-ul me-2"></i> Roles
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('usuario.listado') }}">
                                <i class="bi bi-list-ul me-2"></i> Usuarios
                            </a>
                        </li>
                    </ul>
                    </div>
            </div>
        </div>
        <h2 class="text-[#181511] text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Indicadores de ventas</h2>
        <p class="text-[#897961] px-4 text-sm font-normal leading-normal">Últimos 3 meses.</p>
        <div class="flex flex-wrap gap-4 px-4 py-6">
            <div class="flex min-w-72 flex-1 flex-col gap-2 rounded-lg border border-[#e6e1db] p-6">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col gap-2">
                        <p class="text-[#181511] text-base font-medium leading-normal">Ventas totales</p>
                        <p class="text-[#181511] tracking-light text-[32px] font-bold leading-tight truncate">$@{{total_ventas}}</p>
                        <div class="flex gap-1">
                            <p class="text-[#897961] text-base font-normal leading-normal">Promedio diario</p>
                            <p class="text-[#078810] text-base font-medium leading-normal">$@{{promedioDiario}}</p>
                        </div>
                    </div>
                    <p lass="text-[#181511] text-base font-medium leading-normal">filtros</p>
                    <div class="flex items-center">
                        <select v-model="filtro_chart1.canal" class="custom-select h-9 cursor-pointer rounded-md border border-[#e6e1db] bg-white px-3 py-1 text-xs font-semibold text-[#897961] focus:border-[#897961] focus:ring-0">
                            <option value=''>Canales</option>
                            <option v-for="canal in canales" :key="canal.nombre" :value="canal.nombre">@{{canal.nombre}}</option>
                        </select>
                    </div>
                    <div class="flex items-center">
                        <select v-model="filtro_chart1.idproducto" class="custom-select h-9 cursor-pointer rounded-md border border-[#e6e1db] bg-white px-3 py-1 text-xs font-semibold text-[#897961] focus:border-[#897961] focus:ring-0">
                            <option value=0>Productos</option>
                            <option v-for="producto in productos" :key="producto.id" :value="producto.id">@{{producto.nombre}}</option>
                        </select>
                    </div>
                </div>

                <div class="grid min-h-[180px] grid-flow-col gap-6 grid-rows-[1fr_auto] items-end justify-items-center px-3">
                    <div>
                        <!-- aqui va la grafica 1
                         *abrimos el componente -->
                        <evndchart
                        :options="chart1.configuracion"
                        :series="chart1.series">
                        </evndchart>

                    </div>
                   
                </div>
            </div>
            <!--div grafica 2-->
            <div class="flex min-w-72 flex-1 flex-col gap-2 rounded-lg border border-[#e6e1db] p-6">
                <div class="flex items-start justify-between">
                   <div class="flex flex-col gap-2">
                        <p class="text-[#181511] text-base font-medium leading-normal">Analisis de categorias</p>
                        
                    </div>
                    <p lass="text-[#181511] text-base font-medium leading-normal">filtros por</p>
                    <div class="flex items-center">
                        <select v-model="filtro_chart3" class="custom-select h-9 cursor-pointer rounded-md border border-[#e6e1db] bg-white px-3 py-1 text-xs font-semibold text-[#897961] focus:border-[#897961] focus:ring-0">
                            <option value=''>Genero</option>
                            <option v-for="genero in generos" :key="genero" :value="genero">@{{genero}}</option>
                        </select>
                    </div>
                </div>

                <div class="grid min-h-[180px] grid-flow-col gap-6 grid-rows-[1fr_auto] items-end justify-items-center px-3">
                    <div>
                        <!-- aqui va la grafica 2
                         *abrimos el componente -->
                        <evndchart
                        :options="chart2.configuracion"
                        :series="chart2.series">
                        </evndchart>

                    </div>
                   
                </div>
            </div>

            <!--div grafica 3-->
            <div class="flex min-w-72 flex-1 flex-col gap-2 rounded-lg border border-[#e6e1db] p-6">
                <div class="flex items-start justify-between">
                   <div class="flex flex-col gap-2">
                        <p class="text-[#181511] text-base font-medium leading-normal">Analisis de Productos</p>
                        
                    </div>
                    <div class="flex items-left">
                            <p class="text-[#000000] text-base font-normal leading-normal">Filtros por</p>
                    </div>
                    <div class="flex items-center">
                        <select v-model="filtro_chart2" class="custom-select h-9 cursor-pointer rounded-md border border-[#e6e1db] bg-white px-3 py-1 text-xs font-semibold text-[#897961] focus:border-[#897961] focus:ring-0">
                            <option value=''>Todos</option>
                            <option value='Femenino'>Mujer</option>
                            <option value='Masculino'>Hombre</option>
                        </select>
                    </div>
                </div>

                <div>
                    <!-- aqui va la grafica 3
                        *abrimos el componente -->
                    <evndchart
                    :options="chart4.configuracion"
                    :series="chart4.series">
                    </evndchart>
                </div>
            </div>
            
        </div>


       <!-- aqui la 2 seccion analisis demografico-->
        <h2 class="text-[#181511] text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Indicadores Demograficos</h2>
        <p class="text-[#897961] px-4 text-sm font-normal leading-normal">Últimos 3 meses.</p>
        <div class="flex flex-wrap gap-4 px-4 py-6">
            <div class="flex min-w-72 flex-1 flex-col gap-2 rounded-lg border border-[#e6e1db] p-6">
                <div class="flex items-start justify-between"><!-- aqui empieza la grafica 1-->
                    <div class="flex flex-col gap-2">
                        <p class="text-[#181511] text-base font-medium leading-normal">Analisis de Genero</p>
                    </div>   
                </div>
                <div class="flex items-center">
                    <select v-model="filtro_chart4.idedad" class="custom-select h-9 cursor-pointer rounded-md border border-[#e6e1db] bg-white px-3 py-1 text-xs font-semibold text-[#897961] focus:border-[#897961] focus:ring-0">
                        <option value=0>Todas las edades</option>
                        <option v-for="edad in edades" :key="edad.id" :value="edad.id">@{{edad.nombre}}</option>
                    </select>
                    <select v-model="filtro_chart4.idocupacion" class="custom-select h-9 cursor-pointer rounded-md border border-[#e6e1db] bg-white px-3 py-1 text-xs font-semibold text-[#897961] focus:border-[#897961] focus:ring-0">
                        <option value=0>Todas las ocupaciones</option>
                        <option v-for="ocupacion in ocupaciones" :key="ocupacion.id" :value="ocupacion.id">@{{ocupacion.nombre}}</option>
                    </select>
                </div>
                <div><!-- aqui va la grafica-->
                    <evndchart
                    :options="chart3.configuracion"
                    :series="chart3.series"></evndchart>
                </div>
            </div>

            <!-- aqui va la grafica 2-->
            <div class="flex min-w-72 flex-1 flex-col gap-2 rounded-lg border border-[#e6e1db] p-6">
                <p class="text-[#181511] text-base font-medium leading-normal">Analisis de Edad</p>
                <div class="flex items-center">
                    <select v-model="filtro_chart5.genero" class="custom-select h-9 cursor-pointer rounded-md border border-[#e6e1db] bg-white px-3 py-1 text-xs font-semibold text-[#897961] focus:border-[#897961] focus:ring-0">
                        <option value=''>Todas los genero</option>
                        <option v-for="genero in generos" :key="genero" :value="genero">@{{genero}}</option>
                    </select>
                    <select v-model="filtro_chart5.idocupacion" class="custom-select h-9 cursor-pointer rounded-md border border-[#e6e1db] bg-white px-3 py-1 text-xs font-semibold text-[#897961] focus:border-[#897961] focus:ring-0">
                        <option value=0>Todas las ocupaciones</option>
                        <option v-for="ocupacion in ocupaciones" :key="ocupacion.id" :value="ocupacion.id">@{{ocupacion.nombre}}</option>
                    </select>
                </div>
                <div class="grid min-h-[180px] grid-flow-col gap-6 grid-rows-[1fr_auto] items-end justify-items-center px-3">
                    <evndchart 
                    :options="chart5.configuracion"
                    :series="chart5.series"></evndchart>
                </div>
            </div>
        </div>
       <!-- aqui va la  seccion vacia-->
        <div class="flex flex-wrap gap-4 px-4 py-6">
            <div class="flex min-w-72 flex-1 flex-col gap-2 rounded-lg border border-[#e6e1db] p-6 relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col gap-2">
                        <div class="h-5 w-48 animate-pulse rounded bg-[#e6e1db]"></div>
                        <div class="mt-2 h-10 w-32 animate-pulse rounded bg-[#e6e1db]"></div>
                    </div>
                    <div class="flex items-center">
                        <div class="h-9 w-24 animate-pulse rounded-md bg-[#e6e1db]"></div>
                    </div>
                </div>
                <div class="mt-1 flex gap-2">
                    <div class="h-4 w-20 animate-pulse rounded bg-[#e6e1db]"></div>
                    <div class="h-4 w-12 animate-pulse rounded bg-[#e6e1db]"></div>
                </div>
                <div class="flex min-h-[180px] flex-1 flex-col gap-8 py-4">
                    <div class="relative h-[148px] w-full">
                        <div class="flex h-full items-end justify-between gap-4 px-2">
                            <div class="h-[30%] w-full animate-pulse rounded-t bg-[#f4f3f0]"></div>
                            <div class="h-[60%] w-full animate-pulse rounded-t bg-[#f4f3f0]"></div>
                            <div class="h-[45%] w-full animate-pulse rounded-t bg-[#f4f3f0]"></div>
                            <div class="h-[80%] w-full animate-pulse rounded-t bg-[#f4f3f0]"></div>
                            <div class="h-[55%] w-full animate-pulse rounded-t bg-[#f4f3f0]"></div>
                            <div class="h-[70%] w-full animate-pulse rounded-t bg-[#f4f3f0]"></div>
                            <div class="h-[40%] w-full animate-pulse rounded-t bg-[#f4f3f0]"></div>
                        </div>
                    </div>
                    <div class="flex justify-around">
                        <div class="h-3 w-8 animate-pulse rounded bg-[#e6e1db]"></div>
                        <div class="h-3 w-8 animate-pulse rounded bg-[#e6e1db]"></div>
                        <div class="h-3 w-8 animate-pulse rounded bg-[#e6e1db]"></div>
                        <div class="h-3 w-8 animate-pulse rounded bg-[#e6e1db]"></div>
                        <div class="h-3 w-8 animate-pulse rounded bg-[#e6e1db]"></div>
                        <div class="h-3 w-8 animate-pulse rounded bg-[#e6e1db]"></div>
                        <div class="h-3 w-8 animate-pulse rounded bg-[#e6e1db]"></div>
                    </div>
                </div>
            </div>
            <div class="flex min-w-72 flex-1 flex-col gap-2 rounded-lg border border-[#e6e1db] p-6 relative bg-white/50">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col gap-2">
                        <p class="text-[#181511] text-base font-medium leading-normal">Customer Traffic Projection</p>
                        <div class="mt-2 h-10 w-24 animate-pulse rounded bg-[#e6e1db]"></div>
                    </div>
                    <div class="flex items-center">
                        <select class="custom-select h-9 cursor-not-allowed rounded-md border border-[#e6e1db] bg-white px-3 py-1 text-xs font-semibold text-[#897961]/50 focus:outline-none">
                            <option>Loading...</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-1">
                    <div class="h-4 w-28 animate-pulse rounded bg-[#e6e1db]"></div>
                </div>
                <div class="flex min-h-[180px] flex-1 items-center justify-center py-4">
                    <div class="flex h-[148px] w-full flex-col justify-center gap-4">
                        <div class="h-2 w-full animate-pulse rounded bg-[#f4f3f0]"></div>
                        <div class="h-2 w-3/4 animate-pulse rounded bg-[#f4f3f0]"></div>
                        <div class="h-2 w-5/6 animate-pulse rounded bg-[#f4f3f0]"></div>
                        <div class="h-2 w-1/2 animate-pulse rounded bg-[#f4f3f0]"></div>
                        <div class="h-2 w-2/3 animate-pulse rounded bg-[#f4f3f0]"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@section('script')
<script src="{{ asset('PlantillaColumn.js') }}"></script>
<script src="{{ asset('PlantillaPie.js') }}"></script>
<script>
    Vue.use(VueApexCharts);
    var app = new Vue({
        el: '#app',
        //estado inicial de los datos
        data: function() {

            return {
                //datos
                canales:<?php echo json_encode($canales);?>
                ,generos:<?php echo json_encode($generos);?>
                ,edades:<?php echo json_encode($edades);?>
                ,ocupaciones:<?php echo json_encode($ocupaciones);?>
                ,productos:<?php echo json_encode($productos);?>
                
                //filtros
                ,filtro_chart1: { idproducto:0, canal:''} //productos de grafi de ventas
                ,filtro_chart2:'' //productos * genero
                ,filtro_chart3:'' //categorias * genero
                ,filtro_chart4:{ idedad:0, idocupacion:0} //categorias * genero
                ,filtro_chart5:{ genero:'', idocupacion:0} //categorias * genero
                //totales
                ,total_ventas: 0
                //series paralas graficas
                ,valores1: [] //productos y canales de la grafi 
                ,valores2: [] //categorias de la grafi 
                ,valores3: [] //demos de la grafi genero
                ,valores4: [] //ventas * producto 
                ,valores5: [] //demos  * edad 
                

            }
        }
        ,methods: {

        }

        ,components: {
            evndchart: VueApexCharts,
        }
        ,watch: {

            filtro_chart1: {handler: function(newValue) {
                console.log('ya cambio el valor', newValue);
                var self = this; // Guardamos la referencia
                var tama = new XMLHttpRequest();
                tama.open('POST', '{{route("ventas") }}', true);
                tama.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        self.valores1.splice(0, self.valores1.length); 
                        
                        var info = JSON.parse(this.responseText);
                        self.total_ventas = info.total;
                        for (var j = 0; j < info.tendencias.length; j++) {
                            self.valores1.push(info.tendencias[j]);
                        }
                    }
                };
                tama.setRequestHeader("Content-Type", "application/json");
                tama.send(JSON.stringify({idproducto: newValue.idproducto,
                                            canal: newValue.canal,
                                            _token: '{{ csrf_token()}}'}));
                },
                deep: true
            }//fin de productos
                
            ,filtro_chart2:function(newValue){
                this.valores4.splice(0,this.valores4.length);
                console.log('ya cambio el genero', newValue);
                var self = this;
                var tama = new XMLHttpRequest();
                tama.open('POST', '{{route("ventasproductos") }}', true);
                tama.onreadystatechange = function() {
                    if (this.readyState == 4) {
                        if (this.status == 200) {
                            info = JSON.parse(this.responseText);
                            for ( var j = 0; j < info.productos.length; j++) {
                                self.valores4.push(
                                    {
                                        //datos que necesito<>nombre del arreglo que se mando
                                        name: info.productos[j].producto,
                                        data: [info.productos[j].total]
                                    }
                                );
                            }
                            console.log('ya calleron los datos', info);
                        }
                        
                    }
                };
                tama.setRequestHeader("Content-Type", "application/json");
                tama.send(JSON.stringify({genero:newValue,
                                          _token:'{{ csrf_token()}}'  
                                        }));
                //fin de productos
            }
            //grafica 2
            ,filtro_chart3:function(genero){
                this.valores2.splice(0,this.valores2.length);
                console.log('ya cambio el valor', genero);
                var self = this;
                var tama = new XMLHttpRequest();
                tama.open('POST', '{{route("categorias") }}', true);
                tama.onreadystatechange = function() {
                    if (this.readyState == 4) {
                        if (this.status == 200) {
                            info = JSON.parse(this.responseText);
                            for ( var j = 0; j < info.categorias.length; j++) {
                                self.valores2.push(
                                    {
                                        //datos que necesito<>nombre del arreglo que se mando
                                        name: info.categorias[j].categoria,
                                        data: [info.categorias[j].total]
                                    }
                                );
                            }
                            console.log('ya calleron los datos', info);
                        } else {
                            console.log("Error en la peticion");
                        }
                    }
                };
                tama.setRequestHeader("Content-Type", "application/json");
                tama.send(JSON.stringify({genero:genero,
                                          _token:'{{ csrf_token()}}'  
                                        }));
                //fin de productos
            }

            ,filtro_chart4:{
                handler:function(newValue){
                    var self = this;
                    var tama = new XMLHttpRequest();
                    tama.open('POST', '{{route("demografico.genero") }}', true);
                    tama.onreadystatechange = function() {
                        if (this.readyState == 4) {
                            if (this.status == 200) {
                                self.valores3.splice(0,self.valores3.length);
                                info = JSON.parse(this.responseText);
                                for (j = 0; j < info.length; j++) {
                                    self.valores3.push(info[j]);
                                }
                            }
                        }
                    };
                    tama.setRequestHeader("Content-Type", "application/json");
                    tama.send(JSON.stringify({idocupacion:newValue.idocupacion,
                                             idedad:newValue.idedad,
                                            _token:'{{ csrf_token()}}'  
                                            }));
                } 
                ,deep: true
            }
            
            ,filtro_chart5:{
                handler:function(newValue){
                    var self = this;
                    var tama = new XMLHttpRequest();
                    tama.open('POST', '{{route("demografico.edades") }}', true);
                    tama.onreadystatechange = function() {
                        if (this.readyState == 4) {
                            if (this.status == 200) {
                                self.valores5.splice(0,self.valores5.length);
                                info = JSON.parse(this.responseText);
                                for (j = 0; j < info.length; j++) {
                                    self.valores5.push(info[j]);
                                }
                            }
                        }
                    };
                    tama.setRequestHeader("Content-Type", "application/json");
                    tama.send(JSON.stringify({idocupacion:newValue.idocupacion,
                                             genero:newValue.genero,
                                            _token:'{{ csrf_token()}}'  
                                            }));
                } 
                ,deep: true
            }

        }
        ,computed: {
            chart1() {
                let plantilla=column();
                plantilla.xaxis.categories.push('Meses');
                let final = {
                    series: [],
                    configuracion: plantilla
                };
                for (let i = 0; i < this.valores1.length; i++) {
                    let item = this.valores1[i];

                    // Armamos el objeto tal cual lo quieres:
                    final.series.push({
                        name: item.mes, // El mes (ej: "December-2025")
                        data: [parseFloat(item.total)] // El total como número dentro de un array
                    });
                }
                return final;
            }
           //chart sin datos de las tablas
            ,chart2() {
               let plantilla=column();
               plantilla.xaxis.categories.push('Categorias');
               let final={
                 series: this.valores2 //series 2
                 ,configuracion: plantilla
               }
               return final;
            }

            ,chart3() {
               let plantilla=pie();
               let final={
                 series: []
                ,configuracion: plantilla
               }
               for (i = 0; i < this.valores3.length; i++) {
                   final.series.push(this.valores3[i].total);
                   final.configuracion.labels.push(this.valores3[i].genero);
               }
               return final;
            }

            ,chart4() {
               let plantilla=column();
               plantilla.xaxis.categories.push('Productos');
               let final={
                 series: this.valores4 
                 ,configuracion: plantilla
               }
               return final;
            }

            ,chart5() {
               let plantilla=pie();
               let final={
                 series: []
                ,configuracion: plantilla
               }
               for (i = 0; i < this.valores5.length; i++) {
                   final.series.push(this.valores5[i].total);
                   final.configuracion.labels.push(this.valores5[i].edad);
               }
               return final;
            }

            ,promedioDiario() {
                const fechaFin = new Date();
                const fechaInicio = new Date();
                
                // Restamos 3 meses a la fecha actual
                fechaInicio.setMonth(fechaFin.getMonth() - 3);

                // Calculamos la diferencia en días
                const diferenciaMs = fechaFin - fechaInicio;
                const diasNaturales = Math.floor(diferenciaMs / (1000 * 60 * 60 * 24));

                if (diasNaturales <= 0) return 0;

                // Retornamos el cálculo
                return (this.total_ventas / diasNaturales).toFixed(2);
            }
            
        }
        ,created() {
            //datos del chart1
            var self = this;
            var tama = new XMLHttpRequest();
            tama.open('GET', '{{route("ventas") }}', true);
            tama.onreadystatechange = function() {
                if (this.readyState == 4) {
                    if (this.status == 200) {
                        info = JSON.parse(this.responseText);
                        self.total_ventas= info.total;
                       for (let j = 0; j < info.tendencias.length; j++) {
                            self.valores1.push(info.tendencias[j]); 
                        }
                        console.log('Datos cargados:', self.valores1);
                    } else {
                        console.log("Error en la peticion");
                    }
                }
            };
            tama.send();
            //fin de ventas

            //datos del chart2
            var self = this;
            var ctg = new XMLHttpRequest();
            ctg.open('GET', '{{route("categorias") }}', true);
            ctg.onreadystatechange = function() {
                if (this.readyState == 4) {
                    if (this.status == 200) {
                        info = JSON.parse(this.responseText);
                        for (j = 0; j < info.categorias.length; j++) {
                            self.valores2.push(
                                {
                                    //datos que necesito<>nombre del arreglo que se mando
                                    name: info.categorias[j].categoria,
                                    data: [info.categorias[j].total]
                                }
                            );
                        }
                        console.log('ya calleron los datos', info);
                    } else {
                        console.log("Error en la peticion");
                    }
                }
            };
            ctg.send();

            //datos del chart3
            var self = this;
            var ctg = new XMLHttpRequest();
            ctg.open('GET', '{{route("demografico.genero") }}', true);
            ctg.onreadystatechange = function() {
                if (this.readyState == 4) {
                    if (this.status == 200) {
                        info = JSON.parse(this.responseText);
                        for (j = 0; j < info.length; j++) {
                            self.valores3.push(info[j]);
                        }
                        console.log('ya calleron los datos', info);
                    } 
                }
            };
            ctg.send(); //fin de demografico

            //datos del chart4
            var self = this;
            var ctg = new XMLHttpRequest();
            ctg.open('GET', '{{route("ventasproductos") }}', true);
            ctg.onreadystatechange = function() {
                if (this.readyState == 4) {
                    if (this.status == 200) {
                        info = JSON.parse(this.responseText);
                        for (j = 0; j < info.productos.length; j++) {
                            self.valores4.push(
                                {
                                    //datos que necesito<>nombre del arreglo que se mando
                                    name: info.productos[j].producto,
                                    data: [info.productos[j].total]
                                }
                            );
                        }
                        console.log('ya calleron los datos', info);
                    }
                }
            };
            ctg.send();

            //datos del chart5
            var self = this;
            var ctg = new XMLHttpRequest();
            ctg.open('GET', '{{route("demografico.edades") }}', true);
            ctg.onreadystatechange = function() {
                if (this.readyState == 4) {
                    if (this.status == 200) {
                        info = JSON.parse(this.responseText);
                        for (j = 0; j < info.length; j++) {
                            self.valores5.push(info[j]);
                        }
                        console.log('ya calleron los datos', info);
                    } 
                }
            };
            ctg.send(); //fin de demografico

        }

        
    });
</script>
@endsection
@endsection