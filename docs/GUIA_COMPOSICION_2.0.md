# Manual de Construcción y Composición: Proyecto Web FJP 2.0

Este documento es la guía definitiva para construir, configurar y mantener el sitio web de la **Fundación Juventud Progresista (FJP)**. Sigue estos pasos para replicar el diseño y funcionalidad utilizando WordPress, Astra y los Snippets proporcionados.

---

## 1. Requisitos Previos

Asegúrate de tener instalado y activado lo siguiente:

1.  **WordPress** (versión actual).
2.  **Tema**: Astra (Gratuito).
3.  **Plugins**:
    *   **Advanced Custom Fields (ACF)** (Gratuito o PRO).
    *   **Code Snippets** (Para inyectar la lógica PHP sin editar archivos del tema).
    *   **Editor de Bloques (Gutenberg)** (Nativo de WP).

### Paleta de Colores Oficial

Configura estos colores en **Apariencia > Personalizar > Global > Colores** para que estén disponibles en el editor:

*   **Primario (Rosa Vibrante)**: `#F2385A`
*   **Secundario (Rosa Suave)**: `#D95F76`
*   **Acento (Turquesa)**: `#5BD9D9`
*   **Éxito/Verde**: `#56BF66`
*   **Texto Principal**: `#333333`
*   **Fondo Claro**: `#F2F2F2`
*   **Blanco Puro**: `#FFFFFF`

---

## 2. Instalación de la Lógica (Snippets)

En lugar de subir un tema hijo complejo, hemos modularizado todo el código.

1.  Ve a **Fragmentos de Código (Snippets) > Añadir Nuevo**.
2.  Crea un snippet para cada archivo de la carpeta `snippets/` entregada:
    *   `01 - CPTs y Taxonomías`: Copia el contenido de `01-cpt-taxonomies.php`.
    *   `02 - Campos ACF`: Copia el contenido de `02-acf-fields.php`.
    *   `03 - Motor Lógico`: Copia el contenido de `03-logic-shortcodes.php`.
    *   `05 - Scripts JS`: Copia el contenido de `05-scripts.php`.
3.  **Importante**: Para los estilos CSS (`04-styles.css`), pégalos en **Apariencia > Personalizar > CSS Adicional**.

Una vez activados, verás nuevos menús en tu panel: "Noticias", "Testimonios", "Alianzas", "Voluntarios".

---

## 3. Configuración del Pie de Página (Footer)

El diseño requiere un footer moderno de 3 filas. Astra facilita esto desde el Personalizador.

1.  Ve a **Apariencia > Personalizar > Maquetador de pies de página**.
2.  Verás 3 filas disponibles (Arriba, Principal, Abajo).

### Fila Superior: Aliados y Certificaciones
*   **Disposición**: 1 Columna (ancho completo) o Flex.
*   **Contenido**: Arrastra un widget "HTML 1" o "Editor de Bloques".
*   **Código Sugerido**:
    ```html
    <div class="fjp-footer-logos">
       <a href="#"><img src="https://via.placeholder.com/100x40?text=Visa" alt="Visa"></a>
       <a href="#"><img src="https://via.placeholder.com/100x40?text=Mastercard" alt="Mastercard"></a>
       <a href="#"><img src="https://via.placeholder.com/100x40?text=Certificado" alt="ISO"></a>
       <!-- Añade más logos de aliados aquí -->
    </div>
    ```
*   **Estilo**: Fondo oscuro (`#222`). El CSS global (`.fjp-footer-logos`) se encargará de ponerlos en blanco y negro y darles brillo al pasar el mouse.

### Fila Central: Widgets Principales
*   **Disposición**: 4 Columnas.
*   **Columna 1 (Info)**: Widget de Texto/Imagen con el Logo de FJP y una breve descripción.
*   **Columna 2 (Enlaces)**: Widget "Menú de Navegación" (selecciona tu menú de footer).
*   **Columna 3 (Contacto)**: Widget de Texto.
    *   Teléfono: +123 456 7890
    *   Email: contacto@fjp.org
*   **Columna 4 (Redes/Boletín)**: Widget de Iconos Sociales (Nativo de Astra).

### Fila Inferior: Copyright
*   **Disposición**: 1 Columna.
*   **Contenido**: Widget "Copyright".
*   **Texto**: `Copyright © [current_year] Fundación Juventud Progresista. Todos los derechos reservados.`
*   **Estilo**: Fondo Negro (`#000`), Texto Gris.

---

## 4. Construcción de Páginas (Paso a Paso)

A continuación, cómo componer cada página usando el editor nativo de WordPress.

### A. Página de Inicio (Home)

1.  **Sección Hero (Portada)**
    *   Añade un bloque **Fondo (Cover)** o **Grupo**.
    *   Sube una imagen emotiva de fondo.
    *   Ajuste: "Ancho completo".
    *   Superposición: Color Negro al 50%.
    *   Dentro, añade:
        *   **Encabezado (H1)**: "Transformando Vidas, Construyendo Futuro". Color: Blanco.
        *   **Párrafo**: Texto introductorio breve. Color: Blanco.
        *   **Botones**: Bloque de Botones.
            *   Botón 1: "Hazte Voluntario". Enlace a `/voluntariado`. Estilo: Relleno. Clase CSS adicional: `fjp-button-primary`.
            *   Botón 2: "Donar Ahora". Enlace a `/donaciones`. Estilo: Borde. Clase CSS: `fjp-button-secondary`.

2.  **Contador de Impacto**
    *   Añade un bloque **Fondo** o **Grupo** con color de fondo `#F2F2F2`.
    *   Clase CSS adicional: `fjp-section-padding`.
    *   Añade un bloque **Columnas** (3 columnas).
    *   En cada columna, inserta un **Shortcode**:
        *   Col 1: `[fjp_impact_counter number="150" text="Voluntarios Activos" symbol="+"]`
        *   Col 2: `[fjp_impact_counter number="5000" text="Vidas Impactadas" symbol="+"]`
        *   Col 3: `[fjp_impact_counter number="12" text="Años de Servicio" symbol=""]`

3.  **Misión (Quiénes Somos Resumen)**
    *   Bloque **Medios y Texto**.
    *   Imagen a la izquierda (foto del equipo).
    *   Texto a la derecha: Título "Nuestra Misión" y párrafo descriptivo.

4.  **Últimas Noticias**
    *   Bloque **Encabezado (H2)**: "Actualidad FJP". Alineación Centro.
    *   Bloque **Shortcode**: `[fjp_news_loop posts="3"]`

### B. Página de Voluntariado

1.  **Hero**: Similar al Inicio, pero con título "Únete a Nuestra Causa".
2.  **Beneficios (Por qué ser voluntario)**
    *   Bloque **Columnas** (3 columnas).
    *   En cada columna: Imagen (icono) + Encabezado H4 + Párrafo corto.
    *   Añade la clase `fjp-card` al bloque de *Grupo* dentro de cada columna para dar efecto de tarjeta.
3.  **Testimonios de Voluntarios**
    *   Asegúrate de haber creado testimonios en el admin y haber llenado el campo "Cargo/Rol".
    *   (Opcional) En la edición de la página (barra lateral derecha), busca "Configuración FJP" y selecciona testimonios específicos.
    *   Bloque **Shortcode**: `[fjp_volunteer_testimonials]`
4.  **Formulario de Inscripción**
    *   Bloque **Fondo/Grupo** con color suave.
    *   Bloque **Encabezado**: "Inscríbete Hoy".
    *   Bloque **Shortcode**: `[fjp_volunteer_form]`

### C. Página de Contacto

1.  **Encabezado Simple**: Título "Contáctanos".
2.  **Diseño de 2 Columnas**:
    *   **Izquierda (Info)**:
        *   H3 "Información de Contacto".
        *   Lista de iconos con Texto:
            *   📍 Calle Falsa 123, Ciudad.
            *   📞 +1 234 567 890
            *   ✉️ contacto@fjp.org
    *   **Derecha (Formulario)**:
        *   Bloque **Shortcode**: `[fjp_contact_form]`

### D. Página Quiénes Somos

1.  **Historia**: Bloque de texto narrativo.
2.  **Valores**: Grid de 3 columnas. Usa la clase `fjp-card` para resaltar cada valor (Solidaridad, Pasión, Integridad).
3.  **Nuestros Aliados**:
    *   Bloque **Encabezado**: "Confían en Nosotros".
    *   Bloque **Shortcode**: `[fjp_alliances_loop]`

---

## 5. Guía de Estilos (Clases CSS)

Utiliza estas clases en el campo "Avanzado > Clase CSS adicional" de cualquier bloque de Gutenberg para aplicar estilos personalizados.

| Clase | Descripción | Uso Recomendado |
| :--- | :--- | :--- |
| `fjp-button-primary` | Botón Rosa Vibrante | Botones de llamada a la acción principal. |
| `fjp-button-secondary` | Botón Turquesa | Botones secundarios o de información. |
| `fjp-card` | Tarjeta blanca con sombra | Aplícalo a "Grupos" para crear contenedores destacados. |
| `fjp-section-padding` | Padding vertical (80px) | Aplícalo a "Grupos" o "Fondos" para dar aire entre secciones. |
| `fjp-text-primary` | Texto color Rosa | Para resaltar palabras clave o subtítulos. |
| `fjp-animate-fadein` | Animación de entrada | Aplícalo a elementos que quieras que aparezcan suavemente. |

---

## 6. Solución de Problemas Frecuentes

*   **Los contadores no se mueven**: Asegúrate de que el snippet `05 - Scripts Frontend` esté activo y que el footer de la página se esté cargando (ya que el script se inyecta ahí).
*   **El formulario no envía correos**: Verifica que tu servidor tenga configurado `wp_mail` (o usa un plugin SMTP). Revisa la carpeta de Spam.
*   **Las columnas se ven mal en móvil**: Usa las opciones de "Apilar en móvil" del bloque de Columnas de Gutenberg. El CSS `fjp-form-row` ya maneja la responsividad del formulario.
*   **No veo los campos ACF**: Asegúrate de que el snippet `02 - Campos ACF` esté activo. No necesitas importar nada, el código lo hace todo.

---

**Nota Final**: Este sistema es "Self-Contained". Si en el futuro cambias de tema (ej: de Astra a GeneratePress), solo necesitarás reconfigurar el header/footer, pero todo el contenido, shortcodes y estilos seguirán funcionando gracias a los snippets.
