<?php


$padre = parent_current();
$PAGE_TITLE = 'Campamento de Verano | Granja Escuela Cuna';
$ACTIVE = 'verano';
$USE_AOS = true;
$BODY_BG = '#fbfdfc';
$TEMA = 'neutral';
$BODY_XDATA = "mobileMenu: false, isSubmitting: false, modalOpen: false, modalMessage: '', errorAlert: '', showCookies: !localStorage.getItem('cookies_accepted')";
require __DIR__ . '/../layouts/head.php';
?>

    <?php require __DIR__ . '/../layouts/nav.php'; ?>

    <!-- ================= HERO ================= -->
    <header class="relative min-h-[52svh] flex items-end overflow-hidden">
        <div class="absolute inset-0">
            <img src="img/galeria-1.jpg" alt="Campamento de verano en Granja Escuela Cuna" class="hero-photo w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/45"></div>
        </div>
        <div class="hero-in relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pb-10 pt-28 text-white">
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold">Campamento<br>de Verano</h1>
            <p class="mt-4 text-xl max-w-xl text-white">Verano <?php echo cuna_anio_campana('Verano'); ?>: un campamento inolvidable rodeado de naturaleza, animales y nuevas amistades.</p>
            <div class="campo-facts campo-facts--inverse mt-8">
                <div class="campo-fact"><strong>8 semanas</strong><span>Junio–agosto</span></div>
                <div class="campo-fact"><strong>9:00–14:00</strong><span>Horario base</span></div>
                <div class="campo-fact"><strong>3–12 años</strong><span>Por grupos de edad</span></div>
                <div class="campo-fact"><strong>80 €</strong><span>Por semana</span></div>
            </div>
        </div>
    </header>

    <!-- Contenedor Principal -->
    <div class="reveal-scope max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 relative z-10">
        
        <div class="mb-16">
            
            <!-- Introducción -->
            <div class="max-w-3xl bg-primary-50/50 p-6 sm:p-8 mb-12">
                <h2 class="text-xl font-extrabold text-primary-900 mb-2">Actividades destacadas</h2>
                <p class="text-base text-gray-700 leading-relaxed">
                    Combina el cuidado diario de los animales, el cultivo de hortalizas en el huerto, divertidos talleres de cocina saludable, manualidades con materiales de la naturaleza, refrescantes gymkanas y juegos de agua. Todo supervisado por monitores titulados en un ambiente familiar.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3 mb-12">
                <img src="img/naturaleza-3.jpg" alt="Huerto de la granja" class="w-full aspect-[4/3] object-cover" loading="lazy">
                <img src="img/naturaleza-2.jpg" alt="Animales de la granja" class="w-full aspect-[4/3] object-cover" loading="lazy">
                <img src="img/galeria-4.jpg" alt="Taller de cocina" class="w-full aspect-[4/3] object-cover" loading="lazy">
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mt-6">
                
                <!-- Columna Izquierda: Programación y Precios -->
                <div class="lg:col-span-6 space-y-10">
                    <div>
                        <h3 class="text-2xl font-bold text-primary-600 mb-6 flex items-center gap-2">
                            <i class="bi bi-calendar2-heart text-amber-500"></i> ¿Qué aprenderán?
                        </h3>
                        
                        <!-- Acordeón de Actividades -->
                        <div class="space-y-4" x-data="{ active: 1 }">
                            
                            <!-- Actividad 1 -->
                            <div class="bg-gray-50/60">
                                <button class="flex justify-between items-center w-full p-4 text-left font-bold text-gray-700 hover:text-primary-600 transition"
                                        @click="active = active === 1 ? null : 1">
                                    <span class="text-sm sm:text-base">Cuidado de animales</span>
                                    <i class="bi text-primary-500 transition-transform" :class="active === 1 ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                                </button>
                                <div class="px-4 py-4 bg-white text-gray-700 text-base leading-relaxed" x-show="active === 1" x-collapse>
                                    Aprenderán a alimentar a gallinas, conejos, cabritas y ovejas, además de recoger los huevos y entender los ciclos de vida de nuestros compañeros de la granja.
                                </div>
                            </div>

                            <!-- Actividad 2 -->
                            <div class="bg-gray-50/60">
                                <button class="flex justify-between items-center w-full p-4 text-left font-bold text-gray-700 hover:text-primary-600 transition"
                                        @click="active = active === 2 ? null : 2">
                                    <span class="text-sm sm:text-base">Cocina y huerto ecológico</span>
                                    <i class="bi text-primary-500 transition-transform" :class="active === 2 ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                                </button>
                                <div class="px-4 py-4 bg-white text-gray-700 text-base leading-relaxed" x-show="active === 2" x-collapse>
                                    Cosecharán vegetales frescos y prepararán sus propias meriendas o almuerzos saludables mediante talleres interactivos impartidos de forma dinámica.
                                </div>
                            </div>

                            <!-- Actividad 3 -->
                            <div class="bg-gray-50/60">
                                <button class="flex justify-between items-center w-full p-4 text-left font-bold text-gray-700 hover:text-primary-600 transition"
                                        @click="active = active === 3 ? null : 3">
                                    <span class="text-sm sm:text-base">Juegos de agua y aventura</span>
                                    <i class="bi text-primary-500 transition-transform" :class="active === 3 ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                                </button>
                                <div class="px-4 py-4 bg-white text-gray-700 text-base leading-relaxed" x-show="active === 3" x-collapse>
                                    Disfrutaremos de refrescantes gymkanas con globos de agua, pistas de obstáculos al aire libre y juegos tradicionales cooperativos para combatir el calor del verano.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Precios y Horarios -->
                    <div>
                        <h3 class="text-2xl font-bold text-primary-600 mb-6 flex items-center gap-2">
                            <i class="bi bi-clock-history text-amber-500"></i> Precios y Horarios
                        </h3>
                        <div class="bg-gray-50 p-6">
                            <div class="space-y-4">
                                <div class="bg-white p-4 text-center">
                                    <div class="text-3xl font-extrabold text-primary-800">80 € <span class="text-base font-normal text-gray-600">/ semana</span></div>
                                    <div class="text-sm text-green-800 font-bold mt-2"><i class="bi bi-tag-fill"></i> Descuento del 10% para hermanos</div>
                                </div>
                                <div class="flex justify-between items-center py-3">
                                    <span class="font-bold text-gray-700 text-base">Horario general</span>
                                    <span class="font-extrabold text-primary-800 text-base">9:00 a 14:00</span>
                                </div>
                                <div class="flex justify-between items-center py-3">
                                    <span class="text-gray-700 text-base">Aula matinal (7:30 a 9:00)</span>
                                    <span class="font-bold text-amber-800 text-base">+15 € / semana</span>
                                </div>
                                <div class="flex justify-between items-center py-3">
                                    <span class="text-gray-700 text-base">Servicio de comedor (14:00 a 16:00)</span>
                                    <span class="font-bold text-amber-800 text-base">+35 € / semana</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Columna Derecha: Formulario de Inscripción -->
                <div class="lg:col-span-6 pt-8 lg:pt-0 lg:ps-8">
                    <h3 class="text-2xl font-bold text-primary-600 mb-2 flex items-center gap-2">
                        <i class="bi bi-pencil-square text-amber-500"></i> Solicitar Inscripción
                    </h3>
                    <p class="text-gray-600 text-sm mb-8">Envía el formulario y guardaremos tu plaza en nuestra base de datos. Nos comunicaremos contigo para confirmar los detalles.</p>

                    <!-- Formulario -->
                    <?php require __DIR__ . '/../layouts/registration-gate.php'; ?>

                    <form id="summerForm" class="space-y-6" data-registration
                          data-week-selector='input[type="checkbox"][name^="sem"]'
                          data-min-weeks="1"
                          data-error-weeks="Por favor, selecciona al menos una semana de campamento."
                          data-error-server="Ocurrió un error en el servidor al enviar la solicitud.">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="campamento" value="Verano">
                        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                        <!-- Alerta de Error -->
                        <div x-show="errorAlert" x-transition class="p-4 bg-red-50 border-l-4 border-red-500 rounded-2xl text-red-700 text-sm font-bold flex items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill"></i> <span x-text="errorAlert"></span>
                        </div>

                        <!-- Bloque 1: Tutor -->
                        <div>
                            <span class="block text-sm font-bold text-primary-800 mb-3">Datos del Padre/Madre o Tutor</span>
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
                                    <input type="text" name="tutorDNI" required pattern="([0-9]{8}[A-Za-z]|[A-Za-z][0-9]{7}[A-Za-z0-9])" title="Ejemplo: 12345678A o X1234567L" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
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
                            <span class="block text-sm font-bold text-primary-800 mb-3">Datos del Participante (Niño/a)</span>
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
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Alergias o Tratamientos Médicos</label>
                                    <textarea name="alergias" rows="2" placeholder="Escribe 'Ninguna' si no tiene" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Bloque 3: Semanas -->
                        <div>
                            <span class="block text-sm font-bold text-primary-800 mb-3">Semanas de Asistencia</span>

                            <div class="mb-4 p-4 bg-amber-50 border-l-4 border-amber-400 rounded-r-2xl">
                                <p class="text-sm font-extrabold text-amber-900 flex items-center gap-2">
                                    <i class="bi bi-info-circle-fill"></i> ¿Solo necesitas días sueltos?
                                </p>
                                <p class="text-sm text-amber-800 mt-1 leading-relaxed">
                                    Marca la <strong>semana</strong> en la que está el día que quieres y escríbelo en
                                    <strong>Observaciones</strong> (por ejemplo: «solo el martes 30 de junio»).
                                    Con eso reservamos la semana correcta y ajustamos la inscripción al día que nos indiques.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                
                                <!-- Semana 1 -->
                                <div>
                                    <input type="checkbox" name="sem1" id="sem1" value="Semana 1 (23-26 Jun)" class="peer hidden">
                                    <label for="sem1" class="flex items-center gap-3 p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-calendar-check text-lg text-gray-300 peer-checked:text-primary-500"></i>
                                        <span class="font-bold text-sm text-gray-700">Semana 1 (23-26 Jun)</span>
                                    </label>
                                </div>

                                <!-- Semana 2 -->
                                <div>
                                    <input type="checkbox" name="sem2" id="sem2" value="Semana 2 (29 Jun-3 Jul)" class="peer hidden">
                                    <label for="sem2" class="flex items-center gap-3 p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-calendar-check text-lg text-gray-300 peer-checked:text-primary-500"></i>
                                        <span class="font-bold text-sm text-gray-700">Semana 2 (29 Jun-3 Jul)</span>
                                    </label>
                                </div>

                                <!-- Semana 3 -->
                                <div>
                                    <input type="checkbox" name="sem3" id="sem3" value="Semana 3 (6-10 Jul)" class="peer hidden">
                                    <label for="sem3" class="flex items-center gap-3 p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-calendar-check text-lg text-gray-300 peer-checked:text-primary-500"></i>
                                        <span class="font-bold text-sm text-gray-700">Semana 3 (6-10 Jul)</span>
                                    </label>
                                </div>

                                <!-- Semana 4 -->
                                <div>
                                    <input type="checkbox" name="sem4" id="sem4" value="Semana 4 (13-17 Jul)" class="peer hidden">
                                    <label for="sem4" class="flex items-center gap-3 p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-calendar-check text-lg text-gray-300 peer-checked:text-primary-500"></i>
                                        <span class="font-bold text-sm text-gray-700">Semana 4 (13-17 Jul)</span>
                                    </label>
                                </div>

                                <!-- Semana 5 -->
                                <div>
                                    <input type="checkbox" name="sem5" id="sem5" value="Semana 5 (20-24 Jul)" class="peer hidden">
                                    <label for="sem5" class="flex items-center gap-3 p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-calendar-check text-lg text-gray-300 peer-checked:text-primary-500"></i>
                                        <span class="font-bold text-sm text-gray-700">Semana 5 (20-24 Jul)</span>
                                    </label>
                                </div>

                                <!-- Semana 6 -->
                                <div>
                                    <input type="checkbox" name="sem6" id="sem6" value="Semana 6 (27-31 Jul)" class="peer hidden">
                                    <label for="sem6" class="flex items-center gap-3 p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-calendar-check text-lg text-gray-300 peer-checked:text-primary-500"></i>
                                        <span class="font-bold text-sm text-gray-700">Semana 6 (27-31 Jul)</span>
                                    </label>
                                </div>

                                <!-- Semana 7 -->
                                <div>
                                    <input type="checkbox" name="sem7" id="sem7" value="Semana 7 (3-7 Ago)" class="peer hidden">
                                    <label for="sem7" class="flex items-center gap-3 p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-calendar-check text-lg text-gray-300 peer-checked:text-primary-500"></i>
                                        <span class="font-bold text-sm text-gray-700">Semana 7 (3-7 Ago)</span>
                                    </label>
                                </div>

                                <!-- Semana 8 -->
                                <div>
                                    <input type="checkbox" name="sem8" id="sem8" value="Semana 8 (24-28 Ago)" class="peer hidden">
                                    <label for="sem8" class="flex items-center gap-3 p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50/50 hover:border-primary-300 transition-all duration-200 select-none">
                                        <i class="bi bi-calendar-check text-lg text-gray-300 peer-checked:text-primary-500"></i>
                                        <span class="font-bold text-sm text-gray-700">Semana 8 (24-28 Ago)</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Bloque 4: Observaciones -->
                        <div>
                            <label for="observaciones" class="block text-sm font-bold text-primary-800 mb-1">Observaciones</label>
                            <p class="text-xs text-gray-500 mb-3">Días sueltos, horarios especiales, recogida, etc.</p>
                            <textarea id="observaciones" name="observaciones" rows="3" maxlength="1000"
                                      placeholder="Ejemplo: «Viene solo el martes 30 de junio» o «los viernes sale a las 13:00»."
                                      class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition"></textarea>
                        </div>

                        <!-- Bloque 4: Servicios Adicionales -->
                        <div>
                            <span class="block text-sm font-bold text-primary-800 mb-3">Servicios Opcionales</span>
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

                        <!-- Bloque 5: Autorizaciones -->
                        <div class="space-y-2 text-start bg-gray-50 p-4">
                            <div class="flex items-start gap-2.5">
                                <input type="checkbox" id="autorizaImagen" name="autorizaImagen" class="mt-1 h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <label for="autorizaImagen" class="text-sm text-gray-600 leading-normal">
                                    Autorizo el uso de imágenes para redes sociales y material promocional de Granja Escuela Cuna.
                                </label>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <input type="checkbox" id="aceptaCondiciones" name="aceptaCondiciones" required class="mt-1 h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <label for="aceptaCondiciones" class="text-sm text-gray-600 leading-normal">
                                    Acepto las Condiciones Generales y la Política de Privacidad.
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
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary-100 text-primary-500 text-3xl mb-4 shadow-inner">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <h4 class="font-fredoka text-2xl text-primary-600 font-bold mb-3">¡Inscripción enviada!</h4>
            <p class="text-gray-600 text-sm leading-relaxed mb-6" x-text="modalMessage"></p>
            <button type="button" @click="modalOpen = false" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary-500 text-white font-bold hover:bg-primary-600 transition">
                Cerrar
            </button>
        </div>
    </div>

    <?php require __DIR__ . '/../layouts/footer.php'; ?>
