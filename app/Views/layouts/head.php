<?php
// app/Views/layouts/head.php - Cabecera compartida de las páginas públicas.
require_once __DIR__ . '/../../config/config.php';
// Variables opcionales: $PAGE_TITLE, $PAGE_DESCRIPTION, $PAGE_IMAGE, $USE_AOS,
//                       $BODY_BG, $EXTRA_HEAD, $BODY_CLASS, $BODY_XDATA.
$PAGE_TITLE       = $PAGE_TITLE ?? 'Granja Escuela Cuna';
$PAGE_DESCRIPTION = $PAGE_DESCRIPTION ?? 'Campamentos de Verano, Navidad y Easter para niños en la Granja Escuela Cuna.';
$PAGE_IMAGE       = $PAGE_IMAGE ?? 'img/portada.jpg';
$PAGE_CANONICAL   = $PAGE_CANONICAL ?? cuna_url() . explode('?', $_SERVER['REQUEST_URI'] ?? '/')[0];
$PAGE_IMAGE_ABS   = preg_match('#^https?://#i', $PAGE_IMAGE)
    ? $PAGE_IMAGE
    : cuna_url() . '/' . ltrim($PAGE_IMAGE, '/');
$USE_AOS          = $USE_AOS ?? false;
$BODY_BG          = $BODY_BG ?? '#fbfcfa';
$EXTRA_HEAD       = $EXTRA_HEAD ?? '';
$BODY_CLASS       = $BODY_CLASS ?? 'text-gray-800 overflow-x-hidden';
$BODY_XDATA       = $BODY_XDATA ?? "mobileMenu: false, showCookies: !localStorage.getItem('cookies_accepted')";
$TEMA             = $TEMA ?? cuna_tema();
$temaClass        = in_array($TEMA, ['invierno', 'easter', 'verano', 'neutral'], true) ? 'tema-' . $TEMA : 'tema-neutral';
?>
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($PAGE_TITLE); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($PAGE_DESCRIPTION); ?>">
    <link rel="canonical" href="<?php echo htmlspecialchars($PAGE_CANONICAL); ?>">
    <link rel="icon" href="<?php echo asset('img/logo-cuna.png'); ?>">

    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo htmlspecialchars($PAGE_TITLE); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($PAGE_DESCRIPTION); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($PAGE_IMAGE_ABS); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($PAGE_CANONICAL); ?>">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">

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
            background-color: <?php echo htmlspecialchars($BODY_BG); ?>;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Raleway', sans-serif;
        }
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        .animate-float { animation: float 7s ease-in-out infinite; }
        <?php echo $EXTRA_HEAD; ?>
    </style>
</head>

<body class="<?php echo htmlspecialchars(trim($BODY_CLASS . ' ' . $temaClass)); ?>" x-data="{ <?php echo $BODY_XDATA; ?> }">
