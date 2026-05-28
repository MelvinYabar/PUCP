<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="icon" href="https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2021/07/19020656/favicon-512px.png" sizes="32x32" />
    <link rel="icon" href="https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2021/07/19020656/favicon-512px.png" sizes="192x192" />
    <link rel="apple-touch-icon" href="https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2021/07/19020656/favicon-512px.png" />
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header>
        <a class="skip-link" href="#contenido-principal">Saltar al contenido principal</a>
        <div class="wrapper-barrasup">
            <div class="container">
                <div class="row barrasup">
                    <div class="btn-group">
                        <a aria-expanded="false" href="#" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                            Escoge tu perfil
                            <span class="glyphicon glyphicon-chevron-down"></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <li><a href="https://www.pucp.edu.pe/admision/admision-pregrado/modalidades-de-admision/" id="topPostulantes">Postulantes</a></li>
                            <li><a href="http://estudiante.pucp.edu.pe/" id="topEstudiantes">Estudiantes</a></li>
                            <li><a href="http://profesorado.pucp.edu.pe/" id="topProfesorado">Profesorado</a></li>
                            <li><a href="https://administrativo.pucp.edu.pe/" id="topAdministrativo">Administrativo</a></li>
                        </ul>
                    </div>
                    <div class="col-sm-12 menu-acce text-right hidden-xs">
                        <ul class="nav nav-pills pull-right">
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="http://intranet.pucp.edu.pe">Intranet y correo</a></li>
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="http://biblioteca.pucp.edu.pe">Biblioteca</a></li>
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="http://paideia.pucp.edu.pe">Paideia</a></li>
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="https://centuria.pucp.edu.pe/">Centuria</a></li>
                            <li class="dropdown" id="more-dropdown">
                                <a aria-expanded="false" class="dropdown-toggle" data-toggle="dropdown" href="#">
                                    Más <span class="glyphicon glyphicon-chevron-down"></span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="https://empleabilidad.pucp.edu.pe/">Empleabilidad</a></li>
                                    <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="http://blog.pucp.edu.pe/">Blogs PUCP</a></li>
                                    <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="https://www.pucp.edu.pe/la-universidad/directorio-de-unidades/">Directorio de unidades</a></li>
                                    <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="https://www.pucp.edu.pe/la-universidad/directorio-de-servicios/">Directorio de servicios</a></li>
                                    <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="https://www.pucp.edu.pe/certificaciones/">Certificaciones digitales</a></li>
                                    <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="https://www.pucp.edu.pe/la-universidad/herramientas-informaticas/">Ver más herramientas informáticas</a></li>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a aria-expanded="false" class="dropdown-toggle idioma" data-toggle="dropdown" href="#">Español</a>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    <li><a id="idio_es" class="dropdown-item" href="#">Español</a></li>
                                    <li><a id="idio_en" class="dropdown-item" href="<?php echo home_url('/en/'); ?>">English</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <div class="col-sm-12 menu-acce top-mov text-right visible-xs">
                        <a aria-expanded="true" role="button" data-toggle="dropdown" class="dropdown-toggle" href="#">Servicios <span class="glyphicon glyphicon-chevron-down"></span></a>
                        <ul role="menu" class="dropdown-menu nav">
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="http://intranet.pucp.edu.pe">Intranet y correo</a></li>
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="http://biblioteca.pucp.edu.pe">Biblioteca</a></li>
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="http://paideia.pucp.edu.pe">Paideia</a></li>
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="https://centuria.pucp.edu.pe/">Centuria</a></li>
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="https://empleabilidad.pucp.edu.pe/">Empleabilidad</a></li>
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="http://blog.pucp.edu.pe/">Blogs PUCP</a></li>
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="https://www.pucp.edu.pe/la-universidad/directorio-de-unidades/">Directorio de unidades</a></li>
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="https://www.pucp.edu.pe/la-universidad/directorio-de-servicios/">Directorio de servicios</a></li>
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="https://www.pucp.edu.pe/certificaciones/">Certificaciones digitales</a></li>
                            <li role="menuitem"><a rel="noopener noreferrer" target="_blank" href="https://www.pucp.edu.pe/la-universidad/herramientas-informaticas/">Ver más herramientas informáticas</a></li>
                        </ul>
                        <ul class="bandx">
                            <li class="dropdown">
                                <a aria-expanded="false" class="dropdown-toggle idiomamovil" data-toggle="dropdown" href="#">Español</a>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    <li><a id="idio_es_m" class="dropdown-item" href="#">Español</a></li>
                                    <li><a id="idio_en_m" class="dropdown-item" href="<?php echo home_url('/en/'); ?>">English</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="wrapper-logos-blank"></div>
        <div class="wrapper-logos">
            <div class="container">
                <div class="row logos">
                    <div class="col-sm-6 line-height-0">
                        <h1>
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-pucp">
                                <img src="https://s3.amazonaws.com/files.pucp.edu.pe/pucp-general/img-header/logo-pucp-new.svg"
                                    alt="<?php bloginfo('name'); ?>" />
                            </a>
                        </h1>
                    </div>
                    <div class="col-sm-6 hidden-xs">
                        <div class="input-group busca-campos pull-right">
                            <form action="<?php echo esc_url(home_url('/')); ?>" method="get">
                                <label for="movil-input2" class="sr-only">buscar</label>
                                <input name="s" id="movil-input2" style="width: 86%" class="form-control"
                                    placeholder="Buscar en toda la PUCP" type="text" title="search">
                                <span class="input-group-btn" title="search">
                                    <button class="btn btn-default" type="submit"><span>buscar</span></button>
                                </span>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="wrapper-menu-prin-blank"></div>
        <div class="wrapper-menu-prin">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-default menu-prin">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle" data-toggle="collapse"
                                    data-target=".navbar-responsive-collapse">
                                    <span class="icon-bar">linea1</span>
                                    <span class="icon-bar">linea2</span>
                                    <span class="icon-bar">linea3</span>
                                </button>
                            </div>
                            <div class="navbar-collapse collapse navbar-responsive-collapse">
                                <?php
                                wp_nav_menu(array(
                                    'theme_location' => 'primary',
                                    'container'      => false,
                                    'menu_class'     => 'nav navbar-nav',
                                    'fallback_cb'    => 'pucp_fallback_menu',
                                    'depth'          => 2,
                                ));
                                ?>
                                <!-- Buscador móvil -->
                                <div class="input-group busca-campos pull-right solo-celu" style="margin-bottom: 10px;">
                                    <form action="<?php echo esc_url(home_url('/')); ?>" method="get">
                                        <span class="lupa" id="movil-lupa"></span>
                                        <label for="movil-input" class="hidden">buscar</label>
                                        <input name="s" id="movil-input" class="form-control"
                                            placeholder="Buscar en toda la PUCP" type="text" title="search">
                                        <span class="input-group-btn" id="movil-submit">
                                            <button class="btn btn-default" type="submit"><span>buscar</span></button>
                                        </span>
                                    </form>
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

<?php
/**
 * Fallback menu when no menu is assigned
 */
function pucp_fallback_menu() {
    echo '<ul class="nav navbar-nav">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">La Universidad</a></li>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Admisión</a></li>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Pregrado</a></li>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Posgrado</a></li>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Educación continua</a></li>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Investigación</a></li>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Publicaciones</a></li>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Internacional</a></li>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Noticias y eventos</a></li>';
    echo '</ul>';
}
?>
