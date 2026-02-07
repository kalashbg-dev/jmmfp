<?php
/**
 * Snippet Name: 03 - Motor Lógico y Shortcodes
 * Description: Contiene la lógica de los bucles, formularios y contadores.
 * Author: FJP Tech
 * Version: 1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * 1. Shortcode: Noticias (News Loop)
 * Uso: [fjp_news_loop posts="3"]
 */
function fjp_shortcode_news_loop( $atts ) {
    $atts = shortcode_atts( array(
        'posts' => 3,
    ), $atts );

    $args = array(
        'post_type'      => 'fjp_news',
        'posts_per_page' => intval( $atts['posts'] ),
        'status'         => 'publish',
    );

    $query = new WP_Query( $args );
    $output = '<div class="fjp-news-grid">';

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
            $date = get_the_date( 'd M, Y' );
            $link = get_permalink();

            $output .= '<article class="fjp-card fjp-news-card">';
            if ( $thumb_url ) {
                $output .= '<div class="fjp-card-image" style="background-image: url(' . esc_url( $thumb_url ) . ');"><a href="' . esc_url( $link ) . '" class="fjp-card-link"></a></div>';
            }
            $output .= '<div class="fjp-card-content">';
            $output .= '<span class="fjp-meta-date">' . esc_html( $date ) . '</span>';
            $output .= '<h3><a href="' . esc_url( $link ) . '">' . get_the_title() . '</a></h3>';
            $output .= '<p>' . get_the_excerpt() . '</p>';
            $output .= '<a href="' . esc_url( $link ) . '" class="fjp-read-more">Leer más &rarr;</a>';
            $output .= '</div>';
            $output .= '</article>';
        }
        wp_reset_postdata();
    } else {
        $output .= '<p>No hay noticias recientes.</p>';
    }

    $output .= '</div>';
    return $output;
}
add_shortcode( 'fjp_news_loop', 'fjp_shortcode_news_loop' );

/**
 * 2. Shortcode: Testimonios (General Loop)
 * Uso: [fjp_testimonials_loop posts="3"]
 */
function fjp_shortcode_testimonials_loop( $atts ) {
    $atts = shortcode_atts( array(
        'posts' => 3,
    ), $atts );

    $args = array(
        'post_type'      => 'fjp_testimonial',
        'posts_per_page' => intval( $atts['posts'] ),
        'status'         => 'publish',
    );

    return fjp_render_testimonials( $args );
}
add_shortcode( 'fjp_testimonials_loop', 'fjp_shortcode_testimonials_loop' );

/**
 * 3. Shortcode: Testimonios de Voluntariado (Específicos)
 * Uso: [fjp_volunteer_testimonials]
 * Lógica: Busca si hay testimonios seleccionados en ACF para la página actual.
 */
function fjp_shortcode_volunteer_testimonials() {
    // Intentar obtener testimonios seleccionados manualmente
    $selected_ids = get_field( 'fjp_selected_testimonials' );

    if ( $selected_ids ) {
        $args = array(
            'post_type'      => 'fjp_testimonial',
            'post__in'       => $selected_ids,
            'orderby'        => 'post__in', // Mantener orden manual
            'posts_per_page' => -1,
        );
    } else {
        // Fallback: Mostrar los últimos 3
        $args = array(
            'post_type'      => 'fjp_testimonial',
            'posts_per_page' => 3,
            'orderby'        => 'rand', // Aleatorio para variedad
        );
    }

    return fjp_render_testimonials( $args );
}
add_shortcode( 'fjp_volunteer_testimonials', 'fjp_shortcode_volunteer_testimonials' );

// Helper function para renderizar testimonios
function fjp_render_testimonials( $query_args ) {
    $query = new WP_Query( $query_args );
    $output = '<div class="fjp-testimonials-grid">';

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $role = get_field( 'fjp_testimonial_role' );
            $thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' );

            $output .= '<div class="fjp-testimonial-card">';
            if ( $thumb_url ) {
                $output .= '<img src="' . esc_url( $thumb_url ) . '" alt="' . esc_attr( get_the_title() ) . '" class="fjp-testimonial-avatar">';
            }
            $output .= '<div class="fjp-testimonial-content">';
            $output .= '<div class="fjp-quote-icon">❝</div>';
            $output .= '<div class="fjp-testimonial-text">' . wpautop( get_the_content() ) . '</div>';
            $output .= '<h4 class="fjp-testimonial-author">' . get_the_title() . '</h4>';
            if ( $role ) {
                $output .= '<span class="fjp-testimonial-role">' . esc_html( $role ) . '</span>';
            }
            $output .= '</div>';
            $output .= '</div>';
        }
        wp_reset_postdata();
    }

    $output .= '</div>';
    return $output;
}

/**
 * 4. Shortcode: Alianzas
 * Uso: [fjp_alliances_loop]
 */
function fjp_shortcode_alliances_loop() {
    $args = array(
        'post_type'      => 'fjp_alliance',
        'posts_per_page' => -1,
        'status'         => 'publish',
    );

    $query = new WP_Query( $args );
    $output = '<div class="fjp-alliances-wrapper">';

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $url = get_field( 'fjp_alliance_url' );
            $thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'medium' );

            if ( $thumb_url ) {
                $item = '<img src="' . esc_url( $thumb_url ) . '" alt="' . esc_attr( get_the_title() ) . '" class="fjp-alliance-logo">';

                if ( $url ) {
                    $item = '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . $item . '</a>';
                }

                $output .= '<div class="fjp-alliance-item">' . $item . '</div>';
            }
        }
        wp_reset_postdata();
    }

    $output .= '</div>';
    return $output;
}
add_shortcode( 'fjp_alliances_loop', 'fjp_shortcode_alliances_loop' );

/**
 * 5. Shortcode: Contador de Impacto
 * Uso: [fjp_impact_counter number="5000" text="Voluntarios"]
 */
function fjp_shortcode_impact_counter( $atts ) {
    $atts = shortcode_atts( array(
        'number' => '100',
        'text'   => 'Impacto',
        'symbol' => '+',
    ), $atts );

    $output  = '<div class="fjp-counter-item">';
    $output .= '<div class="fjp-counter-number" data-target="' . esc_attr( intval( $atts['number'] ) ) . '">0</div>';
    $output .= '<div class="fjp-counter-symbol">' . esc_html( $atts['symbol'] ) . '</div>';
    $output .= '<div class="fjp-counter-label">' . esc_html( $atts['text'] ) . '</div>';
    $output .= '</div>';

    return $output;
}
add_shortcode( 'fjp_impact_counter', 'fjp_shortcode_impact_counter' );

/**
 * 6. Shortcode: Formulario de Voluntariado
 * Uso: [fjp_volunteer_form]
 */
function fjp_shortcode_volunteer_form() {
    ob_start();

    // Mostrar mensaje de éxito/error si existe en la URL
    if ( isset( $_GET['fjp_sent'] ) && $_GET['fjp_sent'] == '1' ) {
        echo '<div class="fjp-alert fjp-alert-success">¡Gracias! Tu solicitud ha sido enviada correctamente.</div>';
    }
    ?>
    <form action="" method="post" class="fjp-form">
        <?php wp_nonce_field( 'fjp_volunteer_action' ); ?>

        <div class="fjp-form-group">
            <label for="fjp_name">Nombre Completo *</label>
            <input type="text" name="fjp_name" id="fjp_name" required>
        </div>

        <div class="fjp-form-row">
            <div class="fjp-form-group">
                <label for="fjp_email">Correo Electrónico *</label>
                <input type="email" name="fjp_email" id="fjp_email" required>
            </div>
            <div class="fjp-form-group">
                <label for="fjp_phone">Teléfono *</label>
                <input type="tel" name="fjp_phone" id="fjp_phone" required>
            </div>
        </div>

        <div class="fjp-form-group">
            <label for="fjp_interests">¿Por qué quieres ser voluntario? / Intereses</label>
            <textarea name="fjp_interests" id="fjp_interests" rows="4"></textarea>
        </div>

        <button type="submit" name="fjp_volunteer_submit" class="fjp-button fjp-button-primary">Enviar Solicitud</button>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode( 'fjp_volunteer_form', 'fjp_shortcode_volunteer_form' );

/**
 * 7. Shortcode: Formulario de Contacto
 * Uso: [fjp_contact_form]
 */
function fjp_shortcode_contact_form() {
    ob_start();

    if ( isset( $_GET['fjp_contact_sent'] ) && $_GET['fjp_contact_sent'] == '1' ) {
        echo '<div class="fjp-alert fjp-alert-success">¡Gracias! Hemos recibido tu mensaje.</div>';
    }
    ?>
    <form action="" method="post" class="fjp-form">
        <?php wp_nonce_field( 'fjp_contact_action' ); ?>

        <div class="fjp-form-group">
            <label for="fjp_c_name">Nombre *</label>
            <input type="text" name="fjp_c_name" id="fjp_c_name" required>
        </div>

        <div class="fjp-form-group">
            <label for="fjp_c_email">Correo Electrónico *</label>
            <input type="email" name="fjp_c_email" id="fjp_c_email" required>
        </div>

        <div class="fjp-form-group">
            <label for="fjp_c_message">Mensaje *</label>
            <textarea name="fjp_c_message" id="fjp_c_message" rows="5" required></textarea>
        </div>

        <button type="submit" name="fjp_contact_submit" class="fjp-button fjp-button-secondary">Enviar Mensaje</button>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode( 'fjp_contact_form', 'fjp_shortcode_contact_form' );


/**
 * LOGICA DE PROCESAMIENTO DE FORMULARIOS (HOOK INIT)
 */
function fjp_handle_forms_processing() {

    // 1. Procesar Voluntariado
    if ( isset( $_POST['fjp_volunteer_submit'] ) ) {
        if ( ! wp_verify_nonce( $_POST['_wpnonce'], 'fjp_volunteer_action' ) ) {
            return;
        }

        $name = sanitize_text_field( $_POST['fjp_name'] );
        $email = sanitize_email( $_POST['fjp_email'] );
        $phone = sanitize_text_field( $_POST['fjp_phone'] );
        $interests = sanitize_textarea_field( $_POST['fjp_interests'] );

        // Crear post 'fjp_volunteer'
        $post_id = wp_insert_post( array(
            'post_title'   => $name . ' - ' . date('Y-m-d H:i'),
            'post_content' => $interests,
            'post_status'  => 'private', // Privado
            'post_type'    => 'fjp_volunteer',
        ));

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            // Guardar campos ACF
            update_field( 'fjp_vol_email', $email, $post_id );
            update_field( 'fjp_vol_phone', $phone, $post_id );
            update_field( 'fjp_vol_interests', $interests, $post_id );

            // Enviar Correo al Admin
            $admin_email = get_option( 'admin_email' );
            $subject = 'Nueva Solicitud de Voluntariado: ' . $name;
            $message = "Nombre: $name\nEmail: $email\nTeléfono: $phone\nIntereses:\n$interests";
            wp_mail( $admin_email, $subject, $message );

            // Redirigir
            wp_redirect( add_query_arg( 'fjp_sent', '1' ) );
            exit;
        }
    }

    // 2. Procesar Contacto
    if ( isset( $_POST['fjp_contact_submit'] ) ) {
        if ( ! wp_verify_nonce( $_POST['_wpnonce'], 'fjp_contact_action' ) ) {
            return;
        }

        $name = sanitize_text_field( $_POST['fjp_c_name'] );
        $email = sanitize_email( $_POST['fjp_c_email'] );
        $msg_content = sanitize_textarea_field( $_POST['fjp_c_message'] );

        // Enviar Correo al Admin
        $admin_email = get_option( 'admin_email' );
        $subject = 'Nuevo Mensaje de Contacto: ' . $name;
        $message = "De: $name <$email>\n\nMensaje:\n$msg_content";

        $headers = array('Reply-To: ' . $name . ' <' . $email . '>');

        wp_mail( $admin_email, $subject, $message, $headers );

        // Redirigir
        wp_redirect( add_query_arg( 'fjp_contact_sent', '1' ) );
        exit;
    }
}
add_action( 'init', 'fjp_handle_forms_processing' );
