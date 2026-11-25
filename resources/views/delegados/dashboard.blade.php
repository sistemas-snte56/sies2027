<!DOCTYPE html>
<html lang="es" class="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de Delegado · SNTE</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- SweetAlert2 para alertas -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Forzar modo claro antes de que Flux decida el tema -->
    <script>
        localStorage.setItem('flux.appearance', 'light');
    </script>    
    @fluxAppearance
</head>

<body class="bg-crema font-sans text-carbon antialiased min-h-screen">

    <!-- 1. Menú de Navegación Superior (Ancho Total) -->
    <header class="bg-white border-b border-carbon/10 sticky top-0 z-30 shadow-xs w-full">
        <div class="w-full px-6 lg:px-12 h-16 flex justify-between items-center">

            <div class="flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-xl bg-guinda-500 text-white flex items-center justify-center font-bold text-sm shadow-sm">
                    S27
                </div>
                <div>
                    <span class="font-bold text-carbon text-sm block leading-tight">Portal de Delegados</span>
                    <span class="text-xs text-carbon/60 block">Sección 00 · Región Centro</span>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <nav class="hidden md:flex items-center gap-1">
                    <a href="#"
                        class="px-3 py-2 rounded-lg text-sm font-semibold text-naranja-600 bg-naranja-500/10">Dashboard</a>
                    <a href="#"
                        class="px-3 py-2 rounded-lg text-sm font-medium text-carbon/70 hover:text-carbon hover:bg-crema transition">Agremiados</a>
                    <a href="#"
                        class="px-3 py-2 rounded-lg text-sm font-medium text-carbon/70 hover:text-carbon hover:bg-crema transition">Constancias</a>
                </nav>

                <div class="h-6 w-px bg-carbon/15 hidden md:block"></div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <span class="text-xs font-bold text-carbon block">Lic. Roberto Gómez</span>
                        <span class="text-[11px] text-carbon/60 block">Delegado Titular</span>
                    </div>
                    <button type="button" onclick="alertaCerrarSesion()"
                        class="p-2 text-carbon/70 hover:text-guinda-500 hover:bg-guinda-500/10 rounded-xl transition cursor-pointer"
                        title="Cerrar sesión">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="w-full px-6 lg:px-12 py-8 space-y-6">

        <!-- 2. Widgets de Estadísticas Superiores -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 w-full">

            <div class="bg-white p-5 rounded-2xl border border-carbon/10 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-carbon/60 uppercase tracking-wider">Total Agremiados</p>
                    <h3 class="text-2xl font-extrabold text-carbon mt-1">148</h3>
                    <span class="text-xs text-emerald-600 font-medium flex items-center gap-1 mt-1">↑ 12 nuevos este
                        mes</span>
                </div>
                <div
                    class="w-12 h-12 rounded-xl bg-naranja-500/10 text-naranja-500 flex items-center justify-center font-bold text-xl">
                    👥</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-carbon/10 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-carbon/60 uppercase tracking-wider">Validados</p>
                    <h3 class="text-2xl font-extrabold text-carbon mt-1">132</h3>
                    <span class="text-xs text-carbon/60 font-medium mt-1 block">89% del total</span>
                </div>
                <div
                    class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center font-bold text-xl">
                    ✅</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-carbon/10 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-carbon/60 uppercase tracking-wider">Pendientes</p>
                    <h3 class="text-2xl font-extrabold text-carbon mt-1">16</h3>
                    <span class="text-xs text-amber-600 font-medium mt-1 block">Requieren revisión</span>
                </div>
                <div
                    class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center font-bold text-xl">
                    ⏳</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-carbon/10 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-carbon/60 uppercase tracking-wider">Escuelas Asignadas</p>
                    <h3 class="text-2xl font-extrabold text-carbon mt-1">5</h3>
                    <span class="text-xs text-carbon/60 font-medium mt-1 block">Zona Escolar 04</span>
                </div>
                <div
                    class="w-12 h-12 rounded-xl bg-guinda-500/10 text-guinda-500 flex items-center justify-center font-bold text-xl">
                    🏫</div>
            </div>

        </div>

        <!-- Encabezado de Sección y Botón de Apertura del Modal -->
        <div
            class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-2xl border border-carbon/10 shadow-xs w-full">
            <div>
                <h1 class="text-2xl font-extrabold text-carbon">Padrón de Agremiados</h1>
                <p class="text-sm text-carbon/70 mt-0.5">Listado oficial de registros correspondientes a tu delegación.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <!-- Disparador oficial de Flux UI -->
                <flux:modal.trigger name="nuevo-agremiado">
                    <flux:button variant="primary" icon="plus"
                        class="bg-naranja-500 hover:bg-naranja-600 text-white font-semibold">
                        Nuevo Agremiado
                    </flux:button>
                </flux:modal.trigger>

                <button type="button" onclick="alertaExportar()"
                    class="px-4 py-2.5 bg-white hover:bg-crema text-carbon font-semibold rounded-xl text-sm transition border border-carbon/20 flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Exportar Reporte
                </button>
            </div>
        </div>

        <!-- 3. Tabla Estilizada -->
        <div class="bg-white p-6 rounded-2xl border border-carbon/10 shadow-xs space-y-4 w-full">

            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pb-4 border-b border-carbon/10">
                <div class="w-full sm:w-80">
                    <input type="text" placeholder="Buscar por nombre o CURP..."
                        class="w-full h-10 px-3 text-sm rounded-xl border border-carbon/20 focus:border-naranja-500 outline-none transition text-carbon bg-white" />
                </div>
                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    <select
                        class="h-10 px-3 text-sm rounded-xl border border-carbon/20 focus:border-naranja-500 bg-white outline-none transition text-carbon">
                        <option>Todos los estatus</option>
                        <option>Validados</option>
                        <option>Pendientes</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-carbon/10 text-xs uppercase tracking-wider text-carbon/60 bg-crema/40">
                            <th class="py-3 px-4 font-semibold">Nombre del Agremiado</th>
                            <th class="py-3 px-4 font-semibold">CURP</th>
                            <th class="py-3 px-4 font-semibold">Centro de Trabajo</th>
                            <th class="py-3 px-4 font-semibold">Estatus</th>
                            <th class="py-3 px-4 font-semibold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-carbon/5 text-sm">

                        <tr class="hover:bg-crema/40 transition">
                            <td class="py-3.5 px-4 font-medium text-carbon">Juan Pérez Gómez</td>
                            <td class="py-3.5 px-4 text-carbon/80 font-mono text-xs">PEGJ800101HDFRSR01</td>
                            <td class="py-3.5 px-4 text-carbon/80">Escuela Primaria Benito Juárez</td>
                            <td class="py-3.5 px-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                    Validado
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <button onclick="alertaEditar()"
                                    class="text-xs font-medium text-naranja-600 hover:text-naranja-500 underline mr-2 cursor-pointer">Editar</button>
                                <button onclick="alertaEliminar()"
                                    class="text-xs font-medium text-guinda-500 hover:text-guinda-700 underline cursor-pointer">Eliminar</button>
                            </td>
                        </tr>

                        <tr class="hover:bg-crema/40 transition">
                            <td class="py-3.5 px-4 font-medium text-carbon">María López Ruiz</td>
                            <td class="py-3.5 px-4 text-carbon/80 font-mono text-xs">LORM850202MDFRSR02</td>
                            <td class="py-3.5 px-4 text-carbon/80">Secundaria Técnica No. 12</td>
                            <td class="py-3.5 px-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                    Pendiente
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <button onclick="alertaEditar()"
                                    class="text-xs font-medium text-naranja-600 hover:text-naranja-500 underline mr-2 cursor-pointer">Editar</button>
                                <button onclick="alertaEliminar()"
                                    class="text-xs font-medium text-guinda-500 hover:text-guinda-700 underline cursor-pointer">Eliminar</button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <div class="flex justify-between items-center pt-3 text-xs text-carbon/60">
                <span>Mostrando 2 de 148 registros</span>
                <div class="flex gap-1">
                    <button
                        class="px-3 py-1.5 rounded-lg border border-carbon/20 hover:bg-crema transition font-medium text-carbon cursor-pointer">Anterior</button>
                    <button class="px-3 py-1.5 rounded-lg bg-naranja-500 text-white font-medium">1</button>
                    <button
                        class="px-3 py-1.5 rounded-lg border border-carbon/20 hover:bg-crema transition font-medium text-carbon cursor-pointer">2</button>
                    <button
                        class="px-3 py-1.5 rounded-lg border border-carbon/20 hover:bg-crema transition font-medium text-carbon cursor-pointer">Siguiente</button>
                </div>
            </div>

        </div>

    </main>

    <!-- ================================================= -->
    <!-- MODAL OFICIAL DE FLUX UI (Corregido y con Tema Claro) -->
    <!-- ================================================= -->
    <flux:modal name="nuevo-agremiado" class="md:w-[480px] space-y-6">
        <div>
            <flux:heading size="lg">Registrar Nuevo Agremiado</flux:heading>
            <flux:subheading>Ingresa la información oficial del agremiado para el congreso.</flux:subheading>
        </div>

        <form onsubmit="event.preventDefault(); guardarAgremiado();" class="space-y-4">

            <flux:input label="Nombre Completo" placeholder="Ej. Carlos Sánchez Morales" required />

            <flux:input label="CURP" placeholder="XXXX000000XXXXXX00" class="uppercase font-mono" required />

            <flux:input label="Escuela / Centro de Trabajo" placeholder="Nombre de la escuela" required />

            <div class="flex justify-end gap-3 pt-4">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>

                <flux:button type="submit" variant="primary"
                    class="bg-naranja-500 hover:bg-naranja-600 text-white font-medium">
                    Guardar Registro
                </flux:button>
            </div>
        </form>
    </flux:modal>






    <flux:modal.trigger name="edit-profile">
        <flux:button>Edit profile</flux:button>
    </flux:modal.trigger>

    <flux:modal name="edit-profile" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Update profile</flux:heading>
                <flux:text class="mt-2">Make changes to your personal details.</flux:text>
            </div>

            <flux:input label="Name" placeholder="Your name" />

            <flux:input label="Date of birth" type="date" />

            <div class="flex">
                <flux:spacer />

                <flux:button type="submit" variant="primary">Save changes</flux:button>
            </div>
        </div>
    </flux:modal>








    <!-- Scripts de Alertas (SweetAlert2) -->
    <script>
        function guardarAgremiado() {
            // Cierra el modal nativo de Flux mediante la API de UI
            window.ui?.modal('nuevo-agremiado')?.close();
            
            Swal.fire({
                title: '¡Registrado con éxito!',
                text: 'El agremiado ha sido agregado correctamente al padrón.',
                icon: 'success',
                confirmButtonColor: '#f5811e',
                confirmButtonText: 'Aceptar'
            });
        }

        function alertaEditar() {
            Swal.fire({
                title: 'Editar Registro',
                text: 'Aquí se abrirá el formulario de edición del agremiado.',
                icon: 'info',
                confirmButtonColor: '#f5811e',
                confirmButtonText: 'Entendido'
            });
        }

        function alertaExportar() {
            Swal.fire({
                title: '¿Exportar padrón?',
                text: 'Se generará un archivo Excel con todos los registros actuales.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#f5811e',
                cancelButtonColor: '#2b2523',
                confirmButtonText: 'Sí, exportar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('¡Exportado!', 'El reporte se ha descargado correctamente.', 'success');
                }
            });
        }

        function alertaEliminar() {
            Swal.fire({
                title: '¿Estás seguro?',
                text: 'Esta acción eliminará permanentemente al agremiado del sistema.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#9d2449',
                cancelButtonColor: '#2b2523',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('¡Eliminado!', 'El registro ha sido removido.', 'success');
                }
            });
        }

        function albertCerrarSesion() {} // placeholder

        function alertaCerrarSesion() {
            Swal.fire({
                title: '¿Cerrar sesión?',
                text: 'Tendrás que ingresar nuevamente tu Sección y PIN.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#9d2449',
                cancelButtonColor: '#2b2523',
                confirmButtonText: 'Cerrar sesión',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/';
                }
            });
        }
    </script>

    @fluxScripts
</body>

</html>