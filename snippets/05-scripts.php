<?php
/**
 * Snippet Name: 05 - Scripts Frontend (JS)
 * Description: Inyecta el JavaScript para animaciones y funcionalidades interactivas.
 * Author: FJP Tech
 * Version: 1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

function fjp_frontend_scripts() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {

        // --- 1. Animación de Contadores de Impacto ---
        const counters = document.querySelectorAll('.fjp-counter-number');

        if (counters.length > 0) {
            // Verificar soporte de IntersectionObserver
            if ('IntersectionObserver' in window) {
                const observerOptions = {
                    threshold: 0.5
                };

                const counterObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const counter = entry.target;
                            const target = parseInt(counter.getAttribute('data-target'));
                            const duration = 2000; // Duración deseada en ms
                            const frames = 100; // Cantidad de actualizaciones visuales
                            const increment = target / frames;
                            const intervalTime = duration / frames;

                            let current = 0;

                            let timer = setInterval(() => {
                                current += increment;

                                if (current >= target) {
                                    current = target;
                                    clearInterval(timer);
                                }

                                // Redondear y formatear
                                counter.innerText = Math.floor(current).toLocaleString();
                            }, intervalTime);

                            observer.unobserve(counter);
                        }
                    });
                }, observerOptions);

                counters.forEach(counter => {
                    counterObserver.observe(counter);
                });
            } else {
                // Fallback para navegadores antiguos: mostrar número final directamente
                counters.forEach(counter => {
                    const target = counter.getAttribute('data-target');
                    counter.innerText = parseInt(target).toLocaleString();
                });
            }
        }

       // --- 2. Validación Simple de Formularios (Mejora UX) ---
       const forms = document.querySelectorAll('.fjp-form');
       forms.forEach(form => {
           form.addEventListener('submit', function(e) {
               // Evitar doble envío
               const btn = form.querySelector('button[type="submit"]');
               if(btn && !btn.disabled) {
                   // Guardar texto original
                   const originalText = btn.innerText;
                   btn.innerText = 'Enviando...';
                   btn.disabled = true;
                   btn.style.opacity = '0.7';

                   // Si el formulario no se envía en 5 segs (error red), restaurar
                   setTimeout(() => {
                       if(btn.disabled) { // Si sigue deshabilitado
                           btn.disabled = false;
                           btn.innerText = originalText;
                           btn.style.opacity = '1';
                       }
                   }, 8000);
               }
           });
       });

    });
    </script>
    <?php
}
add_action( 'wp_footer', 'fjp_frontend_scripts' );
