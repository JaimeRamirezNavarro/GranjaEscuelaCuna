<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Admin | Granja Escuela Cuna</title>
    
    <!-- Tailwind CSS (compilado) -->
    <link rel="stylesheet" href="<?php echo asset('assets/tailwind.css'); ?>">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&family=Raleway:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo asset('assets/ui-enhancements.css'); ?>">
    <script src="<?php echo asset('assets/ui-enhancements.js'); ?>" defer></script>

    <style>
        body {
            font-family: 'Ubuntu', sans-serif;
            background-color: #f6f8f5;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Raleway', sans-serif;
        }
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(4deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        .animate-float {
            animation: float 8s ease-in-out infinite;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 overflow-hidden relative">

    <!-- Decoraciones del fondo -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute w-[450px] h-[450px] rounded-full bg-primary-100/50 -top-32 -left-32 filter blur-3xl animate-float"></div>
        <div class="absolute w-[450px] h-[450px] rounded-full bg-secondary-100/50 -bottom-32 -right-32 filter blur-3xl animate-float" style="animation-delay: 3s;"></div>
    </div>

    <!-- Tarjeta de Login -->
    <div class="bg-white/90 backdrop-blur-md rounded-3xl p-8 sm:p-10 border border-white/60 shadow-2xl max-w-md w-full z-10 relative" data-aos="zoom-in">
        
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-block relative">
                <img src="img/logo-cuna.png" alt="Granja Escuela Cuna" class="h-16 w-auto mx-auto">
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-primary-600 mt-4">Panel de Control</h1>
            <p class="text-gray-400 text-xs sm:text-sm font-semibold mt-1">Granja Escuela Cuna</p>
        </div>

        <!-- Alerta de Error -->
        <?php if ($error): ?>
            <div class="p-4 mb-6 bg-red-50 border-l-4 border-red-500 rounded-2xl text-red-700 text-xs sm:text-sm font-bold flex items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill text-base"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <!-- Formulario -->
        <form action="login.php" method="POST" class="space-y-5">
            <?php echo csrf_field(); ?>
            <div>
                <label for="usuario" class="block text-xs font-bold text-primary-500 uppercase tracking-wider mb-2">Usuario</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center ps-4 text-gray-400">
                        <i class="bi bi-person-fill"></i>
                    </span>
                    <input type="text" id="usuario" name="usuario" required autocomplete="username" class="w-full rounded-2xl border-2 border-gray-200 ps-10 pe-4 py-3 text-sm focus:border-primary-500 focus:outline-none transition">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-primary-500 uppercase tracking-wider mb-2">Contraseña</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center ps-4 text-gray-400">
                        <i class="bi bi-lock-fill"></i>
                    </span>
                    <input type="password" id="password" name="password" required autocomplete="current-password" class="w-full rounded-2xl border-2 border-gray-200 ps-10 pe-4 py-3 text-sm focus:border-primary-500 focus:outline-none transition">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-full bg-primary-500 text-white font-extrabold text-sm uppercase tracking-wide shadow-lg shadow-primary-500/25 hover:bg-primary-600 hover:scale-[1.01] active:scale-95 transition duration-200">
                    Iniciar Sesión <i class="bi bi-box-arrow-in-right text-lg"></i>
                </button>
            </div>
        </form>

        <!-- Enlace para volver -->
        <div class="text-center mt-6">
            <a href="index.php" class="inline-flex items-center gap-1 text-xs sm:text-sm font-semibold text-gray-500 hover:text-primary-600 transition">
                <i class="bi bi-arrow-left"></i> Volver a la web principal
            </a>
        </div>

    </div>

</body>

</html>
