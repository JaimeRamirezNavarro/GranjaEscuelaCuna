<?php
$campBadge = [
    'Verano'  => 'bg-secondary-100 text-secondary-700',
    'Navidad' => 'bg-sky-100 text-sky-700',
    'Easter'  => 'bg-primary-100 text-primary-700',
];

$PAGE_TITLE = 'Mis inscripciones | Granja Escuela Cuna';
$ACTIVE = '';
$USE_AOS = false;
$BODY_BG = '#fbfdfc';
$BODY_XDATA = "mobileMenu: false, showCookies: !localStorage.getItem('cookies_accepted')";
require __DIR__ . '/../layouts/head.php';
?>
    <?php require __DIR__ . '/../layouts/nav.php'; ?>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 relative z-10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-10">
            <div>
                <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary-50 text-primary-700 font-extrabold text-sm border border-primary-200/60 mb-3">
                    <i class="bi bi-clipboard2-check"></i> Mi cuenta
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-primary-800">Mis inscripciones</h1>
                <p class="text-gray-500 text-sm mt-1">Hola, <?php echo htmlspecialchars($padre['nombre']); ?>. Aquí puedes seguir el estado de tus solicitudes.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="index.php#estaciones" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-secondary text-white font-extrabold text-sm shadow-md hover:bg-secondary-600 transition">
                    <i class="bi bi-plus-lg"></i> Nueva inscripción
                </a>
                <a href="logout_padre.php" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gray-100 text-gray-600 font-bold text-sm hover:bg-gray-200 transition">
                    <i class="bi bi-box-arrow-right"></i> Salir
                </a>
            </div>
        </div>

        <?php if (empty($inscripciones)): ?>
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary-50 text-primary-500 text-3xl mb-4">
                    <i class="bi bi-inbox"></i>
                </div>
                <h2 class="text-xl font-extrabold text-gray-800 mb-2">Todavía no tienes inscripciones</h2>
                <p class="text-gray-500 text-sm mb-6">Cuando solicites una plaza, podrás seguir aquí su estado y los datos de pago.</p>
                <a href="index.php#estaciones" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-primary-500 text-white font-extrabold text-sm hover:bg-primary-600 transition">
                    Ver campamentos
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach ($inscripciones as $ins): ?>
                <?php
                    $estado    = $ins['estado'] ?? 'pendiente';
                    $meta      = cuna_estado_meta($estado);
                    $importe   = (float) ($ins['importe'] ?? cuna_importe());
                    $opciones  = json_decode($ins['opciones'], true);
                    $semanas   = ($opciones && !empty($opciones['semanas'])) ? cuna_resumen_dias($opciones['semanas']) : '—';
                    $matinal   = ($opciones['matinal'] ?? 'No') === 'Sí';
                    $comedor   = ($opciones['comedor'] ?? 'No') === 'Sí';
                    $nino      = trim($ins['nino_nombre'] . ' ' . $ins['nino_apellidos']);
                    $concepto  = cuna_concepto($ins['campamento'], $ins['nino_nombre']);
                    $badge     = $campBadge[$ins['campamento']] ?? 'bg-gray-100 text-gray-700';
                    $pasoPago  = in_array($estado, ['pagada', 'confirmada'], true);
                    $pasoConf  = $estado === 'confirmada';
                ?>
                <article class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-6 sm:p-8">
                        <div class="flex flex-wrap items-start justify-between gap-3 mb-5">
                            <div>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold <?php echo $badge; ?>">
                                    <i class="bi bi-calendar2-heart"></i> <?php echo htmlspecialchars($ins['campamento']); ?>
                                </span>
                                <h2 class="text-2xl font-extrabold text-gray-800 mt-2"><?php echo htmlspecialchars($nino); ?></h2>
                                <p class="text-xs text-gray-400 mt-1">Solicitud del <?php echo date('d/m/Y H:i', strtotime($ins['fecha_registro'])); ?></p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-extrabold <?php echo $meta['badge']; ?>">
                                <i class="bi <?php echo $meta['icon']; ?>"></i> <?php echo $meta['label']; ?>
                            </span>
                        </div>

                        <?php if ($estado === 'anulada'): ?>
                        <div class="p-4 mb-6 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm font-bold flex items-center gap-2">
                            <i class="bi bi-x-circle-fill"></i> <?php echo $meta['desc']; ?>
                        </div>
                        <?php else: ?>
                        <!-- Progreso -->
                        <div class="flex items-center gap-1 mb-6">
                            <?php
                            $pasos = [
                                ['Solicitud', true, 'bi-file-earmark-check'],
                                ['Pago', $pasoPago, 'bi-credit-card'],
                                ['Confirmada', $pasoConf, 'bi-check2-circle'],
                            ];
                            foreach ($pasos as $i => [$label, $done, $icon]):
                            ?>
                            <div class="flex items-center flex-1 <?php echo $i < 2 ? '' : ''; ?>">
                                <div class="flex flex-col items-center gap-1 flex-shrink-0">
                                    <span class="w-9 h-9 rounded-full flex items-center justify-center text-sm <?php echo $done ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-400'; ?>">
                                        <i class="bi <?php echo $icon; ?>"></i>
                                    </span>
                                    <span class="text-[10px] sm:text-xs font-bold <?php echo $done ? 'text-primary-700' : 'text-gray-400'; ?>"><?php echo $label; ?></span>
                                </div>
                                <?php if ($i < 2): ?>
                                <span class="flex-1 h-1 mx-1 rounded-full <?php echo $done ? 'bg-primary-300' : 'bg-gray-100'; ?>"></span>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <p class="text-sm text-gray-500 mb-5"><?php echo $meta['desc']; ?></p>
                        <?php endif; ?>

                        <!-- Detalles -->
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-1 text-sm">
                            <div class="flex justify-between gap-3 py-2 border-b border-gray-50">
                                <dt class="text-gray-400">Semanas / días</dt>
                                <dd class="font-bold text-gray-700 text-right"><?php echo htmlspecialchars($semanas); ?></dd>
                            </div>
                            <div class="flex justify-between gap-3 py-2 border-b border-gray-50">
                                <dt class="text-gray-400">Servicios</dt>
                                <dd class="font-bold text-gray-700 text-right">
                                    <?php echo $matinal ? 'Matinal' : ''; ?><?php echo $matinal && $comedor ? ' · ' : ''; ?><?php echo $comedor ? 'Comedor' : ''; ?><?php echo (!$matinal && !$comedor) ? 'Ninguno' : ''; ?>
                                </dd>
                            </div>
                            <?php if (!empty($ins['observaciones'])): ?>
                            <div class="sm:col-span-2 flex justify-between gap-3 py-2 border-b border-gray-50">
                                <dt class="text-gray-400">Observaciones</dt>
                                <dd class="font-bold text-gray-700 text-right"><?php echo nl2br(htmlspecialchars($ins['observaciones'])); ?></dd>
                            </div>
                            <?php endif; ?>
                            <div class="flex justify-between gap-3 py-2 border-b border-gray-50">
                                <dt class="text-gray-400">Importe</dt>
                                <dd class="font-extrabold text-gray-800 text-right"><?php echo cuna_importe_fmt($importe); ?></dd>
                            </div>
                            <div class="flex justify-between gap-3 py-2 border-b border-gray-50">
                                <dt class="text-gray-400">Contacto</dt>
                                <dd class="font-bold text-gray-700 text-right truncate"><?php echo htmlspecialchars($ins['tutor_email']); ?></dd>
                            </div>
                        </dl>

                        <?php if (in_array($estado, ['pendiente', 'pagada'], true)): ?>
                        <div class="mt-6 rounded-2xl bg-primary-50 border border-primary-200/60 p-5">
                            <h3 class="font-extrabold text-primary-800 mb-3 flex items-center gap-2"><i class="bi bi-bank2"></i> Datos para el pago</h3>
                            <ul class="text-sm text-gray-600 space-y-1.5">
                                <li>Importe: <strong class="text-gray-800"><?php echo cuna_importe_fmt($importe); ?></strong></li>
                                <?php if (cuna_iban() !== ''): ?>
                                <li>IBAN: <strong class="font-mono text-gray-800"><?php echo htmlspecialchars(cuna_iban()); ?></strong></li>
                                <li>Titular: <strong class="text-gray-800"><?php echo htmlspecialchars(cuna_titular()); ?></strong></li>
                                <?php else: ?>
                                <li class="text-primary-700">Te enviaremos el IBAN por correo al confirmar la plaza.</li>
                                <?php endif; ?>
                                <li>Concepto: <strong class="text-gray-800"><?php echo htmlspecialchars($concepto); ?></strong></li>
                            </ul>
                            <p class="text-xs text-primary-700/80 mt-3">Cuando recibamos el pago, actualizaremos el estado. Si ya lo has hecho, no tienes que hacer nada más.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/../layouts/footer.php'; ?>
