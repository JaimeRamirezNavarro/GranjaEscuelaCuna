<?php
// app/Views/layouts/footer.php - Pie de página común + banner de cookies + scripts de cierre.
require_once __DIR__ . '/../../config/config.php';
// Variable opcional: $USE_AOS.
$USE_AOS = $USE_AOS ?? false;
?>
    <!-- Pie de página: el dorso de la ficha -->
    <footer class="py-16 relative z-10">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">

                <div class="md:col-span-5">
                    <img class="h-14 w-auto mb-5" src="img/logo-cuna.png" alt="Granja Escuela Cuna">
                    <p class="text-3xl font-extrabold text-primary-900 mb-4">Su primera granja.</p>
                    <p class="text-gray-600 text-sm leading-relaxed max-w-sm">
                        Campamentos de Verano, Navidad y Easter para niños de 3 a 12 años, en Espartinas (Sevilla).
                    </p>
                    <div class="flex gap-4 mt-6 text-2xl text-primary-700">
                        <a href="#" aria-label="Instagram" class="hover:text-secondary transition"><i class="bi bi-instagram"></i></a>
                        <a href="#" aria-label="Facebook" class="hover:text-secondary transition"><i class="bi bi-facebook"></i></a>
                        <a href="#" aria-label="YouTube" class="hover:text-secondary transition"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <div class="md:col-span-4">
                    <h3 class="text-base font-extrabold text-primary-800 mb-4">Contacto</h3>
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li><i class="bi bi-telephone-fill text-primary-600 me-2"></i><a href="tel:+34664124469" class="hover:text-primary-700 transition">664 12 44 69</a></li>
                        <li><i class="bi bi-envelope-fill text-primary-600 me-2"></i><a href="mailto:cuna@granjaescuela.com" class="hover:text-primary-700 transition">cuna@granjaescuela.com</a></li>
                        <li><i class="bi bi-geo-alt-fill text-primary-600 me-2"></i>Carretera A-8076, km 7,5<br>41807 Espartinas, Sevilla</li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h3 class="text-base font-extrabold text-primary-800 mb-4">Enlaces</h3>
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li><a href="legal.php?tab=terminos" class="hover:text-primary-700 transition">Aviso legal y términos</a></li>
                        <li><a href="legal.php?tab=privacidad" class="hover:text-primary-700 transition">Política de privacidad</a></li>
                        <li><a href="legal.php?tab=cookies" class="hover:text-primary-700 transition">Política de cookies</a></li>
                    </ul>
                </div>
            </div>

            <p class="text-sm text-gray-600 mt-12">© <?php echo cuna_anio(); ?> Granja Escuela Cuna. Todos los derechos reservados.</p>
        </div>
    </footer>

<?php if ($USE_AOS): ?>
    <!-- AOS JS & Init -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        if (window.AOS) {
            AOS.init({ once: true, duration: 800 });
        } else {
            // Si el CDN falla, el contenido no puede quedarse oculto.
            document.querySelectorAll('[data-aos]').forEach(function (el) {
                el.style.opacity = '1';
                el.style.transform = 'none';
            });
        }
    </script>
<?php endif; ?>

    <script src="<?php echo asset('assets/forms.js'); ?>" defer></script>

<?php if (!empty($USE_REACT)): ?>
    <?php if (vite_is_dev()): ?>
    <script type="module" src="http://127.0.0.1:5173/@vite/client"></script>
    <?php endif; ?>
    <?php $reactEntry = vite_asset('resources/js/app.jsx'); ?>
    <?php if ($reactEntry): ?>
    <script type="module" src="<?php echo $reactEntry; ?>"></script>
    <?php endif; ?>
<?php endif; ?>
</body>

</html>
