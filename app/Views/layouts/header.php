<?php
if (!function_exists('page_title')) {
    require_once ROOT_PATH . '/bootstrap/app.php';
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= page_title($pageTitle ?? 'Portal FEFLAS') ?></title>
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="<?= e(url('assets/css/menu.css')) ?>">
<link rel="icon" href="<?= e(url('assets/img/favicon.ico')) ?>" type="image/x-icon">
<link rel="icon" type="image/png" sizes="32x32" href="<?= e(url('assets/img/favicon-32x32.png')) ?>">
<link rel="icon" type="image/png" sizes="16x16" href="<?= e(url('assets/img/favicon-16x16.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(url('assets/img/apple-touch-icon.png')) ?>">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="<?= e(url('index.php')) ?>">
            <img src="<?= e(url('assets/img/banner.jpg')) ?>" alt="Logo FEFLAS">
        </a>

        <?php if (empty($isAdminPanel)): ?>
        <form class="search-wrap" method="GET" action="<?= e(url('buscar.php')) ?>">
            <input type="text" name="q" placeholder="Buscar..." required>
            <button type="submit" aria-label="Buscar"><i class="fa-solid fa-search"></i></button>
        </form>

        <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú"><i class="fa-solid fa-bars"></i></button>

        <nav class="main-nav" id="mainNav">
            <a href="<?= e(url('index.php')) ?>">Inicio</a>
            <a href="<?= e(url('sobre-nosotros.php')) ?>">Sobre nosotros</a>
            <a href="<?= e(url('directiva.php')) ?>">Directiva</a>
            <a href="<?= e(url('donaciones.php')) ?>">Donaciones</a>
            <a href="<?= e(url('noticias.php')) ?>">Noticias</a>
            <a href="<?= e(url('periodico.php')) ?>">El Feflista</a>
            <div class="nav-dropdown">
                <button class="dropdown-btn" type="button">Recursos <i class="fa-solid fa-chevron-down"></i></button>
                <div class="dropdown-menu">
                    <a href="<?= e(url('libros.php')) ?>">Libros</a>
                    <a href="<?= e(url('transmision.php')) ?>">Transmisión</a>
                    <a href="<?= e(url('materiales.php')) ?>">Materiales</a>
                    <a href="<?= e(url('orientaciones.php')) ?>">Orientaciones</a>
                    <a href="<?= e(url('descargas.php')) ?>">Descargas</a>
                    <a href="<?= e(url('eventos.php')) ?>">Eventos</a>
                    <a href="<?= e(url('denuncias.php')) ?>">Denuncias</a>
                </div>
            </div>
        </nav>
        <?php endif; ?>

        <div class="top-actions">
            <?php if(admin_logged_in()): ?>
                <?php if (empty($isAdminPanel)): ?>
                    <a class="btn btn-outline small" href="<?= e(url('admin/index.php')) ?>">Dashboard</a>
                <?php endif; ?>
                <a class="btn btn-yellow small" href="<?= e(url('logout.php')) ?>">Salir</a>
            <?php else: ?>
                <a class="btn btn-outline small" href="<?= e(url('login.php')) ?>">Entrar</a>
            <?php endif; ?>
        </div>
    </div>
</header>
