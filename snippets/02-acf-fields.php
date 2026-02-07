<?php
/**
 * Snippet Name: 02 - Campos Personalizados (ACF)
 * Description: Registra los grupos de campos para Testimonios, Alianzas, Voluntarios y Páginas.
 * Author: FJP Tech
 * Version: 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

if( function_exists('acf_add_local_field_group') ):

    // 1. Campos para Testimonios
    acf_add_local_field_group(array(
        'key' => 'group_fjp_testimonial',
        'title' => 'Datos del Testimonio',
        'fields' => array(
            array(
                'key' => 'field_fjp_testimonial_role',
                'label' => 'Cargo / Rol',
                'name' => 'fjp_testimonial_role',
                'type' => 'text',
                'instructions' => 'Ej: Voluntaria desde 2020',
                'required' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'fjp_testimonial',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
    ));

    // 2. Campos para Alianzas
    acf_add_local_field_group(array(
        'key' => 'group_fjp_alliance',
        'title' => 'Datos de la Alianza',
        'fields' => array(
            array(
                'key' => 'field_fjp_alliance_url',
                'label' => 'Sitio Web',
                'name' => 'fjp_alliance_url',
                'type' => 'url',
                'instructions' => 'Enlace a la web del aliado.',
                'required' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'fjp_alliance',
                ),
            ),
        ),
    ));

    // 3. Campos para Registro de Voluntarios (Datos recibidos del formulario)
    acf_add_local_field_group(array(
        'key' => 'group_fjp_volunteer_data',
        'title' => 'Datos de Contacto del Voluntario',
        'fields' => array(
            array(
                'key' => 'field_fjp_vol_email',
                'label' => 'Correo Electrónico',
                'name' => 'fjp_vol_email',
                'type' => 'email',
                'required' => 0,
            ),
            array(
                'key' => 'field_fjp_vol_phone',
                'label' => 'Teléfono',
                'name' => 'fjp_vol_phone',
                'type' => 'text',
                'required' => 0,
            ),
            array(
                'key' => 'field_fjp_vol_interests',
                'label' => 'Intereses / Mensaje',
                'name' => 'fjp_vol_interests',
                'type' => 'textarea',
                'required' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'fjp_volunteer',
                ),
            ),
        ),
    ));

    // 4. Campos para Configuración de Página (Selección de Testimonios)
    acf_add_local_field_group(array(
        'key' => 'group_fjp_page_settings',
        'title' => 'Configuración FJP',
        'fields' => array(
            array(
                'key' => 'field_fjp_selected_testimonials',
                'label' => 'Testimonios Destacados',
                'name' => 'fjp_selected_testimonials',
                'type' => 'relationship',
                'instructions' => 'Selecciona qué testimonios mostrar si usas el shortcode [fjp_volunteer_testimonials] en esta página.',
                'required' => 0,
                'post_type' => array(
                    0 => 'fjp_testimonial',
                ),
                'taxonomy' => '',
                'filters' => array(
                    0 => 'search',
                ),
                'elements' => '',
                'min' => '',
                'max' => '',
                'return_format' => 'id',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'page',
                ),
            ),
        ),
        'menu_order' => 10,
        'position' => 'side', // En la barra lateral para no estorbar
    ));

endif;
