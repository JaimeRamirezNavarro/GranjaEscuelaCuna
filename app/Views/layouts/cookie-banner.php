<?php
// app/Views/layouts/cookie-banner.php - Barra de cookies compartida.
$cookieBanner = <<<'HTML'
    <!-- Barra de cookies -->
    <div x-show="showCookies"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="cookie-bar"
         style="display: none;"
         role="dialog"
         aria-label="Aviso de cookies">
        <div class="cookie-bar__inner">
            <p>
                Usamos cookies propias para analizar el tráfico.
                <a href="legal.php?tab=cookies">Política de Cookies</a>.
            </p>
            <div class="cookie-bar__actions">
                <button type="button"
                        class="cookie-bar__reject"
                        @click="localStorage.setItem('cookies_accepted', 'rejected'); showCookies = false;">
                    Rechazar
                </button>
                <button type="button"
                        class="cookie-bar__accept"
                        @click="localStorage.setItem('cookies_accepted', 'accepted'); showCookies = false;">
                    Aceptar
                </button>
            </div>
        </div>
    </div>
HTML;
echo $cookieBanner;
