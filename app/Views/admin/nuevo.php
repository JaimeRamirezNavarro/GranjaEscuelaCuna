<?php
$val = static function (string $key, string $default = '') use ($old): string {
    return htmlspecialchars((string) ($old[$key] ?? $default));
};
$chk = static function (string $key) use ($old): string {
    return isset($old[$key]) ? 'checked' : '';
};
$enviarCorreo = ($_SERVER['REQUEST_METHOD'] === 'POST') ? isset($old['enviar_correo']) : true;
$estadoSel = (string) ($old['estado'] ?? 'pendiente');
$importeVal = (string) ($old['importe'] ?? cuna_importe());
$edVal = (int) ($old['edicion'] ?? $ed);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir inscripción | Admin Cuna</title>
    <link rel="stylesheet" href="<?php echo asset('assets/tailwind.css'); ?>">
    <link href="<?php echo asset('assets/fonts/fonts.css'); ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo asset('assets/vendor/bootstrap-icons/bootstrap-icons.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('assets/ui-enhancements.css'); ?>">
    <script src="<?php echo asset('assets/ui-enhancements.js'); ?>" defer></script>
    <script defer src="<?php echo asset('assets/vendor/alpine.min.js'); ?>"></script>
    <style>
        body { font-family: 'Ubuntu', sans-serif; background-color: #f7f9fa; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Raleway', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="text-gray-800"
      x-data='{ camp: <?php echo htmlspecialchars(json_encode($camp), ENT_QUOTES); ?>, ed: <?php echo $edVal; ?>, eds: <?php echo htmlspecialchars(json_encode($edicionesActuales), ENT_QUOTES); ?> }'>

    <nav class="bg-primary-600 border-b-4 border-secondary shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-2">
                    <img src="img/logo_original.jpg" alt="Logo" class="h-12 w-12 rounded-full bg-white p-0.5">
                    <span class="font-fredoka text-xl font-bold text-white tracking-wide">Admin Panel Cuna</span>
                </div>
                <div class="flex items-center gap-3">
                    <a href="admin.php?camp=<?php echo urlencode($camp); ?>&ed=<?php echo (int) $ed; ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-white/50 text-white text-xs font-bold hover:bg-white/10 transition">
                        <i class="bi bi-arrow-left"></i> Volver al panel
                    </a>
                    <a href="logout.php" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-red-500 text-white text-xs font-extrabold shadow hover:bg-red-600 transition">
                        <i class="bi bi-power"></i> Salir
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="mb-6">
            <h1 class="text-3xl font-extrabold text-gray-800">Añadir inscripción manual</h1>
            <p class="text-gray-500 text-sm mt-1">Para altas por teléfono, correo o presencialmente. No hace falta que la familia tenga cuenta; si luego entra con este email, verá la inscripción.</p>
        </div>

        <?php if ($error !== ''): ?>
        <div class="p-4 mb-6 bg-red-50 border-l-4 border-red-500 rounded-2xl text-red-700 text-sm font-bold flex items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill text-lg"></i>
            <span><?php echo htmlspecialchars($error); ?></span>
        </div>
        <?php endif; ?>

        <form method="POST" action="admin_nuevo.php" class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-8">
            <?php echo csrf_field(); ?>

            <!-- Campamento y edición -->
            <section>
                <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Campamento</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-600 mb-1">Campamento</label>
                        <select name="campamento" x-model="camp" @change="ed = eds[camp]"
                                class="w-full rounded-2xl border-2 border-gray-200 px-4 py-3 text-sm focus:border-primary-500 focus:outline-none transition">
                            <option value="Verano">☀️ Verano</option>
                            <option value="Navidad">❄️ Navidad</option>
                            <option value="Easter">🐣 Easter</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-600 mb-1">Edición (año)</label>
                        <input type="number" name="edicion" x-model="ed" min="2000" max="2100" required
                               class="w-full rounded-2xl border-2 border-gray-200 px-4 py-3 text-sm focus:border-primary-500 focus:outline-none transition">
                        <p class="text-[11px] text-gray-400 mt-1">Al cambiar de campamento se pone la edición actual.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-600 mb-1">Estado</label>
                        <select name="estado" class="w-full rounded-2xl border-2 border-gray-200 px-4 py-3 text-sm focus:border-primary-500 focus:outline-none transition">
                            <?php foreach (['pendiente' => 'Pendiente de pago', 'pagada' => 'Pagada', 'confirmada' => 'Confirmada', 'anulada' => 'Anulada'] as $k => $label): ?>
                            <option value="<?php echo $k; ?>" <?php echo $estadoSel === $k ? 'selected' : ''; ?>><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-600 mb-1">Importe (€)</label>
                        <input type="number" name="importe" step="0.01" min="0" value="<?php echo htmlspecialchars($importeVal); ?>" required
                               class="w-full rounded-2xl border-2 border-gray-200 px-4 py-3 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                </div>
            </section>

            <!-- Tutor -->
            <section>
                <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Datos del tutor/a</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-600 mb-1">Nombre</label>
                        <input type="text" name="tutorNombre" value="<?php echo $val('tutorNombre'); ?>" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-600 mb-1">Apellidos</label>
                        <input type="text" name="tutorApellidos" value="<?php echo $val('tutorApellidos'); ?>" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-600 mb-1">DNI / NIE</label>
                        <input type="text" name="tutorDNI" value="<?php echo $val('tutorDNI'); ?>" required pattern="([0-9]{8}[A-Za-z]|[A-Za-z][0-9]{7}[A-Za-z0-9])" title="Ejemplo: 12345678A o X1234567L" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-600 mb-1">Teléfono</label>
                        <input type="tel" name="tutorTelefono" value="<?php echo $val('tutorTelefono'); ?>" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-bold text-gray-600 mb-1">Correo electrónico</label>
                        <input type="email" name="tutorEmail" value="<?php echo $val('tutorEmail'); ?>" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                </div>
            </section>

            <!-- Niño/a -->
            <section>
                <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Datos del niño/a</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-600 mb-1">Nombre</label>
                        <input type="text" name="ninoNombre" value="<?php echo $val('ninoNombre'); ?>" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-600 mb-1">Apellidos</label>
                        <input type="text" name="ninoApellidos" value="<?php echo $val('ninoApellidos'); ?>" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-bold text-gray-600 mb-1">Fecha de nacimiento</label>
                        <input type="date" name="ninoNacimiento" value="<?php echo $val('ninoNacimiento'); ?>" required class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-bold text-gray-600 mb-1">Alergias o indicaciones médicas</label>
                        <textarea name="alergias" rows="2" placeholder="Escribe 'Ninguna' si no tiene" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition"><?php echo $val('alergias'); ?></textarea>
                    </div>
                </div>
            </section>

            <!-- Asistencia según campamento -->
            <section>
                <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Asistencia</h2>

                <div x-show="camp === 'Navidad'" x-cloak>
                    <p class="text-sm text-gray-500 mb-3">Días del Campamento de Navidad.</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <?php foreach ([['nDia1','28 dic','S1-28'],['nDia2','29 dic','S1-29'],['nDia3','30 dic','S1-30'],['nDia4','31 dic','S1-31'],['nDia5','4 ene','S2-4'],['nDia6','5 ene','S2-5'],['nDia7','7 ene','S2-7'],['nDia8','8 ene','S2-8']] as [$name, $label, $value]): ?>
                        <label class="flex items-center gap-2 p-3 bg-white border-2 border-gray-200 rounded-xl cursor-pointer hover:border-primary-300 transition">
                            <input type="checkbox" name="<?php echo $name; ?>" value="<?php echo $value; ?>" <?php echo $chk($name); ?> class="h-4 w-4 rounded border-gray-300 text-primary-600">
                            <span class="text-sm font-bold text-gray-700"><?php echo $label; ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div x-show="camp === 'Verano'" x-cloak>
                    <p class="text-sm text-gray-500 mb-3">Semanas del Campamento de Verano.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <?php foreach ([
                            ['sem1','Semana 1 (23-26 Jun)'], ['sem2','Semana 2 (29 Jun-3 Jul)'],
                            ['sem3','Semana 3 (6-10 Jul)'], ['sem4','Semana 4 (13-17 Jul)'],
                            ['sem5','Semana 5 (20-24 Jul)'], ['sem6','Semana 6 (27-31 Jul)'],
                            ['sem7','Semana 7 (3-7 Ago)'], ['sem8','Semana 8 (24-28 Ago)'],
                        ] as [$name, $label]): ?>
                        <label class="flex items-center gap-2 p-3 bg-white border-2 border-gray-200 rounded-xl cursor-pointer hover:border-primary-300 transition">
                            <input type="checkbox" name="<?php echo $name; ?>" value="<?php echo htmlspecialchars($label); ?>" <?php echo $chk($name); ?> class="h-4 w-4 rounded border-gray-300 text-primary-600">
                            <span class="text-sm font-bold text-gray-700"><?php echo htmlspecialchars($label); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div x-show="camp === 'Easter'" x-cloak>
                    <p class="text-sm text-gray-500 mb-3">Días del Campamento de Easter.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <?php foreach ([['eDia1','Lunes Santo'],['eDia2','Martes Santo'],['eDia3','Miércoles Santo'],['eMes','Tres Días Completos']] as [$name, $label]): ?>
                        <label class="flex items-center gap-2 p-3 bg-white border-2 border-gray-200 rounded-xl cursor-pointer hover:border-primary-300 transition">
                            <input type="checkbox" name="<?php echo $name; ?>" value="<?php echo htmlspecialchars($label); ?>" <?php echo $chk($name); ?> class="h-4 w-4 rounded border-gray-300 text-primary-600">
                            <span class="text-sm font-bold text-gray-700"><?php echo htmlspecialchars($label); ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label x-show="camp !== 'Navidad'" x-cloak class="flex items-center gap-2 p-3 bg-white border-2 border-gray-200 rounded-xl cursor-pointer hover:border-primary-300 transition">
                        <input type="checkbox" name="matinal" value="Si" <?php echo $chk('matinal'); ?> class="h-4 w-4 rounded border-gray-300 text-primary-600">
                        <span class="text-sm font-bold text-gray-700">Aula matinal</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 bg-white border-2 border-gray-200 rounded-xl cursor-pointer hover:border-primary-300 transition">
                        <input type="checkbox" name="comedor" value="Si" <?php echo $chk('comedor'); ?> class="h-4 w-4 rounded border-gray-300 text-primary-600">
                        <span class="text-sm font-bold text-gray-700">Comedor</span>
                    </label>
                </div>
            </section>

            <!-- Observaciones y permisos -->
            <section>
                <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Otros datos</h2>
                <label class="block text-sm font-bold text-gray-600 mb-1">Observaciones</label>
                <textarea name="observaciones" rows="3" maxlength="1000" class="w-full rounded-2xl border-2 border-gray-200 p-3 text-sm focus:border-primary-500 focus:outline-none transition" placeholder="Días sueltos, horarios, recogida..."><?php echo $val('observaciones'); ?></textarea>

                <div class="mt-4 space-y-3">
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="autorizaImagen" <?php echo $chk('autorizaImagen'); ?> class="h-4 w-4 rounded border-gray-300 text-primary-600">
                        Autoriza el uso de imágenes
                    </label>
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="enviar_correo" value="1" <?php echo $enviarCorreo ? 'checked' : ''; ?> class="h-4 w-4 rounded border-gray-300 text-primary-600">
                        Enviar correo con las instrucciones de pago al tutor
                    </label>
                    <p class="text-[11px] text-gray-400">El correo sale como <strong>cuna@granjaescuela.com</strong> y deja copia oculta en ese mismo buzón.</p>
                </div>
            </section>

            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-2 border-t border-gray-100">
                <a href="admin.php?camp=<?php echo urlencode($camp); ?>&ed=<?php echo (int) $ed; ?>" class="px-6 py-3 rounded-full bg-gray-100 text-gray-600 font-bold text-sm text-center hover:bg-gray-200 transition">Cancelar</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-8 py-3 rounded-full bg-primary-600 text-white font-extrabold text-sm shadow-md hover:bg-primary-700 transition">
                    <i class="bi bi-person-plus-fill"></i> Guardar inscripción
                </button>
            </div>
        </form>
    </main>

</body>

</html>
