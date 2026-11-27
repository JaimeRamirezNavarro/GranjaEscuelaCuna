<?php

$PAGE_TITLE = 'Granja Escuela Cuna | Campamentos en plena naturaleza';
$PAGE_DESCRIPTION = 'Campamentos de Verano, Navidad y Easter para niños de 3 a 12 años en Espartinas (Sevilla). Aprender, divertirse y crecer en plena naturaleza.';
$PAGE_IMAGE = 'img/portada.jpg';
$ACTIVE = 'inicio';
$USE_AOS = true;
$USE_REACT = true;
$BODY_BG = '#fbfdfc';
$EXTRA_HEAD = '';
require __DIR__ . '/../layouts/head.php';
?>

    <?php require __DIR__ . '/../layouts/nav.php'; ?>

    <!-- ================= HERO ================= -->
    <header class="relative min-h-[74svh] sm:min-h-[88svh] flex items-end overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img class="w-full h-full object-cover" src="img/portada.jpg" alt="Niños caminando por Granja Escuela Cuna">
            <video class="absolute inset-0 w-full h-full object-cover z-10" autoplay muted loop playsinline preload="auto" poster="img/portada.jpg">
                <source src="<?php echo asset('assets/video/presentacion.mp4'); ?>" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-black/45 z-20"></div>
        </div>

        <div class="hero-in relative z-30 w-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pb-8 sm:pb-12 pt-24 sm:pt-32 text-white">
            <h1 class="text-[13vw] sm:text-[9vw] lg:text-[7.5vw] font-extrabold leading-[0.92] tracking-[-0.04em] max-w-5xl">
                Su primera<br>granja
            </h1>
            <p class="mt-6 text-xl max-w-xl text-white">
                Campamentos de Verano, Navidad y Easter para niños de 3 a 12 años. Animales, huerto y monitores titulados en Espartinas, Sevilla.
            </p>
            <div class="mt-8 flex flex-wrap items-center gap-x-8 gap-y-4">
                <a href="#campamentos" class="inline-flex items-center justify-center px-7 py-3.5 rounded-full bg-secondary text-white font-extrabold text-base hover:bg-secondary-600 transition">
                    Ver campamentos
                </a>
                <a href="<?php echo cuna_campana()['url']; ?>" class="font-bold text-white underline underline-offset-4 decoration-2 hover:text-primary-200 transition">
                    Reservar plaza
                </a>
            </div>
            <div class="campo-facts campo-facts--inverse mt-8 sm:mt-12 max-w-4xl">
                <div class="campo-fact">
                    <strong class="text-white">3–12 años</strong>
                    <span class="text-white">Edades</span>
                </div>
                <div class="campo-fact">
                    <strong class="text-white">9:00–14:00</strong>
                    <span class="text-white">Horario base</span>
                </div>
                <div class="campo-fact">
                    <strong class="text-white">Espartinas</strong>
                    <span class="text-white">Sevilla</span>
                </div>
                <div class="campo-fact">
                    <strong class="text-white">3 campañas</strong>
                    <span class="text-white">Verano · Navidad · Easter</span>
                </div>
            </div>
        </div>
    </header>

    <script>
        // Asegura la reproducción en navegadores que la retrasan o la bloquean.
        (function () {
            var v = document.querySelector('header video');
            if (!v) return;
            v.muted = true;
            function play() {
                var p = v.play();
                if (p && p.catch) { p.catch(function () {}); }
            }
            play();
            v.addEventListener('canplay', play, { once: true });
            document.addEventListener('visibilitychange', function () {
                if (!document.hidden) play();
            });
        })();
    </script>

    <!-- ================= TEMPORADA ABIERTA ================= -->
    <?php
    $campana = cuna_campana();
    $claveCampana = strtolower($campana['campamento']);
    ?>
    <section class="pt-6">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 flex items-baseline justify-between gap-4">
            <p class="text-base text-primary-900">
                <span class="font-bold text-primary-700">Temporada <?php echo cuna_anio(); ?></span>
                <span class="text-gray-700"> · <?php echo htmlspecialchars($campana['plazo_texto']); ?></span>
            </p>
            <a href="<?php echo $campana['url']; ?>" class="campo-link flex-shrink-0">Ver <?php echo $campana['campamento']; ?></a>
        </div>
    </section>

    <!-- ================= CAMPAMENTOS: SELECTOR DE TEMPORADA ================= -->
    <section class="pt-12 pb-20 bg-white" id="campamentos">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 items-end">
                <h2 class="lg:col-span-7 text-5xl font-extrabold text-primary-900">
                    Tres temporadas
                </h2>
                <p class="lg:col-span-4 lg:col-start-9 text-base sm:text-lg text-gray-700">
                    Elige la que te toca. Cada una tiene su programa, sus días y su precio.
                </p>
            </div>

            <?php
            $temporadas = [
                'verano' => [
                    'nombre'   => 'Verano',
                    'titulo'   => 'Campamento de Verano',
                    'texto'    => 'Ocho semanas entre junio y agosto. Granja, juegos de agua, huerto y talleres que fomentan autonomía y amistad.',
                    'foto'     => 'img/galeria-1.jpg',
                    'alt'      => 'Niña con un cordero en la granja',
                    'duracion' => '8 semanas',
                    'horario'  => '9:00–14:00',
                    'precio'   => '80 € / semana',
                    'url'      => 'verano.php',
                ],
                'navidad' => [
                    'nombre'   => 'Navidad',
                    'titulo'   => 'Campamento de Navidad',
                    'texto'    => 'Dos semanas, Nochebuena y Reyes. Tradiciones de invierno, manualidades, repostería y cuidado de los animales del establo.',
                    'foto'     => 'img/galeria-5.jpg',
                    'alt'      => 'Niño con abrigo de invierno en la granja',
                    'duracion' => '2 semanas',
                    'horario'  => '9:00–14:00',
                    'precio'   => 'Consulta precios',
                    'url'      => 'navidad.php',
                ],
                'easter'  => [
                    'nombre'   => 'Easter',
                    'titulo'   => 'Campamento de Easter',
                    'texto'    => 'Tres días de primavera. Búsqueda de huevos, huerto, animales recién nacidos y talleres creativos al aire libre.',
                    'foto'     => 'img/naturaleza-1.jpg',
                    'alt'      => 'Niños observando semillas y hojas al aire libre',
                    'duracion' => '3 días',
                    'horario'  => '9:00–14:00',
                    'precio'   => '48 € / 3 días',
                    'url'      => 'easter.php',
                ],
            ];
            ?>
            <?php
            $seasonsData = [];
            foreach ($temporadas as $clave => $temporada) {
                $seasonsData[] = ['clave' => $clave] + $temporada;
            }
            ?>
            <div data-react="seasons"
                 data-props="<?php echo htmlspecialchars(json_encode(['seasons' => $seasonsData, 'initial' => $claveCampana], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>">
                <!-- Fallback sin JS: los tres programas, sin pestañas -->
                <div class="space-y-16 mt-10">
                    <?php foreach ($temporadas as $t): ?>
                    <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                        <figure>
                            <img src="<?php echo $t['foto']; ?>" alt="<?php echo $t['alt']; ?>" class="w-full aspect-square object-cover" loading="lazy">
                        </figure>
                        <div>
                            <h3 class="text-3xl font-extrabold text-primary-900"><?php echo $t['titulo']; ?></h3>
                            <p class="mt-5 text-base sm:text-lg text-gray-700 max-w-lg"><?php echo $t['texto']; ?></p>
                            <div class="campo-facts campo-facts--three campo-facts--compact mt-8">
                                <div class="campo-fact">
                                    <strong class="text-primary-900"><?php echo $t['duracion']; ?></strong>
                                    <span>Duración</span>
                                </div>
                                <div class="campo-fact">
                                    <strong class="text-primary-900"><?php echo $t['horario']; ?></strong>
                                    <span>Horario base</span>
                                </div>
                                <div class="campo-fact">
                                    <strong class="text-primary-900"><?php echo $t['precio']; ?></strong>
                                    <span>Precio</span>
                                </div>
                            </div>
                            <a href="<?php echo $t['url']; ?>" class="campo-link mt-8 inline-block">Ver programa y fechas</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= QUÉ SE APRENDE ================= -->
    <section class="campo-field" id="descubre">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 items-end">
                <h2 class="lg:col-span-7 text-5xl font-extrabold text-primary-900">
                    Aprender haciendo
                </h2>
                <p class="lg:col-span-4 lg:col-start-9 text-base sm:text-lg text-gray-700">
                    Un día en la granja no se parece a una clase. Se cuida, se cosecha, se cocina y se juega; y casi todo se aprende haciendo.
                </p>
            </div>

            <?php
            $territorios = [
                [
                    'titulo' => 'El huerto',
                    'texto'  => 'Cuidarán el huerto, descubrirán qué crece en cada estación y se llevarán a casa lo que cosechan.',
                    'foto'   => 'img/naturaleza-3.jpg',
                    'alt'    => 'Niño plantando en el huerto de Granja Escuela Cuna',
                ],
                [
                    'titulo' => 'Los animales',
                    'texto'  => 'Alimentarán a las gallinas, conejos, cabritas y ovejas, recogerán los huevos y aprenderán a cuidarlos.',
                    'foto'   => 'img/naturaleza-2.jpg',
                    'alt'    => 'Niño cepillando a un burro en la granja',
                ],
                [
                    'titulo' => 'La cocina',
                    'texto'  => 'Prepararán meriendas y recetas sencillas con lo que han recogido, sin prisas y con las manos limpias.',
                    'foto'   => 'img/galeria-4.jpg',
                    'alt'    => 'Taller de cocina en la granja',
                ],
                [
                    'titulo' => 'El campo',
                    'texto'  => 'Juegos, gymkanas y tiempo al aire libre para correr, mancharse y entender cómo funciona la naturaleza.',
                    'foto'   => 'img/galeria-6.jpg',
                    'alt'    => 'Niños sentados en troncos durante una actividad al aire libre',
                ],
            ];
            ?>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-10 mt-14">
                <?php foreach ($territorios as $t): ?>
                <figure>
                    <img src="<?php echo $t['foto']; ?>" alt="<?php echo $t['alt']; ?>" class="w-full aspect-[4/5] object-cover" loading="lazy">
                    <figcaption class="mt-4">
                        <h3 class="text-xl font-extrabold text-primary-900"><?php echo $t['titulo']; ?></h3>
                        <p class="mt-2 text-base text-gray-700"><?php echo $t['texto']; ?></p>
                    </figcaption>
                </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ================= GALERÍA ================= -->
    <section class="campo-field" id="galeria">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 items-end mb-12">
                <h2 class="lg:col-span-7 text-5xl font-extrabold text-primary-900">Momentos en la naturaleza</h2>
                <p class="lg:col-span-4 lg:col-start-9 text-base sm:text-lg text-gray-700">Pasa el cursor por cada foto para verla en grande.</p>
            </div>
            <?php
            // Mosaico 3x4 (4 fotos altas + 4 cuadradas), sin huecos.
            $galeria = [
                ['foto' => 'naturaleza-2.jpg', 'cls' => 'md:col-start-1 md:row-start-1 md:row-span-2'],
                ['foto' => 'galeria-2.jpg',    'cls' => 'md:col-start-2 md:row-start-1'],
                ['foto' => 'naturaleza-1.jpg', 'cls' => 'md:col-start-3 md:row-start-1 md:row-span-2'],
                ['foto' => 'galeria-7.jpg',    'cls' => 'md:col-start-4 md:row-start-1'],
                ['foto' => 'galeria-6.jpg',    'cls' => 'md:col-start-1 md:row-start-3'],
                ['foto' => 'naturaleza-3.jpg', 'cls' => 'md:col-start-2 md:row-start-2 md:row-span-2'],
                ['foto' => 'galeria-1.jpg',    'cls' => 'md:col-start-3 md:row-start-3'],
                ['foto' => 'naturaleza-5.jpg', 'cls' => 'md:col-start-4 md:row-start-2 md:row-span-2'],
            ];
            ?>
            <div data-react="gallery"
                 data-props="<?php echo htmlspecialchars(json_encode(['photos' => $galeria], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>">
                <!-- Fallback sin JS: la rejilla sigue visible -->
                <div class="gallery-grid grid grid-cols-2 md:grid-cols-4 md:grid-rows-3 md:aspect-[4/3] gap-4">
                    <?php foreach ($galeria as $item): ?>
                    <div class="group relative overflow-hidden aspect-square md:aspect-auto <?php echo $item['cls']; ?>"
                         data-img="img/<?php echo $item['foto']; ?>" tabindex="0" aria-label="Ver foto ampliada">
                        <img src="img/<?php echo $item['foto']; ?>" alt="Granja Escuela Cuna" class="w-full h-full object-cover" loading="lazy">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= CTA: LA FICHA DE RESERVA ================= -->
    <section class="relative overflow-hidden" style="background:#155c4b">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-20 lg:py-28 grid lg:grid-cols-12 gap-10 items-center">
            <p class="lg:col-span-5 text-2xl sm:text-3xl font-bold text-white">
                Las plazas se abren por temporada.
            </p>
            <div class="lg:col-span-6 lg:col-start-7 campo-card translate-y-6">
                <h2 class="text-3xl font-extrabold text-primary-900">Reserva tu plaza</h2>
                <p class="mt-4 text-base text-gray-700">Elige campamento, semana y servicios. Te confirmamos por correo.</p>
                <a href="<?php echo cuna_campana()['url']; ?>" class="mt-8 flex items-center justify-center w-full py-4 rounded-full bg-secondary text-white font-extrabold text-base hover:bg-secondary-600 transition">
                    Empezar inscripción
                </a>
            </div>
        </div>
    </section>

    <!-- ================= FAQ ================= -->
    <section class="campo-field bg-white" id="faq">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-12">
            <div class="lg:col-span-5">
                <h2 class="text-5xl font-extrabold text-primary-900">Preguntas frecuentes</h2>
                <p class="mt-4 text-base text-gray-700">Lo que más nos preguntan antes de inscribir.</p>

                <dl class="mt-8 space-y-3 text-base text-gray-700">
                    <div><dt class="font-bold text-primary-900">Dirección</dt><dd>Carretera A-8076, km 7,5 · 41807 Espartinas, Sevilla</dd></div>
                    <div><dt class="font-bold text-primary-900">Teléfono</dt><dd><a href="tel:+34664124469" class="hover:text-primary-700">664 12 44 69</a></dd></div>
                    <div><dt class="font-bold text-primary-900">Horario</dt><dd>9:00–14:00 · matinal desde las 7:30 · comedor hasta las 16:00</dd></div>
                </dl>

                <img src="img/naturaleza-5.jpg" alt="Niños en Granja Escuela Cuna" class="mt-10 w-full aspect-[3/4] object-cover" loading="lazy">
            </div>

            <?php
            $faqs = [
                ['¿Para qué edades está dirigido?', 'Nuestros campamentos están pensados para niños de 3 a 12 años, adaptando todas las actividades y dinámicas de grupo según el rango de edad.'],
                ['¿Dónde se realiza el campamento?', 'El campamento se realiza de forma íntegra en la Granja Escuela Cuna, un entorno rural seguro con amplias zonas verdes, huerto, aulas climatizadas y contacto directo con los animales.'],
                ['¿Cuál es el horario habitual?', 'El horario general es de 9:00 a 14:00. Ofrecemos opciones adicionales de aula matinal (desde las 7:30) y comedor hasta las 16:00.'],
                ['¿Está incluido el desayuno?', 'Sí, un desayuno de media mañana saludable está incluido para todos los niños. Solo tienen que traer su propia botella de agua reutilizable.'],
                ['¿Qué deben traer los niños?', 'Ropa cómoda que se pueda ensuciar, zapatillas cerradas, gorra y protección solar ya aplicada desde casa. Para los más pequeños, una muda de repuesto.'],
                ['¿Qué pasa si llueve?', 'La mayoría de las actividades son al aire libre. En caso de lluvia o calor extremo, la granja dispone de amplias salas cubiertas y climatizadas para talleres y juegos alternativos.'],
            ];
            ?>
            <?php $faqData = array_map(fn($f) => ['q' => $f[0], 'a' => $f[1]], $faqs); ?>
            <div class="lg:col-span-6 lg:col-start-7"
                 data-react="faq"
                 data-props="<?php echo htmlspecialchars(json_encode(['items' => $faqData], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>">
                <!-- Fallback sin JS: detalles nativos -->
                <?php foreach ($faqs as [$pregunta, $respuesta]): ?>
                <details class="campo-faq">
                    <summary class="flex w-full items-start justify-between gap-6 py-5 text-left cursor-pointer text-lg font-extrabold text-primary-900"><?php echo $pregunta; ?></summary>
                    <div class="pb-6 text-base text-gray-700 leading-relaxed"><?php echo $respuesta; ?></div>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php require __DIR__ . '/../layouts/footer.php'; ?>
