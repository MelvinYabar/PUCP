<?php
/**
 * Plugin Name: PUCP Campus Tools
 * Plugin URI: https://www.pucp.edu.pe/
 * Description: Modulo academico para registrar servicios del campus y mostrar accesos rapidos dentro del sitio clonado.
 * Version: 1.0.0
 * Author: Equipo PUCP Clone
 * Text Domain: pucp-campus-tools
 */

if (!defined('ABSPATH')) {
    exit;
}

function pucp_tools_register_service_type() {
    register_post_type('pucp_servicio', array(
        'labels' => array(
            'name' => 'Servicios PUCP',
            'singular_name' => 'Servicio PUCP',
            'add_new_item' => 'Agregar servicio PUCP',
            'edit_item' => 'Editar servicio PUCP',
        ),
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-welcome-learn-more',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'servicios-pucp'),
    ));
}
add_action('init', 'pucp_tools_register_service_type');

function pucp_tools_shortcode($atts) {
    $atts = shortcode_atts(array(
        'limit' => 4,
    ), $atts, 'pucp_servicios');

    $services = new WP_Query(array(
        'post_type' => 'pucp_servicio',
        'posts_per_page' => absint($atts['limit']),
        'post_status' => 'publish',
    ));

    if (!$services->have_posts()) {
        return '<div class="pucp-tools-grid">
            <article><strong>Biblioteca PUCP</strong><span>Recursos academicos y bases de datos.</span></article>
            <article><strong>Campus Virtual</strong><span>Servicios digitales para estudiantes y docentes.</span></article>
            <article><strong>Admision</strong><span>Informacion de carreras, modalidades y postulacion.</span></article>
        </div>';
    }

    ob_start();
    echo '<div class="pucp-tools-grid">';
    while ($services->have_posts()) {
        $services->the_post();
        echo '<article>';
        echo '<strong>' . esc_html(get_the_title()) . '</strong>';
        echo '<span>' . esc_html(get_the_excerpt()) . '</span>';
        echo '</article>';
    }
    echo '</div>';
    wp_reset_postdata();

    return ob_get_clean();
}
add_shortcode('pucp_servicios', 'pucp_tools_shortcode');

function pucp_tools_assets() {
    $css = '.pucp-tools-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin:24px 0}.pucp-tools-grid article{border-left:4px solid #c4972b;background:#f5f7fa;padding:16px}.pucp-tools-grid strong{display:block;color:#003366;margin-bottom:6px}.pucp-tools-grid span{color:#444}';
    wp_register_style('pucp-campus-tools', false, array(), '1.0.0');
    wp_enqueue_style('pucp-campus-tools');
    wp_add_inline_style('pucp-campus-tools', $css);
}
add_action('wp_enqueue_scripts', 'pucp_tools_assets');

function pucp_tools_activate() {
    pucp_tools_register_service_type();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'pucp_tools_activate');

function pucp_tools_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'pucp_tools_deactivate');
