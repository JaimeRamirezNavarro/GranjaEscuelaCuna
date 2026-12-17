<?php


$padre = parent_current();
$PAGE_TITLE = 'Campamento de Easter | Granja Escuela Cuna';
$ACTIVE = 'easter';
$USE_AOS = true;
$BODY_BG = '#fbfcfa';
$TEMA = 'easter';
$BODY_XDATA = "mobileMenu: false, isSubmitting: false, modalOpen: false, modalMessage: '', errorAlert: '', showCookies: !localStorage.getItem('cookies_accepted')";
require __DIR__ . '/../layouts/head.php';
?>

    <?php require __DIR__ . '/../layouts/nav.php'; ?>

    <!-- ================= HERO ================= -->
    <header class="relative min-h-[52svh] flex items-end overflow-hidden">
        <div class="absolute inset-0">
            <img src="img/galeria-6.jpg" alt="Campamento de Easter en Granja Escuela Cuna" class="hero-photo w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/45"></div>
        </div>
        <div class="hero-in relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pb-10 pt-28 text-white">
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold">Campamento<br>de Easter</h1>
            <p class="mt-4 text-xl max-w-xl text-white">Primavera <?php echo cuna_anio_campana('Easter'); ?>: celebra la Pascua interactuando con animales y divirtiéndote al aire libre.</p>
            <div class="campo-facts campo-facts--inverse mt-8">
                <div class="campo-fact"><strong>3 días</strong><span>Lunes a miércoles Santo</span></div>
                <div class="campo-fact"><strong>9:00–14:00</strong><span>Horario base</span></div>
                <div class="campo-fact"><strong>3–12 años</strong><span>Por grupos de edad</span></div>
                <div class="campo-fact"><strong>48 €</strong><span>Los tres días</span></div>
            </div>
        </div>
    </header>

    <!-- Contenedor Principal -->
    <div class="reveal-scope max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 relative z-10">
        
        <div class="mb-16">
            
            <!-- Introducción -->
            <div class="max-w-3xl bg-primary-50/50 p-6 sm:p-8 mb-12">
                <h2 class="text-xl font-extrabold text-primary-900 mb-2">Actividades de Pascua</h2>
                <p class="text-base text-gray-700 leading-relaxed">
                    Nuestros pequeños exploradores se divertirán buscando huevos de Pascua por toda la granja, plantando semillas de primavera en el huerto, interactuando con los animales recién nacidos y participando en manualidades creativas.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3 mb-12">
                <img src="img/naturaleza-3.jpg" alt="Huerto de la granja" class="w-full aspect-[4/3] object-cover" loading="lazy">
                <img src="img/naturaleza-2.jpg" alt="Animales de la granja" class="w-full aspect-[4/3] object-cover" loading="lazy">
                <img src="img/galeria-4.jpg" alt="Taller de cocina" class="w-full aspect-[4/3] object-cover" loading="lazy">
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mt-6">
                
                <!-- Columna Izquierda -->
                <div class="lg:col-span-6 space-y-10">
                    <div>
                        <h3 class="text-2xl font-bold text-primary-800 mb-6 flex items-center gap-2">
                            <i class="bi bi-calendar2-heart text-amber-500"></i> Programación de Primavera
                        </h3>
                        
                        <div class="space-y-4" x-data="{ active: 1 }">
                            <div class="bg-gray-50/60">
                                <button class="flex justify-between items-center w-full p-4 text-left font-bold text-gray-700 hover:text-primary-800 transition"
                                        @click="active = active === 1 ? null : 1">
                                    <span class="text-sm sm:text-base">Búsqueda de huevos de Pascua (Egg Hunt)</span>
                                    <i class="bi text-primary-800 transition-transform" :class="active === 1 ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                                </button>
                                <div class="px-4 py-4 bg-white text-gray-700 text-base leading-relaxed" x-show="active === 1" x-collapse>
                                    La clásica y divertida búsqueda de huevos por los jardines y rincones secretos de nuestra granja escuela con pistas divertidas.
                                </div>
                            </div>

                            <div class="bg-gray-50/60">
                                <button class="flex justify-between items-center w-full p-4 text-left font-bold text-gray-700 hover:text-primary-800 transition"
                                        @click="active = active === 2 ? null : 2">
                                    <span class="text-sm sm:text-base">Huerto y nacimiento de flores</span>
                                    <i class="bi text-primary-800 transition-transform" :class="active === 2 ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                                </button>
                                <div class="px-4 py-4 bg-white text-gray-700 text-base leading-relaxed" x-show="active === 2" x-collapse>
                                    Aprenderán sobre botánica sembrando brotes, regando plantas y conociendo el ciclo de polinización de las abejas de forma segura.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Precios -->
                    <div>
                        <h3 class="text-2xl font-bold text-primary-800 mb-6 flex items-center gap-2">
                            <i class="bi bi-clock-history text-amber-500"></i> Precios y Opciones
                        </h3>
                        <div class="bg-gray-50 p-6">
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-3">
                                    <span class="font-bold text-gray-700 text-sm sm:text-base">Tres Días (9:00 a 14:00)</span>
                                    <span class="font-extrabold text-primary-600 text-sm sm:text-base">48€</span>
                                </div>
                                <div class="flex justify-between items-center py-3">
                                    <span class="font-bold text-gray-700 text-sm sm:text-base">Tres Días con Comedor (9:00 a 16:00)</span>
                                    <span class="font-extrabold text-primary-600 text-sm sm:text-base">69€</span>
                                </div>
                                <div class="flex justify-between items-center py-3">
                                    <span class="text-gray-600 text-sm sm:text-sm">Día Suelto sin comedor</span>
                                    <span class="font-bold text-amber-800 text-sm sm:text-sm">22€</span>
                                </div>
                                <div class="flex justify-between items-center py-3">
                                    <span class="text-gray-600 text-sm sm:text-sm">Aula Matinal (los 3 días)</span>
                                    <span class="font-bold text-amber-800 text-sm sm:text-sm">+10€</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Columna Derecha -->
                <div class="lg:col-span-6 pt-8 lg:pt-0 lg:ps-8">
                    <h3 class="text-2xl font-bold text-primary-800 mb-2 flex items-center gap-2">
                        <i class="bi bi-pencil-square text-amber-500"></i> Inscripción Easter Camp
                    </h3>
                    <p class="text-gray-600 text-sm mb-8">Rellena los datos para solicitar la reserva. Las plazas para primavera son limitadas.</p>

                    <?php require __DIR__ . '/../layouts/registration-gate.php'; ?>

                    <form id="easterForm" class="space-y-6" data-registration
                          data-week-selector='input[type="checkbox"][name^="eDia"], input[type="checkbox"][name="eMes"]'
                          data-min-weeks="1"
                          data-error-weeks="Por favor, selecciona al menos un día o la opción completa."
                          data-error-server="Ocurrió un error en el servidor.">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="campamento" value="Easter">
                        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                        <div x-show="errorAlert" x-transition class="p-4 bg-red-50 border-l-4 border-red-500 rounded-2xl text-red-700 text-sm font-bold flex items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill"></i> <span x-text="errorAlert"></span>
                        </div>

                        <!-- Bloque 1: Tutor -->
                        <div>
                            <span class="block text-sm font-bold text-primary-800 mb-3">Datos del Tutor/a</span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Nombre</label>
                                    <input type="text" name="tutorNombre" required value="<?php echo htmlspecialchars($padre['nombre'] ?? ''); ?>" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Apellidos</label>
                                    <input type="text" name="tutorApellidos" required value="<?php echo htmlspecialchars($padre['apellidos'] ?? ''); ?>" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">DNI / NIE</label>
                                    <input type="text" name="tutorDNI" title="Ejemplo: 12345678A o X1234567L" maxlength="9" required pattern="([0-9]{8}[A-Za-z]|[A-Za-z][0-9]{7}[A-Za-z0-9])" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Teléfono</label>
                                    <input type="tel" name="tutorTelefono" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Correo Electrónico</label>
                                    <input type="email" name="tutorEmail" required value="<?php echo htmlspecialchars($padre['email'] ?? ''); ?>" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                                </div>
                            </div>
                        </div>

                        <!-- Bloque 2: Participante -->
                        <div>
                            <span class="block text-sm font-bold text-primary-800 mb-3">Datos del Participante</span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Nombre</label>
                                    <input type="text" name="ninoNombre" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Apellidos</label>
                                    <input type="text" name="ninoApellidos" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Fecha de Nacimiento</label>
                                    <input type="date" name="ninoNacimiento" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Alergias u Observaciones</label>
                                    <textarea name="alergias" rows="2" placeholder="Escribe 'Ninguna' si no tiene" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Bloque 3: Opciones de días -->
                        <div>
                            <span class="block text-sm font-bold text-primary-800 mb-3">Días de Asistencia</span>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <input type="checkbox" name="eDia1" id="eDia1" value="Lunes Santo" class="peer hidden">
                                    <label for="eDia1" class="flex flex-col items-center justify-center p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-egg-fill text-lg text-amber-400"></i>
                                        <span class="font-bold text-sm text-gray-700 mt-1">Lunes Santo</span>
                                    </label>
                                </div>
                                <div>
                                    <input type="checkbox" name="eDia2" id="eDia2" value="Martes Santo" class="peer hidden">
                                    <label for="eDia2" class="flex flex-col items-center justify-center p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-egg-fill text-lg text-sky-400"></i>
                                        <span class="font-bold text-sm text-gray-700 mt-1">Martes Santo</span>
                                    </label>
                                </div>
                                <div>
                                    <input type="checkbox" name="eDia3" id="eDia3" value="Miércoles Santo" class="peer hidden">
                                    <label for="eDia3" class="flex flex-col items-center justify-center p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-egg-fill text-lg text-pink-400"></i>
                                        <span class="font-bold text-sm text-gray-700 mt-1">Miércoles Santo</span>
                                    </label>
                                </div>
                                <div class="sm:col-span-3">
                                    <input type="checkbox" name="eMes" id="eMes" value="Tres Días Completos" class="peer hidden">
                                    <label for="eMes" class="flex items-center justify-center gap-3 p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-basket2-fill text-lg text-primary-800"></i>
                                        <span class="font-bold text-sm text-gray-700">Inscribirse a los Tres Días</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Bloque 4: Servicios -->
                        <div>
                            <span class="block text-sm font-bold text-primary-800 mb-3">Servicios Adicionales</span>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <input type="checkbox" name="matinal" id="matinal" value="Si" class="peer hidden">
                                    <label for="matinal" class="flex flex-col items-center justify-center p-4 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-brightness-alt-high-fill text-xl text-amber-500"></i>
                                        <span class="font-bold text-sm text-gray-700 mt-1">Aula Matinal</span>
                                    </label>
                                </div>
                                <div>
                                    <input type="checkbox" name="comedor" id="comedor" value="Si" class="peer hidden">
                                    <label for="comedor" class="flex flex-col items-center justify-center p-4 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-cup-hot-fill text-xl text-red-500"></i>
                                        <span class="font-bold text-sm text-gray-700 mt-1">Comedor</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Autorizaciones -->
                        <div class="space-y-2 text-start bg-gray-50 p-4">
                            <div class="flex items-start gap-2.5">
                                <input type="checkbox" id="autorizaImagen" name="autorizaImagen" class="mt-1 h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <label for="autorizaImagen" class="text-sm text-gray-600 leading-normal">
                                    Autorizo el uso de fotografías de mi hijo/a para las redes sociales del campamento.
                                </label>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <input type="checkbox" id="aceptaCondiciones" name="aceptaCondiciones" required class="mt-1 h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <label for="aceptaCondiciones" class="text-sm text-gray-600 leading-normal">
                                    He leído y acepto los términos y condiciones de inscripción.
                                </label>
                            </div>
                        </div>

                        <!-- Botón de Envío -->
                        <div>
                            <?php if ($padre): ?>
                            <button type="submit" :disabled="isSubmitting" class="flex items-center justify-center gap-2 w-full py-4 rounded-full bg-secondary text-white font-extrabold text-base shadow-lg shadow-secondary-500/25 hover:bg-secondary-600 hover:scale-[1.01] active:scale-95 disabled:opacity-50 transition duration-200">
                                <span x-show="!isSubmitting">Enviar Inscripción <i class="bi bi-send-fill ms-1"></i></span>
                                <span x-show="isSubmitting"><i class="bi bi-arrow-clockwise animate-spin text-lg"></i> Guardando datos...</span>
                            </button>
                            <?php else: ?>
                            <a href="cuenta.php?redirect=<?php echo urlencode(basename($_SERVER['PHP_SELF'])); ?>" class="flex items-center justify-center gap-2 w-full py-4 rounded-full bg-secondary text-white font-extrabold text-base shadow-lg shadow-secondary-500/25 hover:bg-secondary-600 transition">
                                <i class="bi bi-lock-fill"></i> Inicia sesión para inscribirte
                            </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Éxito -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55" x-show="modalOpen" x-transition>
        <div class="bg-white p-8 max-w-md w-full text-center" @click.away="modalOpen = false">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary-100 text-primary-800 text-3xl mb-4 shadow-inner">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <h4 class="font-fredoka text-2xl text-primary-600 font-bold mb-3">¡Solicitud enviada!</h4>
            <p class="text-gray-600 text-sm leading-relaxed mb-6" x-text="modalMessage"></p>
            <button type="button" @click="modalOpen = false" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary-500 text-white font-bold hover:bg-primary-600 transition">
                ¡Entendido!
            </button>
        </div>
    </div>

    <?php require __DIR__ . '/../layouts/footer.php'; ?>
