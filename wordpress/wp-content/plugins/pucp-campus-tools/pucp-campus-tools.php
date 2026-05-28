<?php
/**
 * Plugin Name: PUCP Campus Tools
 * Description: Modulo academico para registrar servicios del campus y mostrar accesos rapidos dentro del sitio clonado.
 * Version: 1.0.0
 * Author: Equipo PUCP Clone
 */

if (!defined('ABSPATH')) {
    exit;
}

function pucp_tools_register_service_type() {
    register_post_type('pucp_servicio', array(
        'labels' => array(
            'name' => 'Servicios PUCP',
            'singular_name' => 'Servicio PUCP',
        ),
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-welcome-learn-more',
        'supports' => array('title', 'editor', 'excerpt'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'servicios-pucp'),
    ));
}
add_action('init', 'pucp_tools_register_service_type');

function pucp_tools_shortcode($atts) {
    $atts = shortcode_atts(array('limit' => 3), $atts, 'pucp_servicios');
    $services = new WP_Query(array(
        'post_type' => 'pucp_servicio',
        'posts_per_page' => absint($atts['limit']),
        'post_status' => 'publish',
    ));

    ob_start();
    echo '<div class="pucp-tools-grid">';
    if ($services->have_posts()) {
        while ($services->have_posts()) {
            $services->the_post();
            echo '<article><strong>' . esc_html(get_the_title()) . '</strong><span>' . esc_html(get_the_excerpt()) . '</span></article>';
        }
        wp_reset_postdata();
    } else {
        echo '<article><strong>Biblioteca PUCP</strong><span>Recursos academicos y bases de datos.</span></article>';
        echo '<article><strong>Campus Virtual</strong><span>Servicios digitales para estudiantes y docentes.</span></article>';
        echo '<article><strong>Admision</strong><span>Informacion de carreras y modalidades.</span></article>';
    }
    echo '</div>';
    return ob_get_clean();
}
add_shortcode('pucp_servicios', 'pucp_tools_shortcode');

function pucp_tools_assets() {
    wp_register_style('pucp-campus-tools', false, array(), '1.0.0');
    wp_enqueue_style('pucp-campus-tools');
    wp_add_inline_style('pucp-campus-tools', '.pucp-tools-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin:24px 0}.pucp-tools-grid article{background:#f4f7fb;border-left:5px solid #c79a2b;padding:18px}.pucp-tools-grid strong{display:block;color:#003c71;margin-bottom:8px}.pucp-tools-grid span{color:#334}');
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
