<?php

$PAGE_TITLE = 'Aviso Legal y Políticas | Granja Escuela Cuna';
$ACTIVE = 'legal';
$USE_AOS = false;
$BODY_BG = '#fbfcfa';
$BODY_XDATA = "tab: (new URLSearchParams(window.location.search)).get('tab') || 'terminos', mobileMenu: false, showCookies: !localStorage.getItem('cookies_accepted')";
require __DIR__ . '/../layouts/head.php';
?>
    <?php require __DIR__ . '/../layouts/nav.php'; ?>

    <!-- Contenido Principal -->
    <div class="reveal-scope max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-24 pb-16 relative z-10">
        
        <div class="mb-12">
            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold text-primary-900 leading-tight">Aviso legal y políticas</h1>
            <p class="text-gray-700 mt-3 text-base">Documentación legal vigente de Granja Escuela Cuna conforme al RGPD y LOPDGDD.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Barra lateral de navegación de pestañas -->
            <div class="lg:col-span-4 bg-primary-50/50 p-6 space-y-2">
                <button @click="tab = 'terminos'" 
                        :class="tab === 'terminos' ? 'bg-primary-700 text-white' : 'text-gray-700 hover:bg-white hover:text-primary-700'" 
                        class="w-full text-left px-5 py-3.5 rounded-full font-bold text-sm transition flex items-center gap-3">
                    <i class="bi bi-file-earmark-text text-lg"></i> Términos y condiciones
                </button>
                <button @click="tab = 'privacidad'" 
                        :class="tab === 'privacidad' ? 'bg-primary-700 text-white' : 'text-gray-700 hover:bg-white hover:text-primary-700'" 
                        class="w-full text-left px-5 py-3.5 rounded-full font-bold text-sm transition flex items-center gap-3">
                    <i class="bi bi-shield-lock text-lg"></i> Política de privacidad
                </button>
                <button @click="tab = 'cookies'" 
                        :class="tab === 'cookies' ? 'bg-primary-700 text-white' : 'text-gray-700 hover:bg-white hover:text-primary-700'" 
                        class="w-full text-left px-5 py-3.5 rounded-full font-bold text-sm transition flex items-center gap-3">
                    <i class="bi bi-info-circle text-lg"></i> Política de cookies
                </button>

                <div class="grid grid-cols-2 gap-2 pt-4">
                    <img src="img/naturaleza-3.jpg" alt="Huerto de la granja" class="w-full aspect-square object-cover" loading="lazy">
                    <img src="img/naturaleza-2.jpg" alt="Animales de la granja" class="w-full aspect-square object-cover" loading="lazy">
                    <img src="img/galeria-4.jpg" alt="Taller de cocina" class="w-full aspect-square object-cover" loading="lazy">
                    <img src="img/galeria-6.jpg" alt="Niños en el campo" class="w-full aspect-square object-cover" loading="lazy">
                </div>
            </div>

            <!-- Contenido de las pestañas -->
            <div class="lg:col-span-8 bg-white p-6 sm:p-8 md:p-10 min-h-[500px]">
                
                <!-- Pestaña 1: Términos y Condiciones -->
                <div x-show="tab === 'terminos'" class="space-y-6">
                    <h2 class="text-2xl font-extrabold text-primary-900 flex items-center gap-2 pb-3">
                        <i class="bi bi-file-earmark-text text-secondary"></i> Términos y Condiciones Generales
                    </h2>
                    
                    <div class="text-gray-700 text-base leading-relaxed space-y-4">
                        <p class="font-bold">Última actualización: <?php echo cuna_mes_es((int) date('n')); ?> de <?php echo cuna_anio(); ?></p>
                        <p>
                            El presente documento establece las condiciones por las que se rige la inscripción y participación en los campamentos de la Granja Escuela Cuna (Verano, Navidad y Easter).
                        </p>
                        
                        <h4 class="font-bold text-gray-800 text-base mt-4">1. Proceso de Reserva y Confirmación</h4>
                        <p>
                            La solicitud de plaza a través de los formularios web no garantiza la reserva definitiva. La plaza quedará formalmente confirmada una vez que la dirección del campamento valide la disponibilidad, se reciba la documentación solicitada y se efectúe el abono del importe correspondiente dentro del plazo estipulado.
                        </p>

                        <h4 class="font-bold text-gray-800 text-base mt-4">2. Política de Cancelaciones y Devoluciones</h4>
                        <p>
                            Cualquier cancelación por parte del tutor/a debe notificarse por escrito al menos <strong>15 días naturales</strong> antes del inicio del campamento seleccionado para tener derecho al reembolso del 80% del importe abonado. Cancelaciones posteriores no conllevarán reembolso salvo causa médica justificada debidamente documentada.
                        </p>

                        <h4 class="font-bold text-gray-800 text-base mt-4">3. Normas de Conducta y Seguridad</h4>
                        <p>
                            Los participantes se comprometen a respetar las normas de seguridad fijadas por los monitores, especialmente en lo relativo al trato con los animales, herramientas del huerto y zonas de agua. Granja Escuela Cuna se reserva el derecho de admisión o expulsión en caso de comportamientos graves de indisciplina.
                        </p>
                    </div>
                </div>

                <!-- Pestaña 2: Política de Privacidad -->
                <div x-show="tab === 'privacidad'" class="space-y-6">
                    <h2 class="text-2xl font-extrabold text-primary-900 flex items-center gap-2 pb-3">
                        <i class="bi bi-shield-lock text-secondary"></i> Política de Privacidad
                    </h2>
                    
                    <div class="text-gray-700 text-base leading-relaxed space-y-4">
                        <p class="font-bold">De conformidad con el Reglamento General de Protección de Datos (RGPD):</p>
                        
                        <p>
                            <strong>Responsable del Tratamiento:</strong> Granja Escuela Cuna S.L.  
                            <br><strong>Finalidad:</strong> Gestionar las solicitudes de registro de niños, organizar los turnos del campamento, servicios contratados (matinal, comedor), facturación y contacto telefónico/email con los padres o tutores legales.
                        </p>

                        <h4 class="font-bold text-gray-800 text-base mt-4">1. Datos Recopilados</h4>
                        <p>
                            Recopilamos únicamente los datos necesarios para garantizar la seguridad de los niños y una correcta comunicación. Estos incluyen: Nombre y apellidos del tutor/a, DNI/NIE, teléfono, email, nombre del niño/a, fecha de nacimiento, y alergias o tratamientos médicos relevantes para su cuidado durante el campamento.
                        </p>

                        <h4 class="font-bold text-gray-800 text-base mt-4">2. Conservación de los Datos</h4>
                        <p>
                            Los datos se guardan de forma confidencial en nuestra base de datos interna y no serán cedidos a terceros bajo ningún concepto, salvo obligación legal. Los datos médicos y personales serán eliminados una vez finalizado el ciclo anual de campamentos, salvo que solicite su mantenimiento para futuras ediciones.
                        </p>

                        <h4 class="font-bold text-gray-800 text-base mt-4">3. Derechos del Usuario</h4>
                        <p>
                            Tiene derecho a acceder, rectificar, limitar el tratamiento y suprimir los datos de su hijo/a en cualquier momento enviando un correo electrónico a nuestra dirección de contacto con una copia de su DNI.
                        </p>
                    </div>
                </div>

                <!-- Pestaña 3: Política de Cookies -->
                <div x-show="tab === 'cookies'" class="space-y-6">
                    <h2 class="text-2xl font-extrabold text-primary-900 flex items-center gap-2 pb-3">
                        <i class="bi bi-info-circle text-secondary"></i> Política de Cookies
                    </h2>
                    
                    <div class="text-gray-700 text-base leading-relaxed space-y-4">
                        <p>
                            Una cookie es un pequeño fichero de texto que se almacena en su navegador cuando visita casi cualquier página web. Su utilidad es que la web sea capaz de recordar su visita cuando vuelva a navegar por esa página.
                        </p>

                        <h4 class="font-bold text-gray-800 text-base mt-4">1. Cookies Utilizadas en este Sitio Web</h4>
                        <p>
                            Siguiendo las directrices de la Agencia Española de Protección de Datos, procedemos a detallar el uso de cookies de esta web:
                        </p>
                        <ul class="list-disc pl-5 space-y-2 mt-2">
                            <li><strong>Cookies técnicas (Propias)</strong>: Son cookies de sesión imprescindibles para el correcto funcionamiento de los formularios dinámicos en PHP y la gestión de la sesión del panel de administración.</li>
                            <li><strong>Cookies de preferencia</strong>: Utilizamos el almacenamiento local de su navegador para recordar si ha aceptado o rechazado la política de cookies, de forma que no le aparezca el banner informativo en sus próximas visitas.</li>
                        </ul>

                        <h4 class="font-bold text-gray-800 text-base mt-4">2. Desactivación o Eliminación de Cookies</h4>
                        <p>
                            En cualquier momento podrá ejercer su derecho de desactivación o eliminación de cookies de este sitio web a través de la configuración de las opciones de su navegador.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <?php require __DIR__ . '/../layouts/footer.php'; ?>
