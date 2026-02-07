<?php
/**
 * Snippet Name: 01 - Estructura de Contenidos (CPTs)
 * Description: Registra los Tipos de Contenido Personalizado (Noticias, Testimonios, Alianzas, Voluntarios).
 * Author: FJP Tech
 * Version: 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

function fjp_register_cpts() {

    // 1. Noticias (News)
    // Aunque WP tiene "Entradas", usamos un CPT separado para mayor control si se pide,
    // pero si el requerimiento decía "Noticias" y el sitio es un blog, a veces se usan las Entradas estándar.
    // El prompt dice: "CPT Registry... Crea los CPTs: Noticias...". Así que creamos CPT.
    $labels_news = array(
        'name'                  => _x( 'Noticias', 'Post Type General Name', 'fjp' ),
        'singular_name'         => _x( 'Noticia', 'Post Type Singular Name', 'fjp' ),
        'menu_name'             => __( 'Noticias', 'fjp' ),
        'all_items'             => __( 'Todas las Noticias', 'fjp' ),
        'add_new_item'          => __( 'Añadir Nueva Noticia', 'fjp' ),
        'edit_item'             => __( 'Editar Noticia', 'fjp' ),
        'view_item'             => __( 'Ver Noticia', 'fjp' ),
    );
    $args_news = array(
        'label'                 => __( 'Noticia', 'fjp' ),
        'labels'                => $labels_news,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author' ),
        'taxonomies'            => array( 'category', 'post_tag' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-megaphone',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true, // Enable Gutenberg
    );
    register_post_type( 'fjp_news', $args_news );

    // 2. Testimonios
    $labels_testi = array(
        'name'                  => _x( 'Testimonios', 'Post Type General Name', 'fjp' ),
        'singular_name'         => _x( 'Testimonio', 'Post Type Singular Name', 'fjp' ),
        'menu_name'             => __( 'Testimonios', 'fjp' ),
        'all_items'             => __( 'Todos los Testimonios', 'fjp' ),
        'add_new_item'          => __( 'Añadir Nuevo Testimonio', 'fjp' ),
        'edit_item'             => __( 'Editar Testimonio', 'fjp' ),
    );
    $args_testi = array(
        'label'                 => __( 'Testimonio', 'fjp' ),
        'labels'                => $labels_testi,
        'supports'              => array( 'title', 'editor', 'thumbnail' ), // Editor para la cita
        'hierarchical'          => false,
        'public'                => false, // No necesitan página individual visible
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_icon'             => 'dashicons-format-quote',
        'show_in_nav_menus'     => false,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
        'show_in_rest'          => true,
    );
    register_post_type( 'fjp_testimonial', $args_testi );

    // 3. Alianzas (Partners)
    $labels_alliance = array(
        'name'                  => _x( 'Alianzas', 'Post Type General Name', 'fjp' ),
        'singular_name'         => _x( 'Alianza', 'Post Type Singular Name', 'fjp' ),
        'menu_name'             => __( 'Alianzas', 'fjp' ),
        'all_items'             => __( 'Todas las Alianzas', 'fjp' ),
        'add_new_item'          => __( 'Añadir Nueva Alianza', 'fjp' ),
    );
    $args_alliance = array(
        'label'                 => __( 'Alianza', 'fjp' ),
        'labels'                => $labels_alliance,
        'supports'              => array( 'title', 'thumbnail' ), // Title is Name, Thumbnail is Logo
        'hierarchical'          => false,
        'public'                => false,
        'show_ui'               => true,
        'menu_icon'             => 'dashicons-groups',
        'show_in_nav_menus'     => false,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
        'show_in_rest'          => true,
    );
    register_post_type( 'fjp_alliance', $args_alliance );

    // 4. Voluntarios (Registros de Formulario)
    $labels_volunteer = array(
        'name'                  => _x( 'Voluntarios', 'Post Type General Name', 'fjp' ),
        'singular_name'         => _x( 'Voluntario', 'Post Type Singular Name', 'fjp' ),
        'menu_name'             => __( 'Voluntarios', 'fjp' ),
        'all_items'             => __( 'Todos los Voluntarios', 'fjp' ),
        'add_new_item'          => __( 'Añadir Voluntario Manual', 'fjp' ),
        'edit_item'             => __( 'Ver Datos Voluntario', 'fjp' ),
    );
    $args_volunteer = array(
        'label'                 => __( 'Voluntario', 'fjp' ),
        'labels'                => $labels_volunteer,
        'supports'              => array( 'title', 'editor' ), // Title: Name, Editor: Full info dump (optional)
        'hierarchical'          => false,
        'public'                => false, // Privado
        'show_ui'               => true,
        'menu_icon'             => 'dashicons-heart',
        'show_in_nav_menus'     => false,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
        'capabilities'          => array(
            'create_posts' => 'do_not_allow', // Idealmente que solo se creen vía formulario, pero admin puede necesitar crear. Dejamos default por ahora.
        ),
        'map_meta_cap'          => true,
        'show_in_rest'          => false, // No necesario en bloque editor
    );
    register_post_type( 'fjp_volunteer', $args_volunteer );

}
add_action( 'init', 'fjp_register_cpts', 0 );
