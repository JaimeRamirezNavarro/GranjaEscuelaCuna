<?php
// partials/registration-gate.php - Estado de sesión del padre en los formularios.
// Requiere que la página haya definido $padre = parent_current().
$padre = $padre ?? (function_exists('parent_current') ? parent_current() : null);
$redirect = urlencode(basename($_SERVER['PHP_SELF']));
?>
<?php if ($padre): ?>
<div class="flex items-center justify-between gap-3 p-3 mb-5 rounded-2xl bg-primary-50 border border-primary-200/60 text-xs sm:text-sm">
    <span class="font-bold text-primary-700 truncate"><i class="bi bi-person-check-fill me-1"></i> Sesión: <?php echo htmlspecialchars($padre['email']); ?></span>
    <a href="logout_padre.php" class="font-bold text-gray-500 hover:text-secondary-600 transition whitespace-nowrap">Cerrar sesión</a>
</div>
<?php else: ?>
<div class="p-5 mb-5 rounded-2xl bg-secondary-50 border border-secondary-200 text-sm">
    <p class="font-extrabold text-secondary-800 mb-1"><i class="bi bi-lock-fill me-1"></i> Necesitas iniciar sesión para inscribirte</p>
    <p class="text-gray-600 mb-3">Crea tu cuenta o entra con Google en menos de un minuto.</p>
    <a href="cuenta.php?redirect=<?php echo $redirect; ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-secondary text-white font-extrabold text-sm hover:bg-secondary-600 transition">
        Iniciar sesión / Crear cuenta
    </a>
</div>
<?php endif; ?>
