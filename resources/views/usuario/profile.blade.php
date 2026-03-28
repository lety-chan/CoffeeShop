@extends('app.master')

@section('contenido')
<div id="app" class="gap-1 px-6 flex flex-1 justify-center py-5">
    <!--@{{orden}}-->
    <!-- Contenedor categorias -->
    <div v-if="extras===false" class="layout-content-container flex flex-col max-w-[920px] flex-1">
        <div class="flex flex-wrap justify-between gap-3 p-4">
            <p class="text-[#181511] tracking-light text-[32px] font-bold leading-tight min-w-72">Nueva Orden</p>
        </div>
        <div class="pb-3">
            <!-- Tabs de categorías -->
            <div class="flex border-b border-[#e6e1db] px-4 gap-8">
                <a v-for="categorias in categorias"
                    @click="categoriaseleccionada=categorias.id"
                    :class="categoriaseleccionada===categorias.id ? 'border-b-4 border-[#ec9213] pb-3 pt-2 text-[#181511]' 
                        : 'pb-4 pt-2 text-gray-400 hover:border-b-4 hover:border-[#ec9213] hover:no-underline'"
                    class="flex font-bold flex-col items-center hover:no-underline justify-center text-[#181511] pb-[13px] pt-4 ">
                    <p class="text-[#181511] text-sm font-bold leading-normal tracking-[0.015em]">@{{ categorias.nombre }}</p>
                </a>
            </div>
        </div>
        <h3 class="text-[#181511] text-lg font-bold leading-tight tracking-[-0.015em] px-4 pb-2 pt-4">@{{ nomcategoria }}</h3>
        <!-- Contenedor productos -->
        <div v-for="producto in productos_seleccionados" class="p-4">
            <div class="flex items-stretch justify-between gap-4 rounded-lg">
                <div class="flex flex-[2_2_0px] flex-col gap-4">
                    <div class="flex flex-col gap-1">
                        <p class="text-[#897961] text-sm font-normal leading-normal">@{{ producto.categoria }}</p>
                        <p class="text-[#181511] text-base font-bold leading-tight">@{{ producto.nombre }} - $@{{ producto.precio }}</p>
                        <p class="text-[#897961] text-sm font-normal leading-normal">@{{ producto.descripcion }}</p>
                    </div>
                    <button
                        @click="agregar_orden(producto)"
                        class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-8 px-4 flex-row-reverse bg-[#f4f3f0] text-[#181511] text-sm font-medium leading-normal w-fit">
                        <span class="truncate">Agregar orden</span>
                    </button>
                </div>
                <div
                    class="w-24 h-24 bg-center bg-no-repeat bg-cover rounded-lg border border-gray-100 shadow-inner shrink-0"
                    v-if="producto.foto != ''"
                    :style="{ backgroundImage: `url(/storage/productos/${producto.foto})` }">
                </div>
            </div>
        </div>
        <!-- Contenedor productos -->

    </div>
    <!-- Contenedor extras -->
    <div v-if="extras===true">
        <div class="px-40 flex flex-1 justify-center py-5">
            <div class="layout-content-container flex flex-col w-[512px] max-w-[512px] py-5 max-w-[960px] flex-1">
                <div class="flex flex-wrap justify-between gap-3 p-4">
                    <!-- @{{productoseleccionado}}-->
                    <p class="text-[#181511] tracking-light text-[32px] font-bold leading-tight min-w-72">Personaliza tu pedido</p>
                </div>
                <!-- Contenedor extras -->
                <div v-for="cextra in categoriaextras" class="p-4">
                    <h3 class="text-[#181511] text-lg font-bold leading-tight tracking-[-0.015em] px-4 pb-2 pt-4">@{{ cextra.nombre }}</h3>
                    <div class="flex flex-wrap gap-3 p-4">
                        <label v-for="extra in dame_extras(cextra.id)"
                            @click.prevent="agregar_extra(extra)"
                            class="text-sm font-medium leading-normal flex items-center justify-center rounded-lg border border-[#e6e1db] px-4 h-11 text-[#181511] has-[:checked]:border-[3px] has-[:checked]:px-3.5 has-[:checked]:border-[#ec9213] relative cursor-pointer">
                            @{{ extra.nombre }} (+$@{{ extra.precio }})
                            <input type="radio" class="invisible absolute" name="44eb06a9-8655-41c3-b4b8-00ae39927731" />
                        </label>

                    </div>
                </div>
                <!-- Contenedor extras -->
                <p class="text-[#897961] text-sm font-normal leading-normal pb-3 pt-1 px-4">Total Customization Cost: $1.30</p>
                <div class="flex px-4 py-3 justify-end">
                    <button @click="cancelar_extra()"
                        class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-[#ec9213] text-[#181511] text-sm font-bold leading-normal tracking-[0.015em] mr-3">
                        <span class="truncate">Cancel</span>
                    </button>
                    <button
                        class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-[#ec9213] text-[#181511] text-sm font-bold leading-normal tracking-[0.015em]">
                        <span @click="extras=false" class="truncate">Confirm Customization</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenedor orden -->
    <div v-if="extras===false" class="layout-content-container flex flex-col w-[360px]">
        <h2 class="text-[#181511] text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Orden Actual</h2>
        <!-- Item de orden -->
        <div v-for="(item, index) in orden">
            <div class="flex items-center gap-4 bg-white px-4 min-h-[72px] py-2 justify-between">
                <div class="flex flex-col justify-start">
                    <p class="text-[#181511] text-base font-medium leading-normal line-clamp-1">@{{item.nombre}}</p>
                    <p class="text-[#897961] text-sm font-normal leading-normal line-clamp-2">@{{item.descripcion}}</p>
                </div>
                <div class="shrink-0">
                    <p class="text-[#181511] text-base font-normal leading-normal">$@{{item.precio}}</p>
                </div>
            </div>
            <!-- fin del item -->
            <div class="@container">
                <div class="px-4">
                    <!-- Línea única: tamaño | (espacio) | acciones -->
                    <div class="flex items-center justify-between gap-3">
                        <!-- Left: etiqueta + select -->
                        <div class="flex flex-col  items-start gap-2">
                            <p class="text-sm text-[#897961] min-w-[72px]">Tamaño</p>
                            <select v-model="item.tamano" name="size_item_1" class="form-select h-9 rounded-md border border-[#e6e1db] bg-white text-sm text-[#181511] px-3 pr-10 min-w-[180px]">
                                <option v-for="tamano in tamanos" :value="tamano.id">@{{tamano.nombre}}</option>
                            </select>
                        </div>

                        <!-- Right: botones eliminar y configurar (misma línea) -->
                        <div class="flex items-center gap-3">
                            <button @click="eliminar_orden(index)" class="flex items-center justify-center w-9 h-9 rounded-md bg-white border border-[#e6e1db] hover:bg-[#fff7f0]" aria-label="Eliminar item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 256 256">
                                    <path d="M216,48H176V40a24,24,0,0,0-24-24H104A24,24,0,0,0,80,40v8H40a8,8,0,0,0,0,16h8V208a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16V64h8a8,8,0,0,0,0-16ZM96,40a8,8,0,0,1,8-8h48a8,8,0,0,1,8,8v8H96Zm96,168H64V64H192ZM112,104v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Zm48,0v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Z"></path>
                                </svg>
                            </button>

                            <button
                                @click="activar_extra(index)"
                                class="flex items-center gap-2 px-3 h-9 rounded-md bg-[#f4f3f0] hover:bg-[#e6e1db]" aria-label="Configurar adicionales">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 -960 960 960" fill="#5f6368">
                                    <path d="M427-120v-225h60v83h353v60H487v82h-60Zm-307-82v-60h247v60H120Zm187-166v-82H120v-60h187v-84h60v226h-60Zm120-82v-60h413v60H427Zm166-165v-225h60v82h187v60H653v83h-60Zm-473-83v-60h413v60H120Z"></path>
                                </svg>

                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="px-4">
            <hr class="border-t border-[#e6e1db] my-2" />
        </div>
        <h2 class="text-[#181511] text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Loyalty Program</h2>
        <div class="flex max-w-[480px] flex-wrap items-end gap-4 px-4 py-3">
            <label class="flex flex-col min-w-40 flex-1">
                <input
                    placeholder="Search Customer"
                    class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#181511] focus:outline-0 focus:ring-0 border border-[#e6e1db] bg-white focus:border-[#e6e1db] h-14 placeholder:text-[#897961] p-[15px] text-base font-normal leading-normal"
                    value="" />
            </label>
        </div>
        <div class="flex px-4 py-3">
            <button
                class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 flex-1 bg-[#f4f3f0] text-[#181511] text-sm font-bold leading-normal tracking-[0.015em] gap-2">
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" height="48px" viewBox="0 -960 960 960" width="48px" fill="#5f6368">
                    <path d="m523.5-263 139.54-140Q674-414 679-427.4q5-13.41 5-28.6 0-31.93-22.54-54.46Q638.93-533 607-533q-20.36 0-40.18 13T523-478q-24-29-43.29-42T440-533q-31.93 0-54.46 22.54Q363-487.93 363-456q0 15.19 5 28.6 5 13.4 15.96 24.4L523.5-263ZM863-404 557-97q-9 8.5-20.25 12.75T514.25-80Q503-80 492-84.5T472-97L98-472q-8-8-13-18.96-5-10.95-5-23.04v-306q0-24.75 17.63-42.38Q115.25-880 140-880h307q12.07 0 23.39 4.87Q481.7-870.25 490-862l373 373q9.39 9 13.7 20.25 4.3 11.25 4.3 22.5t-4.5 22.75Q872-412 863-404ZM516-138l306-307-375-375H140v304l376 378ZM245-664q21 0 36.5-15.5T297-716q0-21-15.5-36.5T245-768q-21 0-36.5 15.5T193-716q0 21 15.5 36.5T245-664Zm236 185Z" />
                </svg>
                <span class="truncate">Apply Loyalty Points</span>
            </button>
        </div>
        <div class="flex px-4 py-3">
            <button
                class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 flex-1 bg-[#f4f3f0] text-[#181511] text-sm font-bold leading-normal tracking-[0.015em]">
                <span class="truncate">Enroll New Customer</span>
            </button>
        </div>
        <h2 class="text-[#181511] text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Total</h2>
        <div class="flex items-center gap-4 bg-white px-4 min-h-14 justify-between">
            <p class="text-[#181511] text-base font-normal leading-normal flex-1 truncate">Subtotal</p>
            <div class="shrink-0">
                <p class="text-[#181511] text-base font-normal leading-normal">$@{{order_summary.subtotal}}</p>
            </div>
        </div>
        <div class="flex items-center gap-4 bg-white px-4 min-h-14 justify-between">
            <p class="text-[#181511] text-base font-normal leading-normal flex-1 truncate">Impuesto (@{{impuesto*100}}%)</p>
            <div class="shrink-0">
                <p class="text-[#181511] text-base font-normal leading-normal">$@{{order_summary.impuesto}}</p>
            </div>
        </div>
        <div class="flex items-center gap-4 bg-white px-4 min-h-14 justify-between">
            <p class="text-[#181511] text-base font-normal leading-normal flex-1 truncate">Total</p>
            <div class="shrink-0">
                <p class="text-[#181511] text-base font-normal leading-normal">$@{{order_summary.total}}</p>
            </div>
        </div>
        <h2 class="text-[#181511] text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5"> Metodo de pago</h2>
        <div class="flex flex-wrap gap-3 p-4">
            <label
                class="text-sm font-medium leading-normal flex items-center justify-center rounded-lg border border-[#e6e1db] px-4 h-11 text-[#181511] has-[:checked]:border-[3px] has-[:checked]:px-3.5 has-[:checked]:border-[#ec9213] relative cursor-pointer">
                Cash
                <input type="radio" class="invisible absolute" name="2c3d8e51-4e73-4539-bd2d-1d3678c37bc8" />
            </label>
            <label
                class="text-sm font-medium leading-normal flex items-center justify-center rounded-lg border border-[#e6e1db] px-4 h-11 text-[#181511] has-[:checked]:border-[3px] has-[:checked]:px-3.5 has-[:checked]:border-[#ec9213] relative cursor-pointer">
                Card
                <input type="radio" class="invisible absolute" name="2c3d8e51-4e73-4539-bd2d-1d3678c37bc8" />
            </label>
            <label
                class="text-sm font-medium leading-normal flex items-center justify-center rounded-lg border border-[#e6e1db] px-4 h-11 text-[#181511] has-[:checked]:border-[3px] has-[:checked]:px-3.5 has-[:checked]:border-[#ec9213] relative cursor-pointer">
                Mobile Pay
                <input type="radio" class="invisible absolute" name="2c3d8e51-4e73-4539-bd2d-1d3678c37bc8" />
            </label>
        </div>
        <div class="flex px-4 py-3">
            <!-- Botón completar orden -->
            <button
                @click="ordendelete()"
                class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 flex-1 bg-[#ec9213] text-[#181511] text-sm font-bold leading-normal tracking-[0.015em]">
                <span class="truncate">Cancelar Order</span>
            </button>
        </div>
        <div class="flex px-4 py-3">
            <!-- Botón completar orden -->
            <button
                :disabled="procesando_orden"
                @click="ordensave()"
                class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 flex-1 bg-[#ec9213] text-[#181511] text-sm font-bold leading-normal tracking-[0.015em]">
                <svg v-if="procesando_orden" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" width="80" height="80" fill="#ffffff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="4" cy="12" r="3" opacity="1">
                        <animate id="spinner_qYjJ" begin="0;spinner_t4KZ.end-0.25s" attributeName="opacity" dur="0.75s" values="1;.2" fill="freeze" />
                    </circle>
                    <circle cx="12" cy="12" r="3" opacity=".4">
                        <animate begin="spinner_qYjJ.begin+0.15s" attributeName="opacity" dur="0.75s" values="1;.2" fill="freeze" />
                    </circle>
                    <circle cx="20" cy="12" r="3" opacity=".3">
                        <animate id="spinner_t4KZ" begin="spinner_qYjJ.begin+0.3s" attributeName="opacity" dur="0.75s" values="1;.2" fill="freeze" />
                    </circle>
                </svg>
                <span v-else class="truncate">Complete Order</span>
            </button>
        </div>
    </div>
</div>
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg text-center" style="border-radius: 20px;">
            <div class="modal-body p-4">
                <div class="mb-3">
                    <div class="d-flex justify-content-center">
                        <span class="h1 text-success mb-0">✅</span>
                    </div>
                </div>
                <h5 class="fw-bold">¡Orden Guardada!</h5>
                <p class="text-muted small">Estamos preparando tus productos en <strong>Coffeelias</strong>.</p>

                <button type="button" class="btn btn-dark w-100 rounded-pill mt-2" data-bs-dismiss="modal">
                    Cerrar
                </button>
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
                    orden: [],
                    productos: [],
                    categorias: <?php echo json_encode($categoria); ?>,
                    categoriaextras: <?php echo json_encode($categoriaextra); ?>,
                    Extras: <?php echo json_encode($extras); ?>,
                    complementos: [],
                    metodo_pago: [],
                    tamanos: [],
                    categoriaseleccionada: 1,
                    productoseleccionado: -1,
                    impuesto: 0.16,
                    extras: false,
                    procesando_orden: false
                }
            }

            ,
        computed: {
            order_summary: function() {
                let sm = {
                    sumextras: 0,
                    subtotal: 0,
                    impuesto: 0,
                    total: 0
                };
                sm.subtotal = this.orden.reduce(function(st, item) {

                    st = st + parseFloat(item.precio);
                    return st;
                }, 0);
                sm.impuesto = sm.subtotal * parseFloat(this.impuesto);
                sm.total = sm.subtotal + sm.impuesto;
                return sm;
            },
            productos_seleccionados: function() {
                var self = this;
                return this.productos.filter(function(item) {
                    // 1. Asegúrate de usar el nombre exacto que viste en la consola (ej. item.id_categoria)
                    // 2. Usamos Number() para que la comparación sea exacta
                    return Number(item.categoria_id) == Number(self.categoriaseleccionada);
                });
            },
            nomcategoria: function() {
                let sgt = '';
                var sdt = this;
                let dx = this.categorias.findIndex(function(item) {
                    return item.id == sdt.categoriaseleccionada;
                });
                if (dx == -1)
                    return 'sin categoria';
                else
                    return this.categorias[dx].nombre;
            }

        }

        ,
        methods: {
            agregar_orden: function(item) {
                //this.orden.push(item);
                this.orden.push({
                    /*id: item.id,
                    nombre: item.nombre,
                    descripcion: item.descripcion,
                    precio: item.precio,*/
                    ...item,
                    tamano: 1,
                    extras: []
                });
            },
            eliminar_orden: function(index) {
                this.orden.splice(index, 1);
            },
            ordendelete: function(index) {
                this.orden.splice(index);
            },
            limpiar_orden: function() {
                this.orden.splice(0, this.orden.length);
            },
            ordensave: function() {
                console.log('ha guardar la orden');
                this.procesando_orden = true;
                var self = this;
                var myModal = new bootstrap.Modal(document.getElementById('successModal'));
                var token = document.querySelector('meta[name="csrf-token"]');
                //cargar los datos iniciales
                var save = new XMLHttpRequest();

                //se abre la conexion, se indica a que ruta se va a conectar
                save.open('POST', '{{ route ("ordensave") }}', true);
                save.onreadystatechange = function() {
                    if (this.readyState == 4) {
                        self.procesando_orden = false;
                        if (this.status == 200) {
                            self.procesando_orden=false;
                            myModal.show();
                        } else {
                            alert("Error");
                        }
                    }
                    self.limpiar_orden();
                }
                //se envia la peticion
                save.setRequestHeader("Content-Type", "application/json;charset=UTF-8");
                save.setRequestHeader("Content-Type", "application/json");
                save.setRequestHeader("X-CSRF-TOKEN", token.getAttribute('content'));
                save.send(JSON.stringify(this.orden));
                //fin de saveorden
            },
            dame_extras: function(idcategoria) {

                return this.Extras.filter(function(item) {
                    // 1. Asegúrate de usar el nombre exacto que viste en la consola (ej. item.id_categoria)
                    // 2. Usamos Number() para que la comparación sea exacta
                    return Number(item.idcategoria) == Number(idcategoria);
                });
            },
            activar_extra: function(index) {
                this.extras = true;
                this.productoseleccionado = index;
            },
            agregar_extra: function(extra) {
                this.orden[this.productoseleccionado].extras.push(extra);
            },
            cancelar_extra: function(extra) {
                this.extras = false;
                this.orden[this.productoseleccionado].extras.splice(extra);
            }

        }

        ,
        created() {
            var self = this;
            //cargar los datos iniciales
            var producs = new XMLHttpRequest();
            //se abre la conexion, se indica a que ruta se va a conectar
            producs.open('GET', '{{ route("productos") }}', true);
            //se envia la peticion
            //cuando cambia el estado de la peticion
            producs.onreadystatechange = function() {
                //preguntar si la peticion se a terminado
                if (this.readyState == 4) {
                    //preguntar si la respuesta es correcta  
                    if (this.status == 200) {
                        //contenido de la ruta  
                        info = JSON.parse(this.responseText);
                        //asignar a la variable productos el resultado de la peticion
                        for (j = 0; j < info.length; j++) {
                            self.productos.push(info[j]);
                        }
                    } else {
                        console.log("Error en la peticion");
                    }
                }
            };

            producs.send();
            //fin de productos

            var self = this;
            //cargar los datos iniciales
            var tama = new XMLHttpRequest();
            //se abre la conexion, se indica a que ruta se va a conectar
            tama.open('GET', '{{route("tamanos") }}', true);
            //se envia la peticion
            //cuando cambia el estado de la peticion
            tama.onreadystatechange = function() {
                //preguntar si la peticion se a terminado
                if (this.readyState == 4) {
                    //preguntar si la respuesta es correcta  
                    if (this.status == 200) {
                        //contenido de la ruta  
                        info = JSON.parse(this.responseText);
                        //asignar a la variable productos el resultado de la peticion
                        for (j = 0; j < info.length; j++) {
                            self.tamanos.push(info[j]);
                        }
                    } else {
                        console.log("Error en la peticion");
                    }
                }
            };
            tama.send();
            //fin de Tamaños


        }
    });
</script>
@endsection
@endsection