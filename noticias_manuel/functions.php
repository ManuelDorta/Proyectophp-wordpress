<?php
// Activar soporte para título dinámico
add_theme_support('title-tag');

// Activar soporte para logo personalizado
add_theme_support('custom-logo', array(
    'height'      => 60,
    'width'       => 200,
    'flex-height' => true,
    'flex-width'  => true,
));

// Activar soporte para imágenes destacadas
add_theme_support('post-thumbnails');

// Registrar menús
function noticias_manuel_menus() {
    register_nav_menus(array(
        'menu_principal'      => __('Menú Principal', 'noticias_manuel'),
        'menu_footer_social'  => __('Menú Footer Redes Sociales', 'noticias_manuel'),
        'menu_footer_legal'   => __('Menú Footer Legal', 'noticias_manuel'),
    ));
}
add_action('after_setup_theme', 'noticias_manuel_menus');

// Encolar estilos
function noticias_manuel_scripts() {
    wp_enqueue_style(
        'noticias-manuel-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'noticias_manuel_scripts');