<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Granja Escuela Cuna</title>
    
    <!-- Tailwind CSS (compilado) -->
    <link rel="stylesheet" href="<?php echo asset('assets/tailwind.css'); ?>">

    <!-- Google Fonts -->
    <link href="<?php echo asset('assets/fonts/fonts.css'); ?>" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="<?php echo asset('assets/vendor/bootstrap-icons/bootstrap-icons.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('assets/ui-enhancements.css'); ?>">
    <script src="<?php echo asset('assets/ui-enhancements.js'); ?>" defer></script>
    
    <!-- Alpine.js -->
    <script defer src="<?php echo asset('assets/vendor/alpine.min.js'); ?>"></script>

    <style>
        body {
            font-family: 'Ubuntu', sans-serif;
            background-color: #f7f9fa;
        }
        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Raleway', sans-serif;
        }
    </style>
</head>

<body class="text-gray-800" x-data="{ deleteModal: false, deleteId: null, deleteName: '', clearModal: false, passwordModal: false }">

    <!-- Barra de navegación del Administrador -->
    <nav class="bg-primary-600 border-b-4 border-secondary shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-2">
                    <img src="img/logo_original.jpg" alt="Logo" class="h-12 w-12 rounded-full bg-white p-0.5">
                    <span class="font-fredoka text-xl font-bold text-white tracking-wide">Admin Panel Cuna</span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-primary-100 font-semibold text-sm hidden sm:inline-block">Sesión: <strong class="text-white"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong></span>
                    <a href="index.php" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-white/50 text-white text-xs font-bold hover:bg-white/10 transition">
                        Ver Web <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                    <button type="button" @click="passwordModal = true" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-white/50 text-white text-xs font-bold hover:bg-white/10 transition">
                        <i class="bi bi-key"></i> Contraseña
                    </button>
                    <form method="post" action="admin_2fa_qr.php" class="inline-flex">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-white/50 text-white text-xs font-bold hover:bg-white/10 transition">
                            <i class="bi bi-qr-code"></i> QR Authenticator
                        </button>
                    </form>
                    <a href="logout.php" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-red-500 text-white text-xs font-extrabold shadow hover:bg-red-600 transition">
                        <i class="bi bi-power"></i> Salir
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Notificaciones -->
        <?php if (isset($_SESSION['msg'])): ?>
            <div class="p-4 mb-6 bg-green-50 border-l-4 border-green-500 rounded-2xl text-green-700 text-sm font-bold flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="bi bi-check-circle-fill text-lg"></i>
                    <span><?php echo htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg']); ?></span>
                </div>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="p-4 mb-6 bg-red-50 border-l-4 border-red-500 rounded-2xl text-red-700 text-sm font-bold flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill text-lg"></i>
                    <span><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></span>
                </div>
            </div>
        <?php endif; ?>

        <?php
        $campLabels = ['Verano' => '☀️ Verano', 'Navidad' => '❄️ Navidad', 'Easter' => '🐣 Easter'];
        $scopeCamp = $camp_filter !== '' ? ($campLabels[$camp_filter] ?? $camp_filter) : 'Todos los campamentos';
        $scopeEd = $ed_filter !== '' ? (string) $ed_filter : 'todas las ediciones';
        $scopeName = $scopeCamp . ($ed_filter !== '' ? ' ' . $ed_filter : '');
        $clearLabel = $camp_filter !== ''
            ? 'Vaciar ' . $camp_filter . ($ed_filter !== '' ? ' ' . $ed_filter : ' (todas)')
            : 'Vaciar todo';
        ?>

        <!-- Contexto: campaña y edición -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 mb-8">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Estás viendo</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-1">
                        <?php echo $scopeCamp; ?>
                        <span class="text-primary-600"><?php echo $ed_filter !== '' ? $ed_filter : ''; ?></span>
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        <?php echo $ed_filter !== '' ? 'Inscripciones de la edición ' . htmlspecialchars((string) $ed_filter) . '.' : 'Todas las ediciones de este campamento.'; ?>
                        La edición actual es <strong class="text-gray-600"><?php echo htmlspecialchars($activa['campamento'] . ' ' . $activa['anio']); ?></strong>.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="admin.php" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary-50 text-primary-700 text-xs font-bold hover:bg-primary-100 transition">
                        <i class="bi bi-calendar-check"></i> Edición actual
                    </a>
                    <a href="admin.php?all=1" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gray-100 text-gray-600 text-xs font-bold hover:bg-gray-200 transition">
                        <i class="bi bi-collection"></i> Ver todo el histórico
                    </a>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 mt-6 pt-5 border-t border-gray-100">
                <div class="flex flex-wrap gap-2">
                    <a href="admin.php?all=1" class="px-4 py-2 rounded-full text-sm font-bold transition <?php echo $camp_filter === '' ? 'bg-primary-600 text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'; ?>">Todos</a>
                    <?php foreach (['Verano', 'Navidad', 'Easter'] as $c): ?>
                    <a href="admin.php?camp=<?php echo urlencode($c); ?>" class="px-4 py-2 rounded-full text-sm font-bold transition <?php echo $camp_filter === $c ? 'bg-primary-600 text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'; ?>">
                        <?php echo $campLabels[$c]; ?>
                    </a>
                    <?php endforeach; ?>
                </div>

                <span class="hidden sm:block h-6 w-px bg-gray-200"></span>

                <form method="get" action="admin.php" class="flex items-center gap-2">
                    <input type="hidden" name="camp" value="<?php echo htmlspecialchars($camp_filter); ?>">
                    <label for="ed" class="text-xs font-bold text-gray-500 uppercase tracking-wider">Año</label>
                    <select id="ed" name="ed" onchange="this.form.submit()" class="rounded-full border-2 border-gray-200 px-3 py-1.5 text-sm font-bold text-gray-700 focus:border-primary-500 focus:outline-none transition">
                        <option value="" <?php echo $ed_filter === '' ? 'selected' : ''; ?>>Todas</option>
                        <?php foreach ($ediciones as $e): ?>
                        <option value="<?php echo (int) $e; ?>" <?php echo (string) $ed_filter === (string) $e ? 'selected' : ''; ?>><?php echo (int) $e; ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>

        <!-- Tarjetas de la edición seleccionada -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
            <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm">
                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Inscripciones</span>
                <span class="block text-3xl font-extrabold text-primary-600 mt-1"><?php echo (int) $stats['total']; ?></span>
                <?php if ((int) $stats['anulada'] > 0): ?>
                <span class="block text-[11px] text-gray-400 mt-1"><?php echo (int) $stats['anulada']; ?> anuladas</span>
                <?php endif; ?>
            </div>
            <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm">
                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Pendientes</span>
                <span class="block text-3xl font-extrabold text-amber-600 mt-1"><?php echo (int) $stats['pendiente']; ?></span>
                <span class="block text-[11px] text-gray-400 mt-1">de pago</span>
            </div>
            <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm">
                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Pagadas</span>
                <span class="block text-3xl font-extrabold text-sky-600 mt-1"><?php echo (int) $stats['pagada']; ?></span>
                <span class="block text-[11px] text-gray-400 mt-1">por confirmar</span>
            </div>
            <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm">
                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Confirmadas</span>
                <span class="block text-3xl font-extrabold text-green-600 mt-1"><?php echo (int) $stats['confirmada']; ?></span>
                <span class="block text-[11px] text-gray-400 mt-1">plaza asegurada</span>
            </div>
        </div>

        <?php if (!empty($resumen_ediciones)): ?>
        <!-- Resumen por edición -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 mb-8">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider">Ediciones con inscripciones</h3>
                <span class="text-xs text-gray-400">Pulsa una para filtrar</span>
            </div>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($resumen_ediciones as $r):
                    $isActive = $camp_filter === $r['campamento'] && (string) $ed_filter === (string) $r['edicion'];
                ?>
                <a href="admin.php?camp=<?php echo urlencode($r['campamento']); ?>&ed=<?php echo (int) $r['edicion']; ?>"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl border-2 text-sm font-bold transition <?php echo $isActive ? 'border-primary-500 bg-primary-50 text-primary-800' : 'border-gray-200 bg-white text-gray-600 hover:border-primary-300'; ?>">
                    <?php echo $campLabels[$r['campamento']] ?? htmlspecialchars($r['campamento']); ?>
                    <?php echo (int) $r['edicion']; ?>
                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-xs font-extrabold text-gray-700"><?php echo (int) $r['total']; ?></span>
                    <?php if ((int) $r['pendiente'] > 0): ?>
                    <span class="text-[11px] font-bold text-amber-600"><?php echo (int) $r['pendiente']; ?> pend.</span>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Bloque de la Tabla -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-8">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Inscripciones</h2>
                    <p class="text-gray-400 text-xs mt-1"><?php echo htmlspecialchars($scopeName); ?> · <?php echo $total_filtrado; ?> encontradas</p>
                </div>
                
                <div class="flex flex-wrap gap-3">
                    <a href="admin_nuevo.php?camp=<?php echo urlencode($camp_filter); ?>&ed=<?php echo urlencode((string) $ed_filter); ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-primary-600 text-white font-extrabold text-sm shadow-md hover:bg-primary-700 transition">
                        <i class="bi bi-person-plus-fill text-lg"></i> Añadir niño
                    </a>
                    <a href="exportar.php?q=<?php echo urlencode($search); ?>&camp=<?php echo urlencode($camp_filter); ?>&ed=<?php echo urlencode((string) $ed_filter); ?>&from=<?php echo urlencode($from); ?>&to=<?php echo urlencode($to); ?>&estado=<?php echo urlencode($estado_filter); ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-primary-500 text-white font-extrabold text-sm shadow-md hover:bg-primary-600 hover:scale-[1.01] active:scale-95 transition">
                        <i class="bi bi-file-earmark-excel-fill text-lg"></i> Descargar Excel (.xlsx)
                    </a>
                    <button type="button" @click="clearModal = true" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-red-50 text-red-600 font-extrabold text-sm border border-red-200 hover:bg-red-100 hover:text-red-700 transition">
                        <i class="bi bi-trash3-fill"></i> <?php echo htmlspecialchars($clearLabel); ?>
                    </button>
                </div>
            </div>

            <!-- Filtros de Búsqueda -->
            <form method="GET" action="admin.php" class="space-y-4 mb-8">
                <input type="hidden" name="camp" value="<?php echo htmlspecialchars($camp_filter); ?>">
                <input type="hidden" name="ed" value="<?php echo htmlspecialchars((string) $ed_filter); ?>">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-9">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center ps-4 text-gray-400">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" class="w-full rounded-full border-2 border-gray-200 ps-10 pe-4 py-2.5 text-sm focus:border-primary-500 focus:outline-none transition" placeholder="Buscar por Nombre, DNI, Teléfono, Email...">
                        </div>
                    </div>
                    <div class="md:col-span-3">
                        <button type="submit" class="w-full py-2.5 rounded-full bg-gray-800 text-white font-bold text-sm hover:bg-gray-700 transition">
                            Filtrar
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-gray-500 mb-1">Desde</label>
                        <input type="date" name="from" value="<?php echo htmlspecialchars($from); ?>" class="w-full rounded-full border-2 border-gray-200 px-4 py-2 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-gray-500 mb-1">Hasta</label>
                        <input type="date" name="to" value="<?php echo htmlspecialchars($to); ?>" class="w-full rounded-full border-2 border-gray-200 px-4 py-2 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-gray-500 mb-1">Estado</label>
                        <select name="estado" class="w-full rounded-full border-2 border-gray-200 px-4 py-2 text-sm focus:border-primary-500 focus:outline-none transition">
                            <option value="">Todos los estados</option>
                            <option value="pendiente" <?php echo $estado_filter === 'pendiente' ? 'selected' : ''; ?>>Pendiente de pago</option>
                            <option value="pagada" <?php echo $estado_filter === 'pagada' ? 'selected' : ''; ?>>Pagada</option>
                            <option value="confirmada" <?php echo $estado_filter === 'confirmada' ? 'selected' : ''; ?>>Confirmada</option>
                            <option value="anulada" <?php echo $estado_filter === 'anulada' ? 'selected' : ''; ?>>Anulada</option>
                        </select>
                    </div>
                    <div class="sm:col-span-5 text-right">
                        <a href="admin.php?camp=<?php echo urlencode($camp_filter); ?>&ed=<?php echo urlencode((string) $ed_filter); ?>" class="text-sm font-bold text-gray-400 hover:text-primary-600 transition">Quitar búsqueda/estado</a>
                    </div>
                </div>
            </form>

            <!-- Tabla de datos responsiva -->
            <div class="overflow-x-auto rounded-2xl border border-gray-100">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs">Campamento</th>
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs">Participante (Niño/a)</th>
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs">Tutor / Contacto</th>
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs">Semanas / Opciones</th>
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs">Alergias</th>
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs">Fotos</th>
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs">Fecha</th>
                            <th class="px-6 py-4 font-bold text-gray-500 uppercase tracking-wider text-xs">Estado</th>
                            <th class="px-6 py-4 font-bold text-center text-gray-500 uppercase tracking-wider text-xs">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        <?php if (count($inscripciones) > 0): ?>
                            <?php foreach ($inscripciones as $row): 
                                $opciones = json_decode($row['opciones'], true);
                                $semanas_str = '';
                                if ($opciones && isset($opciones['semanas'])) {
                                    $semanas_str = cuna_resumen_dias($opciones['semanas']);
                                }
                                $matinal = ($opciones && isset($opciones['matinal']) && $opciones['matinal'] === 'Sí');
                                $comedor = ($opciones && isset($opciones['comedor']) && $opciones['comedor'] === 'Sí');
                                
                                // Color del campamento badge
                                $badge_class = 'bg-gray-100 text-gray-700';
                                if (strtolower($row['campamento']) === 'verano') $badge_class = 'bg-amber-100 text-amber-700';
                                if (strtolower($row['campamento']) === 'navidad') $badge_class = 'bg-sky-100 text-sky-700';
                                if (strtolower($row['campamento']) === 'easter') $badge_class = 'bg-green-100 text-green-700';
                            ?>
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold <?php echo $badge_class; ?>">
                                            <?php echo htmlspecialchars($row['campamento']); ?>
                                        </span>
                                        <div class="text-[11px] text-gray-400 font-bold mt-1">Ed. <?php echo (int) ($row['edicion'] ?? 0); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-bold text-gray-900"><?php echo htmlspecialchars($row['nino_nombre'] . ' ' . $row['nino_apellidos']); ?></div>
                                        <div class="text-xs text-gray-400">Nacimiento: <?php echo date('d/m/Y', strtotime($row['nino_nacimiento'])); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-bold text-gray-900"><?php echo htmlspecialchars($row['tutor_nombre'] . ' ' . $row['tutor_apellidos']); ?></div>
                                        <div class="text-xs text-gray-400 space-y-0.5 mt-1">
                                            <div class="flex items-center gap-1"><i class="bi bi-card-text"></i> <?php echo htmlspecialchars($row['tutor_dni']); ?></div>
                                            <div class="flex items-center gap-1"><i class="bi bi-telephone-fill"></i> <?php echo htmlspecialchars($row['tutor_telefono']); ?></div>
                                            <div class="flex items-center gap-1"><i class="bi bi-envelope-fill"></i> <?php echo htmlspecialchars($row['tutor_email']); ?></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 max-w-xs">
                                        <div class="text-xs text-secondary-600 font-bold mb-1 truncate" title="<?php echo htmlspecialchars($semanas_str); ?>">
                                            <?php echo htmlspecialchars($semanas_str); ?>
                                        </div>
                                        <div class="flex flex-wrap gap-1">
                                            <?php if ($matinal): ?><span class="inline-block px-2 py-0.5 rounded bg-yellow-100 text-yellow-800 text-[10px] font-bold">Matinal</span><?php endif; ?>
                                            <?php if ($comedor): ?><span class="inline-block px-2 py-0.5 rounded bg-red-100 text-red-800 text-[10px] font-bold">Comedor</span><?php endif; ?>
                                        </div>
                                        <?php if (!empty($row['observaciones'])): ?>
                                        <div class="mt-1.5 text-[11px] text-gray-600 italic flex items-start gap-1" title="<?php echo htmlspecialchars($row['observaciones']); ?>">
                                            <i class="bi bi-chat-left-text mt-0.5 flex-shrink-0"></i>
                                            <span><?php echo htmlspecialchars(mb_strimwidth($row['observaciones'], 0, 100, '…')); ?></span>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if (strtolower($row['alergias']) !== 'ninguna' && trim($row['alergias']) !== ''): ?>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-50 text-red-700 text-xs font-bold border border-red-100">
                                                <i class="bi bi-exclamation-triangle-fill"></i> <?php echo htmlspecialchars($row['alergias']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-gray-400 text-xs">Ninguna</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if ($row['autoriza_imagen'] === null): ?>
                                            <span class="text-gray-400 text-xs" title="No registrado (inscripción anterior al campo)">—</span>
                                        <?php elseif ((int) $row['autoriza_imagen'] === 1): ?>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-green-50 text-green-700 text-xs font-bold border border-green-100" title="Autoriza el uso de imágenes">
                                                <i class="bi bi-camera-fill"></i> Sí
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-gray-100 text-gray-500 text-xs font-bold" title="No autoriza el uso de imágenes">
                                                <i class="bi bi-camera-video-off-fill"></i> No
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-gray-400">
                                        <?php echo date('d/m/Y H:i', strtotime($row['fecha_registro'])); ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php
                                            $estado_actual = $row['estado'] ?? 'pendiente';
                                            $estado_badge = [
                                                'pendiente' => 'bg-amber-100 text-amber-700',
                                                'pagada' => 'bg-sky-100 text-sky-700',
                                                'confirmada' => 'bg-green-100 text-green-700',
                                                'anulada' => 'bg-red-100 text-red-700',
                                            ];
                                            $badge = $estado_badge[$estado_actual] ?? 'bg-gray-100 text-gray-700';
                                        ?>
                                        <form method="post" action="admin.php<?php echo $page > 1 ? '?page=' . $page : ''; ?>" class="inline-flex items-center gap-2">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="action" value="set_estado">
                                            <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold <?php echo $badge; ?>"><?php echo htmlspecialchars($estado_actual); ?></span>
                                            <select name="estado" onchange="this.form.submit()" class="rounded-full border-2 border-gray-200 px-2 py-1 text-xs focus:border-primary-500 focus:outline-none transition">
                                                <option value="pendiente" <?php echo $estado_actual === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                                <option value="pagada" <?php echo $estado_actual === 'pagada' ? 'selected' : ''; ?>>Pagada</option>
                                                <option value="confirmada" <?php echo $estado_actual === 'confirmada' ? 'selected' : ''; ?>>Confirmada</option>
                                                <option value="anulada" <?php echo $estado_actual === 'anulada' ? 'selected' : ''; ?>>Anulada</option>
                                            </select>
                                        </form>
                                        <div class="text-[11px] text-gray-400 mt-1"><?php echo cuna_importe_fmt((float) ($row['importe'] ?? cuna_importe())); ?></div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <button type="button"
                                                data-name="<?php echo htmlspecialchars($row['nino_nombre'] . ' ' . $row['nino_apellidos'], ENT_QUOTES); ?>"
                                                @click="deleteId = <?php echo (int) $row['id']; ?>; deleteName = $el.dataset.name; deleteModal = true"
                                                class="inline-flex items-center justify-center p-2 rounded-full text-red-500 hover:bg-red-50 hover:text-red-700 transition">
                                            <i class="bi bi-trash-fill text-lg"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-16 text-gray-400 font-bold">
                                    <i class="bi bi-inbox text-5xl block mb-3 text-gray-300"></i>
                                    No hay inscripciones para <?php echo htmlspecialchars($scopeName); ?>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-6">
                <p class="text-xs text-gray-400">Mostrando <?php echo count($inscripciones); ?> de <?php echo $total_filtrado; ?> inscripciones</p>
                <?php if ($total_pages > 1): ?>
                <div class="flex items-center gap-1">
                    <?php
                    // camp/ed se incluyen siempre (aunque estén vacíos = "todos"),
                    // para que la paginación no vuelva a la edición activa.
                    $base = ['camp' => $camp_filter, 'ed' => (string) $ed_filter];
                    foreach (['q' => $search, 'from' => $from, 'to' => $to, 'estado' => $estado_filter] as $k => $v) {
                        if ($v !== '') {
                            $base[$k] = $v;
                        }
                    }
                    $link = fn(int $p): string => 'admin.php?' . http_build_query($base + ['page' => $p]);
                    ?>
                    <a href="<?php echo htmlspecialchars($link(max(1, $page - 1))); ?>" class="px-3 py-2 rounded-full text-sm font-bold <?php echo $page <= 1 ? 'text-gray-300 pointer-events-none' : 'text-primary-600 hover:bg-primary-50'; ?>"><i class="bi bi-chevron-left"></i></a>
                    <span class="px-3 py-2 text-sm font-bold text-gray-600">Página <?php echo $page; ?> de <?php echo $total_pages; ?></span>
                    <a href="<?php echo htmlspecialchars($link(min($total_pages, $page + 1))); ?>" class="px-3 py-2 rounded-full text-sm font-bold <?php echo $page >= $total_pages ? 'text-gray-300 pointer-events-none' : 'text-primary-600 hover:bg-primary-50'; ?>"><i class="bi bi-chevron-right"></i></a>
                </div>
                <?php endif; ?>
            </div>

        </div>

    </div>

    <!-- Modal de confirmación para eliminar -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm" x-show="deleteModal" x-transition style="display: none;">
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full border border-gray-100 shadow-2xl text-center" @click.away="deleteModal = false">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 text-red-500 text-3xl mb-4 shadow-inner">
                <i class="bi bi-exclamation-circle-fill"></i>
            </div>
            <h4 class="font-fredoka text-2xl text-red-600 font-bold mb-3">¿Eliminar Inscripción?</h4>
            <p class="text-gray-500 text-sm leading-relaxed mb-6">
                ¿Estás seguro de que deseas eliminar permanentemente la inscripción de <strong x-text="deleteName" class="text-gray-800"></strong>? Esta acción no se puede deshacer.
            </p>
            <div class="flex justify-center gap-3">
                <button type="button" @click="deleteModal = false" class="px-6 py-2.5 rounded-full bg-gray-100 text-gray-500 font-bold hover:bg-gray-200 transition">
                    Cancelar
                </button>
                <form method="post" action="admin.php" class="inline">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" :value="deleteId">
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-red-500 text-white font-bold hover:bg-red-600 transition">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de confirmación para vaciar campamento/todo -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm" x-show="clearModal" x-transition style="display: none;">
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full border border-gray-100 shadow-2xl text-center" @click.away="clearModal = false">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 text-red-500 text-3xl mb-4 shadow-inner">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <h4 class="font-fredoka text-2xl text-red-600 font-bold mb-3">¿Vaciar inscripciones?</h4>
            <p class="text-gray-500 text-sm leading-relaxed mb-6 text-center">
                ¿Estás seguro de que deseas eliminar permanentemente
                <strong><?php echo htmlspecialchars($scopeName); ?></strong>?
                <br><br>
                <span class="text-red-500 font-bold text-xs uppercase"><i class="bi bi-exclamation-octagon-fill"></i> Esta acción es irreversible y borrará todos los registros correspondientes.</span>
            </p>
            <div class="flex justify-center gap-3">
                <button type="button" @click="clearModal = false" class="px-6 py-2.5 rounded-full bg-gray-100 text-gray-500 font-bold hover:bg-gray-200 transition">
                    Cancelar
                </button>
                <form method="post" action="admin.php" class="inline">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="clear_camp">
                    <input type="hidden" name="camp" value="<?php echo htmlspecialchars($camp_filter); ?>">
                    <input type="hidden" name="ed" value="<?php echo htmlspecialchars((string) $ed_filter); ?>">
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-red-600 text-white font-bold hover:bg-red-700 shadow-md transition">
                        Sí, vaciar datos
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para cambiar contraseña -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm" x-show="passwordModal" x-transition style="display: none;">
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full border border-gray-100 shadow-2xl" @click.away="passwordModal = false">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary-100 text-primary-500 text-3xl mb-4 shadow-inner">
                <i class="bi bi-key-fill"></i>
            </div>
            <h4 class="font-fredoka text-2xl text-primary-600 font-bold mb-3">Cambiar contraseña</h4>
            <form method="post" action="admin.php" class="space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="change_password">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Contraseña actual</label>
                    <input type="password" name="current_password" required autocomplete="current-password" class="w-full rounded-2xl border-2 border-gray-200 px-4 py-2.5 text-sm focus:border-primary-500 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Nueva contraseña (mín. 8 caracteres)</label>
                    <input type="password" name="new_password" required minlength="8" autocomplete="new-password" class="w-full rounded-2xl border-2 border-gray-200 px-4 py-2.5 text-sm focus:border-primary-500 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Confirmar nueva contraseña</label>
                    <input type="password" name="confirm_password" required minlength="8" autocomplete="new-password" class="w-full rounded-2xl border-2 border-gray-200 px-4 py-2.5 text-sm focus:border-primary-500 focus:outline-none transition">
                </div>
                <div class="flex justify-center gap-3 pt-2">
                    <button type="button" @click="passwordModal = false" class="px-6 py-2.5 rounded-full bg-gray-100 text-gray-500 font-bold hover:bg-gray-200 transition">
                        Cancelar
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-primary-500 text-white font-bold hover:bg-primary-600 transition">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>
