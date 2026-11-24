<!DOCTYPE html>
<html lang="es" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi cuenta | Granja Escuela Cuna</title>
    <link rel="stylesheet" href="<?php echo asset('assets/tailwind.css'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&family=Raleway:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo asset('assets/ui-enhancements.css'); ?>">
    <script src="<?php echo asset('assets/ui-enhancements.js'); ?>" defer></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Ubuntu', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Raleway', sans-serif; }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 relative tema-<?php echo cuna_tema(); ?>" x-data="{ tab: '<?php echo $tab; ?>' }">

    <!-- Decoraciones -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute w-[420px] h-[420px] rounded-full bg-primary-100/60 -top-32 -left-32 filter blur-3xl"></div>
        <div class="absolute w-[420px] h-[420px] rounded-full bg-secondary-100/50 -bottom-32 -right-32 filter blur-3xl"></div>
    </div>

    <div class="bg-white/95 backdrop-blur-md rounded-3xl p-7 sm:p-10 border border-gray-100 shadow-2xl max-w-md w-full z-10 relative my-8">

        <div class="text-center mb-7">
            <img src="img/logo-cuna.png" alt="Granja Escuela Cuna" class="h-14 w-auto mx-auto mb-4">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-primary-700">Mi cuenta</h1>
            <p class="text-gray-400 text-xs sm:text-sm font-semibold mt-1">Inicia sesión para inscribir a tu hijo/a</p>
        </div>

        <?php if ($error): ?>
        <div class="p-4 mb-5 bg-red-50 border-l-4 border-red-500 rounded-2xl text-red-700 text-xs sm:text-sm font-bold flex items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill text-base"></i>
            <span><?php echo htmlspecialchars($error); ?></span>
        </div>
        <?php endif; ?>

        <?php if ($padre): ?>
            <!-- Ya ha iniciado sesión -->
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary-100 text-primary-600 text-3xl mb-4">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <h2 class="text-xl font-extrabold text-gray-800 mb-1">Hola, <?php echo htmlspecialchars($padre['nombre']); ?></h2>
                <p class="text-gray-500 text-sm mb-6"><?php echo htmlspecialchars($padre['email']); ?></p>
                <div class="space-y-3">
                    <a href="mis-inscripciones.php" class="flex items-center justify-center gap-2 w-full py-3 rounded-full bg-primary-500 text-white font-extrabold text-sm shadow-md hover:bg-primary-600 transition">
                        <i class="bi bi-clipboard2-check"></i> Mis inscripciones
                    </a>
                    <a href="index.php#estaciones" class="flex items-center justify-center gap-2 w-full py-3 rounded-full bg-secondary text-white font-extrabold text-sm shadow-md hover:bg-secondary-600 transition">
                        <i class="bi bi-calendar2-heart"></i> Ver campamentos
                    </a>
                    <a href="logout_padre.php" class="flex items-center justify-center gap-2 w-full py-3 rounded-full bg-gray-100 text-gray-600 font-bold text-sm hover:bg-gray-200 transition">
                        <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Botones sociales -->
            <div class="space-y-3">
                <a href="oauth.php?provider=google&redirect=<?php echo urlencode($redirect); ?>"
                   class="flex items-center justify-center gap-3 w-full py-3 rounded-full border-2 border-gray-200 bg-white font-extrabold text-sm text-gray-700 hover:border-primary-300 hover:bg-primary-50/40 transition">
                    <svg class="h-5 w-5" viewBox="0 0 48 48" aria-hidden="true">
                        <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.1 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.3-.4-3.5z"/>
                        <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.1 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
                        <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.3 0-9.7-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/>
                        <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.1-4.1 5.5l6.2 5.2C36.9 35.9 44 31 44 24c0-1.3-.1-2.3-.4-3.5z"/>
                    </svg>
                    Continuar con Google
                </a>
                <a href="oauth.php?provider=facebook&redirect=<?php echo urlencode($redirect); ?>"
                   class="flex items-center justify-center gap-3 w-full py-3 rounded-full border-2 border-gray-200 bg-white font-extrabold text-sm text-gray-700 hover:border-[#1877F2]/40 hover:bg-[#1877F2]/5 transition">
                    <i class="bi bi-facebook text-[#1877F2] text-lg"></i>
                    Continuar con Facebook
                </a>
            </div>

            <div class="flex items-center gap-3 my-6 text-gray-300">
                <span class="flex-1 h-px bg-gray-200"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-gray-400">o con tu email</span>
                <span class="flex-1 h-px bg-gray-200"></span>
            </div>

            <!-- Pestañas -->
            <div class="grid grid-cols-2 gap-1 p-1 bg-gray-100 rounded-full mb-6">
                <button type="button" @click="tab = 'login'" :class="tab === 'login' ? 'bg-white shadow text-primary-700' : 'text-gray-500'" class="py-2 rounded-full text-sm font-extrabold transition">
                    Entrar
                </button>
                <button type="button" @click="tab = 'register'" :class="tab === 'register' ? 'bg-white shadow text-primary-700' : 'text-gray-500'" class="py-2 rounded-full text-sm font-extrabold transition">
                    Crear cuenta
                </button>
            </div>

            <!-- Login -->
            <form method="POST" action="cuenta.php?redirect=<?php echo urlencode($redirect); ?>" x-show="tab === 'login'" class="space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="login">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Email</label>
                    <input type="email" name="email" required autocomplete="email" class="w-full rounded-2xl border-2 border-gray-200 px-4 py-3 text-sm focus:border-primary-500 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Contraseña</label>
                    <input type="password" name="password" required autocomplete="current-password" class="w-full rounded-2xl border-2 border-gray-200 px-4 py-3 text-sm focus:border-primary-500 focus:outline-none transition">
                </div>
                <button type="submit" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-full bg-primary-500 text-white font-extrabold text-sm shadow-lg shadow-primary-500/25 hover:bg-primary-600 transition">
                    Entrar <i class="bi bi-box-arrow-in-right text-lg"></i>
                </button>
            </form>

            <!-- Registro -->
            <form method="POST" action="cuenta.php?redirect=<?php echo urlencode($redirect); ?>" x-show="tab === 'register'" class="space-y-4" style="display: none;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="register">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">Nombre</label>
                        <input type="text" name="nombre" required autocomplete="given-name" class="w-full rounded-2xl border-2 border-gray-200 px-4 py-3 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">Apellidos</label>
                        <input type="text" name="apellidos" required autocomplete="family-name" class="w-full rounded-2xl border-2 border-gray-200 px-4 py-3 text-sm focus:border-primary-500 focus:outline-none transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Email</label>
                    <input type="email" name="email" required autocomplete="email" class="w-full rounded-2xl border-2 border-gray-200 px-4 py-3 text-sm focus:border-primary-500 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Contraseña (mín. 8 caracteres)</label>
                    <input type="password" name="password" required minlength="8" autocomplete="new-password" class="w-full rounded-2xl border-2 border-gray-200 px-4 py-3 text-sm focus:border-primary-500 focus:outline-none transition">
                </div>
                <button type="submit" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-full bg-secondary text-white font-extrabold text-sm shadow-lg shadow-secondary-500/25 hover:bg-secondary-600 transition">
                    Crear mi cuenta <i class="bi bi-person-plus-fill text-lg"></i>
                </button>
            </form>
        <?php endif; ?>

        <div class="text-center mt-7">
            <a href="index.php" class="inline-flex items-center gap-1 text-xs sm:text-sm font-semibold text-gray-500 hover:text-primary-600 transition">
                <i class="bi bi-arrow-left"></i> Volver a la web
            </a>
        </div>
    </div>

</body>

</html>
