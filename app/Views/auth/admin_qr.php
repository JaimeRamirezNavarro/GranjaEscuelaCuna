<?php
$qrUri = $qrUri ?? '';
$secret = $secret ?? '';
?>
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>QR de Authenticator | Granja Escuela Cuna</title>
    <link rel="stylesheet" href="<?php echo asset('assets/tailwind.css'); ?>">
    <link href="<?php echo asset('assets/fonts/fonts.css'); ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo asset('assets/vendor/bootstrap-icons/bootstrap-icons.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('assets/ui-enhancements.css'); ?>">
    <script src="<?php echo asset('assets/ui-enhancements.js'); ?>" defer></script>
    <style>
        body { font-family: 'Ubuntu', sans-serif; background-color: #f7f9fa; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Raleway', sans-serif; }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-3xl p-7 sm:p-10 border border-gray-100 shadow-2xl max-w-lg w-full my-8">

        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-primary-100 text-primary-600 text-2xl mb-3">
                <i class="bi bi-qr-code"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-primary-700">Authenticator del panel</h1>
            <p class="text-gray-500 text-sm mt-2">
                Escanea este código con <strong>Google Authenticator</strong> en el móvil de tu madre.
                Es el mismo 2FA que ya está activo; no se ha cambiado nada.
            </p>
        </div>

        <div id="qrcode" class="flex justify-center my-4"></div>

        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-3 text-center">
            <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block mb-1">Clave manual</span>
            <code class="text-sm font-bold tracking-widest text-gray-800 break-all"><?php echo htmlspecialchars($secret); ?></code>
        </div>

        <div class="mt-5 p-4 bg-amber-50 border-l-4 border-amber-400 rounded-r-2xl text-amber-800 text-xs leading-relaxed">
            <strong>Importante:</strong> no compartas esta clave ni el QR. Cualquiera que lo tenga puede generar
            los códigos de acceso al panel. Si algún día quieres quitar un móvil, basta con borrar la entrada
            en su aplicación de autenticación.
        </div>

        <a href="admin.php" class="mt-6 flex items-center justify-center gap-2 w-full py-3.5 rounded-full bg-primary-500 text-white font-extrabold text-sm shadow-lg shadow-primary-500/25 hover:bg-primary-600 transition">
            <i class="bi bi-arrow-left"></i> Volver al panel
        </a>
    </div>

    <script src="<?php echo asset('assets/vendor/qrcode.min.js'); ?>"></script>
    <script>
        (function () {
            var el = document.getElementById('qrcode');
            if (!el || !window.QRCode) return;
            new QRCode(el, {
                text: <?php echo json_encode($qrUri); ?>,
                width: 220,
                height: 220,
                correctLevel: QRCode.CorrectLevel.M
            });
        })();
    </script>

</body>

</html>
