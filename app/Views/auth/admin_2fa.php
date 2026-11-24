<!DOCTYPE html>
<html lang="es" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación en dos pasos | Granja Escuela Cuna</title>
    <link rel="stylesheet" href="<?php echo asset('assets/tailwind.css'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&family=Raleway:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo asset('assets/ui-enhancements.css'); ?>">
    <script src="<?php echo asset('assets/ui-enhancements.js'); ?>" defer></script>
    <style>
        body { font-family: 'Ubuntu', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Raleway', sans-serif; }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 relative tema-<?php echo cuna_tema(); ?>">

    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute w-[420px] h-[420px] rounded-full bg-primary-100/60 -top-32 -left-32 filter blur-3xl"></div>
        <div class="absolute w-[420px] h-[420px] rounded-full bg-secondary-100/50 -bottom-32 -right-32 filter blur-3xl"></div>
    </div>

    <div class="bg-white/95 backdrop-blur-md rounded-3xl p-7 sm:p-10 border border-gray-100 shadow-2xl max-w-md w-full z-10 relative my-8">

        <div class="text-center mb-6">
            <img src="img/logo-cuna.png" alt="Granja Escuela Cuna" class="h-14 w-auto mx-auto mb-4">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-primary-100 text-primary-600 text-2xl mb-3">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-primary-700">
                <?php echo $setup ? 'Activa la verificación en dos pasos' : 'Verificación en dos pasos'; ?>
            </h1>
            <p class="text-gray-500 text-sm mt-2">
                <?php if ($setup): ?>
                    Escanea el código con <strong>Google Authenticator</strong> y confirma con el código de 6 dígitos.
                <?php else: ?>
                    Introduce el código de 6 dígitos de tu aplicación de autenticación.
                <?php endif; ?>
            </p>
        </div>

        <?php if ($error): ?>
        <div class="p-4 mb-5 bg-red-50 border-l-4 border-red-500 rounded-2xl text-red-700 text-xs sm:text-sm font-bold flex items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill text-base"></i>
            <span><?php echo htmlspecialchars($error); ?></span>
        </div>
        <?php endif; ?>

        <?php if ($setup): ?>
            <div id="qrcode" class="flex justify-center my-4"></div>
            <div class="bg-gray-50 border border-gray-100 rounded-2xl p-3 text-center">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block mb-1">Clave manual</span>
                <code class="text-sm font-bold tracking-widest text-gray-800 break-all"><?php echo htmlspecialchars($secret); ?></code>
            </div>
            <p class="text-[11px] text-gray-400 mt-2 text-center">Si no puedes escanear el QR, introduce esta clave en tu app.</p>
        <?php endif; ?>

        <form method="POST" action="admin_2fa.php" class="space-y-4 mt-6">
            <?php echo csrf_field(); ?>
            <div>
                <label for="code" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Código de 6 dígitos</label>
                <input type="text" id="code" name="code" inputmode="numeric" autocomplete="one-time-code"
                       pattern="[0-9]{6}" maxlength="6" required autofocus
                       class="w-full rounded-2xl border-2 border-gray-200 py-3 text-center text-2xl tracking-[0.5em] font-extrabold focus:border-primary-500 focus:outline-none transition"
                       placeholder="000000">
            </div>
            <button type="submit" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-full bg-primary-500 text-white font-extrabold text-sm shadow-lg shadow-primary-500/25 hover:bg-primary-600 transition">
                <?php echo $setup ? 'Activar 2FA y entrar' : 'Verificar y entrar'; ?>
                <i class="bi bi-shield-check text-lg"></i>
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="login.php" class="inline-flex items-center gap-1 text-xs sm:text-sm font-semibold text-gray-500 hover:text-primary-600 transition">
                <i class="bi bi-arrow-left"></i> Volver al inicio de sesión
            </a>
        </div>
    </div>

    <?php if ($setup): ?>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        (function () {
            var el = document.getElementById('qrcode');
            if (!el || !window.QRCode) return;
            new QRCode(el, {
                text: <?php echo json_encode($qrUri); ?>,
                width: 190,
                height: 190,
                correctLevel: QRCode.CorrectLevel.M
            });
        })();
    </script>
    <?php endif; ?>

</body>

</html>
