<?php
// app/Views/layouts/nav.php - Barra de navegación pública. Requiere $ACTIVE
// ('inicio' | 'navidad' | 'easter' | 'verano').
require_once __DIR__ . '/../../Core/session.php';
require_once __DIR__ . '/../../Core/parent_auth.php';
$navPadre = parent_current();
$ACTIVE = $ACTIVE ?? 'inicio';
$campActive = in_array($ACTIVE, ['navidad', 'easter', 'verano'], true);
$desktopLink = $campActive ? 'text-primary-700' : 'text-gray-700';
$mobileCamp = fn(string $key): string => $ACTIVE === $key
    ? 'text-primary-700 font-bold'
    : 'text-gray-700 font-semibold hover:text-primary-700';
?>
    <!-- Barra de navegación -->
    <nav class="relative z-50 bg-white">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="index.php" class="flex items-center">
                        <img class="h-10 sm:h-12 w-auto" src="img/logo-cuna.png" alt="Granja Escuela Cuna">
                    </a>
                </div>

                <!-- Menú Desktop -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="index.php" class="<?php echo $ACTIVE === 'inicio' ? 'text-primary-700' : 'text-gray-700'; ?> font-bold text-base hover:text-primary-700 transition">Inicio</a>

                    <!-- Dropdown Campamentos -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="flex items-center gap-1 <?php echo $desktopLink; ?> font-bold text-base hover:text-primary-700 transition"
                                aria-haspopup="true" :aria-expanded="open">
                            Campamentos <i class="bi bi-chevron-down text-sm"></i>
                        </button>
                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 transform scale-95"
                             x-transition:enter-end="opacity-100 transform scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 transform scale-100"
                             x-transition:leave-end="opacity-0 transform scale-95"
                             class="absolute left-0 mt-1 w-56 bg-white py-2 z-50">
                            <a href="navidad.php" class="flex items-center gap-3 px-4 py-2.5 hover:bg-primary-50 text-gray-700 font-semibold hover:text-primary-700 transition">
                                <i class="bi bi-snow2 text-blue-600"></i> Navidad
                            </a>
                            <a href="easter.php" class="flex items-center gap-3 px-4 py-2.5 hover:bg-primary-50 text-gray-700 font-semibold hover:text-primary-700 transition">
                                <i class="bi bi-flower3 text-amber-600"></i> Easter
                            </a>
                            <a href="verano.php" class="flex items-center gap-3 px-4 py-2.5 hover:bg-primary-50 text-gray-700 font-semibold hover:text-primary-700 transition">
                                <i class="bi bi-sun text-red-600"></i> Verano
                            </a>
                        </div>
                    </div>

                    <!-- Botón Reservar -->
                    <a href="<?php echo cuna_campana()['url']; ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-secondary text-white font-bold hover:bg-secondary-600 transition">
                        Reservar plaza
                    </a>

                    <!-- Cuenta -->
                    <a href="<?php echo $navPadre ? 'mis-inscripciones.php' : 'cuenta.php'; ?>" class="<?php echo $navPadre ? 'text-primary-700' : 'text-gray-700'; ?> font-bold text-base hover:text-primary-700 transition">
                        <i class="bi bi-person-circle me-1"></i><?php echo $navPadre ? 'Mis inscripciones' : 'Iniciar sesión'; ?>
                    </a>
                </div>

                <!-- Botón Menú Móvil -->
                <div class="md:hidden">
                    <button @click="mobileMenu = !mobileMenu" aria-label="Abrir menú de navegación" :aria-expanded="mobileMenu" class="text-primary-700 focus:outline-none p-2">
                        <i class="bi" :class="mobileMenu ? 'bi-x-lg text-2xl' : 'bi-list text-3xl'"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menú Móvil -->
        <div x-show="mobileMenu"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="md:hidden bg-white py-4 px-6 space-y-2">
            <a href="index.php" class="block <?php echo $ACTIVE === 'inicio' ? 'text-primary-700' : 'text-gray-700'; ?> font-bold text-base py-2">Inicio</a>
            <span class="block text-gray-700 font-bold text-base pt-2">Campamentos</span>
            <a href="navidad.php" class="flex items-center gap-3 py-2 <?php echo $mobileCamp('navidad'); ?> transition">
                <i class="bi bi-snow2 text-blue-600"></i> Navidad
            </a>
            <a href="easter.php" class="flex items-center gap-3 py-2 <?php echo $mobileCamp('easter'); ?> transition">
                <i class="bi bi-flower3 text-amber-600"></i> Easter
            </a>
            <a href="verano.php" class="flex items-center gap-3 py-2 <?php echo $mobileCamp('verano'); ?> transition">
                <i class="bi bi-sun text-red-600"></i> Verano
            </a>
            <a href="<?php echo $navPadre ? 'mis-inscripciones.php' : 'cuenta.php'; ?>" class="flex items-center gap-3 py-2 text-gray-700 font-semibold hover:text-primary-700 transition">
                <i class="bi bi-person-circle text-primary-700"></i> <?php echo $navPadre ? 'Mis inscripciones' : 'Iniciar sesión'; ?>
            </a>
            <div class="pt-3">
                <a href="<?php echo cuna_campana()['url']; ?>" class="flex items-center justify-center gap-2 w-full py-3 rounded-full bg-secondary text-white font-bold hover:bg-secondary-600 transition">
                    Reservar plaza
                </a>
            </div>
        </div>
    </nav>

<?php require __DIR__ . '/cookie-banner.php'; ?>
