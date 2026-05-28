<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="icon" href="https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2021/07/19020656/favicon-512px.png" sizes="32x32" />
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header>
        <a class="skip-link" href="#contenido-principal">Saltar al contenido principal</a>
        <div class="wrapper-barrasup">
            <div class="container">
                <div class="row barrasup">
                    <div class="col-sm-12 menu-acce text-right hidden-xs">
                        <ul class="nav nav-pills pull-right">
                            <li><a rel="noopener noreferrer" target="_blank" href="http://intranet.pucp.edu.pe">Intranet y correo</a></li>
                            <li><a rel="noopener noreferrer" target="_blank" href="http://biblioteca.pucp.edu.pe">Biblioteca</a></li>
                            <li><a rel="noopener noreferrer" target="_blank" href="http://paideia.pucp.edu.pe">Paideia</a></li>
                            <li><a rel="noopener noreferrer" target="_blank" href="https://centuria.pucp.edu.pe/">Centuria</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="wrapper-logos">
            <div class="container">
                <div class="row logos">
                    <div class="col-sm-6 line-height-0">
                        <h1>
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-pucp">
                                <img src="https://s3.amazonaws.com/files.pucp.edu.pe/pucp-general/img-header/logo-pucp-new.svg" alt="<?php bloginfo('name'); ?>" />
                            </a>
                        </h1>
                    </div>
                    <div class="col-sm-6 hidden-xs">
                        <div class="input-group busca-campos pull-right">
                            <form action="<?php echo esc_url(home_url('/')); ?>" method="get">
                                <label for="pucp-search" class="sr-only">buscar</label>
                                <input name="s" id="pucp-search" style="width: 86%" class="form-control" placeholder="Buscar en toda la PUCP" type="text">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="submit"><span>buscar</span></button>
                                </span>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wrapper-menu-prin">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-default menu-prin">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-responsive-collapse">
                                    <span class="icon-bar">linea1</span>
                                    <span class="icon-bar">linea2</span>
                                    <span class="icon-bar">linea3</span>
                                </button>
                            </div>
                            <div class="navbar-collapse collapse navbar-responsive-collapse">
                                <ul class="nav navbar-nav">
                                    <li><a href="<?php echo esc_url(home_url('/')); ?>">La Universidad</a></li>
                                    <li><a href="<?php echo esc_url(home_url('/category/admision/')); ?>">Admision</a></li>
                                    <li><a href="<?php echo esc_url(home_url('/category/campus-y-comunidad/')); ?>">Pregrado</a></li>
                                    <li><a href="<?php echo esc_url(home_url('/category/institucional/')); ?>">Posgrado</a></li>
                                    <li><a href="<?php echo esc_url(home_url('/category/actualidad/')); ?>">Educacion continua</a></li>
                                    <li><a href="<?php echo esc_url(home_url('/category/institucional/')); ?>">Investigacion</a></li>
                                    <li><a href="<?php echo esc_url(home_url('/category/actualidad/')); ?>">Publicaciones</a></li>
                                    <li><a href="<?php echo esc_url(home_url('/servicios-pucp/')); ?>">Internacional</a></li>
                                    <li><a href="<?php echo esc_url(home_url('/category/agenda/')); ?>">Noticias y eventos</a></li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
