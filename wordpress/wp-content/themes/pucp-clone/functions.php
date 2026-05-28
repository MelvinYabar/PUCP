<?php
/**
 * PUCP Clone Theme Functions
 */

// === Theme Setup ===
function pucp_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    register_nav_menus(array(
        'primary'   => __('Menú Principal', 'pucp-clone'),
        'top-bar'   => __('Barra Superior', 'pucp-clone'),
        'footer'    => __('Menú Footer', 'pucp-clone'),
    ));
}
add_action('after_setup_theme', 'pucp_theme_setup');

// === Enqueue Styles & Scripts ===
function pucp_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style('pucp-google-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&family=Roboto:wght@400;500;700&display=swap', array(), null);

    // Bootstrap CSS (from PUCP CDN)
    wp_enqueue_style('bootstrap', 'https://www.pucp.edu.pe/wp-content/themes/home-theme/assets/css/bootstrap.css', array(), '3.3.7');

    // Home PUCP component styles
    wp_enqueue_style('pucp-normalize', 'https://www.pucp.edu.pe/wp-content/themes/home-theme/parts/css/normalize.css', array(), '1.0');
    wp_enqueue_style('pucp-components', 'https://www.pucp.edu.pe/wp-content/themes/home-theme/parts/css/components.css', array(), '1.0');
    wp_enqueue_style('pucp-home', 'https://www.pucp.edu.pe/wp-content/themes/home-theme/parts/css/home-pucp.css', array(), '1.0');

    // Theme main stylesheet
    wp_enqueue_style('pucp-style', get_stylesheet_uri(), array('bootstrap', 'pucp-normalize', 'pucp-components', 'pucp-home'), '1.0');

    // jQuery (WordPress built-in)
    wp_enqueue_script('jquery');

    // Bootstrap JS
    wp_enqueue_script('bootstrap-js', 'https://www.pucp.edu.pe/wp-content/themes/home-theme/assets/js/bootstrap.min.js', array('jquery'), '3.3.7', true);

    // Home PUCP JS
    wp_enqueue_script('pucp-home-js', 'https://www.pucp.edu.pe/wp-content/themes/home-theme/parts/js/home-pucp.js', array('jquery'), '1.0', true);

    // jQuery plugins
    wp_enqueue_script('jquery-easing', 'https://www.pucp.edu.pe/wp-content/themes/home-theme/jquery.easing.min.js', array('jquery'), '1.0', true);
    wp_enqueue_script('jquery-matchheight', 'https://www.pucp.edu.pe/wp-content/themes/home-theme/jquery.matchHeight-min.js', array('jquery'), '1.0', true);
    wp_enqueue_script('jquery-home', 'https://www.pucp.edu.pe/wp-content/themes/home-theme/jquery-home.js', array('jquery'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'pucp_enqueue_assets');

function pucp_get_post_image_url($post_id = null, $size = 'medium_large') {
    $post_id = $post_id ?: get_the_ID();
    $meta_image = get_post_meta($post_id, '_pucp_image_url', true);

    if ($meta_image) {
        if (preg_match('/^https?:\/\//', $meta_image)) {
            return $meta_image;
        }

        return trailingslashit(get_stylesheet_directory_uri()) . ltrim($meta_image, '/');
    }

    $thumbnail = get_the_post_thumbnail_url($post_id, $size);
    if ($thumbnail) {
        return $thumbnail;
    }

    return 'https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2026/05/25131950/firma-enciclica-home.jpg';
}

// === Customizer: PUCP en Cifras ===
function pucp_customize_register($wp_customize) {
    $wp_customize->add_section('pucp_cifras', array(
        'title'    => __('PUCP en Cifras', 'pucp-clone'),
        'priority' => 30,
    ));

    // Fundada en
    $wp_customize->add_setting('pucp_fundada', array('default' => '1917', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('pucp_fundada', array('label' => 'Año de fundación', 'section' => 'pucp_cifras', 'type' => 'text'));

    // Ranking Perú
    $wp_customize->add_setting('pucp_ranking_peru', array('default' => '#1', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('pucp_ranking_peru', array('label' => 'Ranking en Perú', 'section' => 'pucp_cifras', 'type' => 'text'));

    // Ranking Perú descripción
    $wp_customize->add_setting('pucp_ranking_peru_desc', array('default' => 'según el ranking QS Mundial 2026', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('pucp_ranking_peru_desc', array('label' => 'Descripción ranking Perú', 'section' => 'pucp_cifras', 'type' => 'text'));

    // Ranking Latinoamérica
    $wp_customize->add_setting('pucp_ranking_latam', array('default' => '#11', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('pucp_ranking_latam', array('label' => 'Ranking en Latinoamérica', 'section' => 'pucp_cifras', 'type' => 'text'));

    // Ranking LATAM descripción
    $wp_customize->add_setting('pucp_ranking_latam_desc', array('default' => 'según el ranking QS Mundial 2026', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('pucp_ranking_latam_desc', array('label' => 'Descripción ranking LATAM', 'section' => 'pucp_cifras', 'type' => 'text'));

    // Estudiantes
    $wp_customize->add_setting('pucp_estudiantes', array('default' => '31,516', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('pucp_estudiantes', array('label' => 'Número de estudiantes', 'section' => 'pucp_cifras', 'type' => 'text'));

    // Estudiantes periodo
    $wp_customize->add_setting('pucp_estudiantes_periodo', array('default' => 'al 2025-2', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('pucp_estudiantes_periodo', array('label' => 'Periodo estudiantes', 'section' => 'pucp_cifras', 'type' => 'text'));

    // Carreras
    $wp_customize->add_setting('pucp_carreras', array('default' => '66', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('pucp_carreras', array('label' => 'Carreras de admisión', 'section' => 'pucp_cifras', 'type' => 'text'));

    // Programas posgrado
    $wp_customize->add_setting('pucp_posgrado', array('default' => '175', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('pucp_posgrado', array('label' => 'Programas de posgrado', 'section' => 'pucp_cifras', 'type' => 'text'));

    // Investigadores
    $wp_customize->add_setting('pucp_investigadores', array('default' => '535', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('pucp_investigadores', array('label' => 'Investigadores RENACYT', 'section' => 'pucp_cifras', 'type' => 'text'));
}
add_action('customize_register', 'pucp_customize_register');
