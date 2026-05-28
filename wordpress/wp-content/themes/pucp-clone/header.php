<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="topbar">
    <div class="container">
        <span>Universidad lider en el Peru</span>
        <span>Campus Virtual | Biblioteca | Correo</span>
    </div>
</div>
<header class="header">
    <div class="container">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">PUCP</a>
        <nav class="nav" aria-label="Menu principal">
            <a href="<?php echo esc_url(home_url('/')); ?>">La Universidad</a>
            <a href="<?php echo esc_url(home_url('/category/admision/')); ?>">Admision</a>
            <a href="<?php echo esc_url(home_url('/category/actualidad/')); ?>">Noticias</a>
            <a href="<?php echo esc_url(home_url('/category/agenda/')); ?>">Agenda</a>
            <a href="<?php echo esc_url(home_url('/servicios-pucp/')); ?>">Servicios</a>
        </nav>
    </div>
</header>
