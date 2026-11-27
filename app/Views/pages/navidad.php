<?php


$padre = parent_current();
$PAGE_TITLE = 'Campamento de Navidad | Granja Escuela Cuna';
$ACTIVE = 'navidad';
$USE_AOS = true;
$BODY_BG = '#f9fbfd';
$TEMA = 'invierno';
$BODY_XDATA = "mobileMenu: false, isSubmitting: false, modalOpen: false, modalMessage: '', errorAlert: '', showCookies: !localStorage.getItem('cookies_accepted')";
require __DIR__ . '/../layouts/head.php';
?>

    <?php require __DIR__ . '/../layouts/nav.php'; ?>

    <!-- ================= HERO ================= -->
    <header class="relative min-h-[52svh] flex items-end overflow-hidden">
        <div class="absolute inset-0">
            <img src="img/galeria-5.jpg" alt="Campamento de Navidad en Granja Escuela Cuna" class="hero-photo w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/45"></div>
        </div>
        <div class="hero-in relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pb-10 pt-28 text-white">
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold">Campamento<br>de Navidad</h1>
            <p class="mt-4 text-xl max-w-xl text-white">Invierno <?php echo cuna_anio_campana('Navidad'); ?>: tradición navideña, contacto con los animales y diversión invernal al aire libre.</p>
            <div class="campo-facts campo-facts--inverse mt-8">
                <div class="campo-fact"><strong>8 días</strong><span>Nochebuena y Reyes</span></div>
                <div class="campo-fact"><strong>8:30–14:00</strong><span>Horario base</span></div>
                <div class="campo-fact"><strong>3–12 años</strong><span>Por grupos de edad</span></div>
                <div class="campo-fact"><strong>64 €</strong><span>Por semana</span></div>
            </div>
        </div>
    </header>

    <!-- Contenedor Principal -->
    <div class="reveal-scope max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 relative z-10">
        
        <div class="mb-16">
            
            <!-- Introducción -->
            <div class="max-w-3xl bg-winter-50/50 p-6 sm:p-8 mb-12">
                <h2 class="text-xl font-extrabold text-winter-800 mb-2">Actividades de Navidad</h2>
                <p class="text-base text-gray-700 leading-relaxed">
                    Viviremos la magia del invierno cuidando a los animales del establo, preparando deliciosas galletas de jengibre y elaborando manualidades navideñas con elementos de la naturaleza para decorar nuestras casas.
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
                        <h3 class="text-2xl font-bold text-winter-800 mb-6 flex items-center gap-2">
                            <i class="bi bi-calendar2-heart text-blue-500"></i> Programación de Invierno
                        </h3>
                        
                        <div class="space-y-4" x-data="{ active: 1 }">
                            <div class="bg-gray-50/60">
                                <button class="flex justify-between items-center w-full p-4 text-left font-bold text-gray-700 hover:text-winter-800 transition"
                                        @click="active = active === 1 ? null : 1">
                                    <span class="text-sm sm:text-base">Convivencia con animales en invierno</span>
                                    <i class="bi text-winter-500 transition-transform" :class="active === 1 ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                                </button>
                                <div class="px-4 py-4 bg-white text-gray-700 text-base leading-relaxed" x-show="active === 1" x-collapse>
                                    Los niños alimentarán a los animales, conocerán cómo se refugian del frío y cuidarán de la granja durante el solsticio invernal.
                                </div>
                            </div>

                            <div class="bg-gray-50/60">
                                <button class="flex justify-between items-center w-full p-4 text-left font-bold text-gray-700 hover:text-winter-800 transition"
                                        @click="active = active === 2 ? null : 2">
                                    <span class="text-sm sm:text-base">Manualidades y tradición navideña</span>
                                    <i class="bi text-winter-500 transition-transform" :class="active === 2 ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                                </button>
                                <div class="px-4 py-4 bg-white text-gray-700 text-base leading-relaxed" x-show="active === 2" x-collapse>
                                    Crearemos tarjetas, coronas navideñas con ramas y hojas y adornos ecológicos para colgar en el árbol de Navidad.
                                </div>
                            </div>

                            <div class="bg-gray-50/60">
                                <button class="flex justify-between items-center w-full p-4 text-left font-bold text-gray-700 hover:text-winter-800 transition"
                                        @click="active = active === 3 ? null : 3">
                                    <span class="text-sm sm:text-base">Repostería navideña</span>
                                    <i class="bi text-winter-500 transition-transform" :class="active === 3 ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                                </button>
                                <div class="px-4 py-4 bg-white text-gray-700 text-base leading-relaxed" x-show="active === 3" x-collapse>
                                    Amasaremos y hornearemos polvorones caseros, galletas y dulces típicos en talleres divertidos de cocina.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Horarios -->
                    <div>
                        <h3 class="text-2xl font-bold text-winter-800 mb-6 flex items-center gap-2">
                            <i class="bi bi-clock-history text-blue-500"></i> Horarios y Servicios
                        </h3>
                        <div class="bg-gray-50 p-6">
                            <div class="space-y-3">
                                <div class="flex justify-between items-center py-2">
                                    <span class="font-bold text-gray-700 text-sm sm:text-base">Horario base</span>
                                    <span class="font-extrabold text-winter-800 text-sm sm:text-base">8:30 a 14:00</span>
                                </div>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-gray-600 text-sm">Con comedor</span>
                                    <span class="font-bold text-amber-800 text-sm">8:30 a 16:00</span>
                                </div>

                                <div class="border-t border-gray-200 pt-4 mt-2 space-y-2">
                                    <div class="flex justify-between items-center gap-3 py-1.5">
                                        <span class="text-gray-700 text-sm">Semana de 4 días <span class="text-gray-400">(8:30–14:00)</span></span>
                                        <span class="font-extrabold text-winter-800 text-sm whitespace-nowrap">64 €</span>
                                    </div>
                                    <div class="flex justify-between items-center gap-3 py-1.5">
                                        <span class="text-gray-700 text-sm">Semana de 4 días <span class="text-gray-400">(8:30–16:00, con comedor)</span></span>
                                        <span class="font-extrabold text-winter-800 text-sm whitespace-nowrap">88 €</span>
                                    </div>
                                    <div class="flex justify-between items-center gap-3 py-1.5">
                                        <span class="text-gray-700 text-sm">Día suelto <span class="text-gray-400">(8:30–14:00)</span></span>
                                        <span class="font-extrabold text-winter-800 text-sm whitespace-nowrap">22 €</span>
                                    </div>
                                    <div class="flex justify-between items-center gap-3 py-1.5">
                                        <span class="text-gray-700 text-sm">Día suelto <span class="text-gray-400">(8:30–16:00, con comedor)</span></span>
                                        <span class="font-extrabold text-winter-800 text-sm whitespace-nowrap">29 €</span>
                                    </div>
                                </div>

                                <p class="text-xs text-gray-500 pt-2">Descuento del 10 % para hermanos.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Columna Derecha -->
                <div class="lg:col-span-6 pt-8 lg:pt-0 lg:ps-8">
                    <h3 class="text-2xl font-bold text-winter-800 mb-2 flex items-center gap-2">
                        <i class="bi bi-pencil-square text-blue-500"></i> Inscripción Christmas Camp
                    </h3>
                    <p class="text-gray-600 text-sm mb-8">Envía tu pre-inscripción y nos pondremos en contacto contigo en un plazo de 24 horas.</p>

                    <?php require __DIR__ . '/../layouts/registration-gate.php'; ?>

                    <form id="christmasForm" class="space-y-6" data-registration
                          data-week-selector='input[type="checkbox"][name^="nDia"]'
                          data-min-weeks="1"
                          data-error-weeks="Por favor, selecciona al menos un día."
                          data-error-server="Ocurrió un error en el servidor.">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="campamento" value="Navidad">
                        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                        <div x-show="errorAlert" x-transition class="p-4 bg-red-50 border-l-4 border-red-500 rounded-2xl text-red-700 text-sm font-bold flex items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill"></i> <span x-text="errorAlert"></span>
                        </div>

                        <!-- Bloque 1: Tutor -->
                        <div>
                            <span class="block text-sm font-bold text-winter-800 mb-3">Datos del Tutor/a</span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Nombre</label>
                                    <input type="text" name="tutorNombre" required value="<?php echo htmlspecialchars($padre['nombre'] ?? ''); ?>" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-winter-500 focus:outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Apellidos</label>
                                    <input type="text" name="tutorApellidos" required value="<?php echo htmlspecialchars($padre['apellidos'] ?? ''); ?>" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-winter-500 focus:outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">DNI</label>
                                    <input type="text" name="tutorDNI" required pattern="[0-9]{8}[A-Za-z]{1}" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-winter-500 focus:outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Teléfono</label>
                                    <input type="tel" name="tutorTelefono" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-winter-500 focus:outline-none transition">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Correo Electrónico</label>
                                    <input type="email" name="tutorEmail" required value="<?php echo htmlspecialchars($padre['email'] ?? ''); ?>" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-winter-500 focus:outline-none transition">
                                </div>
                            </div>
                        </div>

                        <!-- Bloque 2: Participante -->
                        <div>
                            <span class="block text-sm font-bold text-winter-800 mb-3">Datos del Niño/a</span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Nombre</label>
                                    <input type="text" name="ninoNombre" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-winter-500 focus:outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Apellidos</label>
                                    <input type="text" name="ninoApellidos" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-winter-500 focus:outline-none transition">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Fecha de Nacimiento</label>
                                    <input type="date" name="ninoNacimiento" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-winter-500 focus:outline-none transition">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-bold text-gray-600 mb-1">Alergias o Contraindicaciones</label>
                                    <textarea name="alergias" rows="2" placeholder="Escribe 'Ninguna' si no tiene" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-winter-500 focus:outline-none transition"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Bloque 3: Días -->
                        <div>
                            <span class="block text-sm font-bold text-winter-800 mb-1">Días de Asistencia</span>
                            <p class="text-xs text-gray-500 mb-3">Marca los días sueltos o elige una semana completa:</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                                <button type="button" data-week-toggle="1" aria-pressed="false"
                                        class="week-chip flex items-center gap-3 w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-2xl text-left transition">
                                    <i class="bi bi-calendar2-week week-cal text-lg text-gray-300"></i>
                                    <span class="flex flex-col leading-tight">
                                        <span class="week-chip__label font-bold text-sm text-gray-700">Semana 1 completa</span>
                                        <span class="week-chip__days text-xs text-gray-500">22, 23, 24 y 26 de diciembre</span>
                                    </span>
                                    <i class="bi bi-check-circle-fill week-chip__check ms-auto text-winter-500 text-lg"></i>
                                </button>
                                <button type="button" data-week-toggle="2" aria-pressed="false"
                                        class="week-chip flex items-center gap-3 w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-2xl text-left transition">
                                    <i class="bi bi-calendar2-week week-cal text-lg text-gray-300"></i>
                                    <span class="flex flex-col leading-tight">
                                        <span class="week-chip__label font-bold text-sm text-gray-700">Semana 2 completa</span>
                                        <span class="week-chip__days text-xs text-gray-500">29, 30, 31 de diciembre y 2 de enero</span>
                                    </span>
                                    <i class="bi bi-check-circle-fill week-chip__check ms-auto text-winter-500 text-lg"></i>
                                </button>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <?php
                                $diasNavidad = [
                                    '22 dic' => '22 de diciembre',
                                    '23 dic' => '23 de diciembre',
                                    '24 dic' => '24 de diciembre',
                                    '26 dic' => '26 de diciembre',
                                    '29 dic' => '29 de diciembre',
                                    '30 dic' => '30 de diciembre',
                                    '31 dic' => '31 de diciembre',
                                    '2 ene'  => '2 de enero',
                                ];
                                $iDia = 1;
                                foreach ($diasNavidad as $diaCorto => $diaLargo):
                                ?>
                                <div>
                                    <input type="checkbox" name="nDia<?php echo $iDia; ?>" id="nDia<?php echo $iDia; ?>" value="<?php echo htmlspecialchars($diaLargo); ?>" data-week="<?php echo $iDia <= 4 ? '1' : '2'; ?>" class="peer hidden">
                                    <label for="nDia<?php echo $iDia; ?>" class="flex flex-col items-center justify-center p-3 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-winter-500 peer-checked:bg-winter-50/50 hover:border-winter-300 transition-all duration-200 select-none">
                                        <i class="bi bi-calendar2-week text-lg text-gray-300"></i>
                                        <span class="font-bold text-sm text-gray-700 mt-1"><?php echo htmlspecialchars($diaCorto); ?></span>
                                    </label>
                                </div>
                                <?php $iDia++; endforeach; ?>
                            </div>
                        </div>

                        <!-- Bloque 4: Servicios -->
                        <div>
                            <span class="block text-sm font-bold text-winter-800 mb-3">Servicios Opcionales</span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2">
                                    <input type="checkbox" name="comedor" id="comedor" value="Si" class="peer hidden">
                                    <label for="comedor" class="flex flex-col items-center justify-center p-4 bg-white border-2 border-gray-200 rounded-2xl cursor-pointer peer-checked:border-winter-500 peer-checked:bg-winter-50/50 hover:border-winter-300 transition-all duration-200 select-none">
                                        <i class="bi bi-cup-hot-fill text-xl text-red-500"></i>
                                        <span class="font-bold text-sm text-gray-700 mt-1">Comedor</span>
                                        <span class="text-xs text-gray-400">Hasta las 16:00</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Autorizaciones -->
                        <div class="space-y-2 text-start bg-gray-50 p-4">
                            <div class="flex items-start gap-2.5">
                                <input type="checkbox" id="autorizaImagen" name="autorizaImagen" class="mt-1 h-4 w-4 rounded border-gray-300 text-winter-800 focus:ring-winter-500">
                                <label for="autorizaImagen" class="text-sm text-gray-600 leading-normal">
                                    Autorizo el uso de imágenes para redes sociales y material de Granja Escuela Cuna.
                                </label>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <input type="checkbox" id="aceptaCondiciones" name="aceptaCondiciones" required class="mt-1 h-4 w-4 rounded border-gray-300 text-winter-800 focus:ring-winter-500">
                                <label for="aceptaCondiciones" class="text-sm text-gray-600 leading-normal">
                                    Acepto las Condiciones y la Política de Privacidad.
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
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-winter-100 text-winter-500 text-3xl mb-4 shadow-inner">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <h4 class="font-fredoka text-2xl text-winter-800 font-bold mb-3">Solicitud recibida</h4>
            <p class="text-gray-600 text-sm leading-relaxed mb-6" x-text="modalMessage"></p>
            <button type="button" @click="modalOpen = false" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-winter-500 text-white font-bold hover:bg-winter-600 transition">
                ¡Entendido!
            </button>
        </div>
    </div>

    <?php require __DIR__ . '/../layouts/footer.php'; ?>
