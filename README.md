# Simple Login Modal

Show a login dialog with a standard login link fallback.

[Carlos Martínez Romero](https://carlosmr.com) · GPL-2.0-or-later · WordPress 6.0+ · PHP 7.4+

## Uso

Inserta `[cmr_login label="Entrar"]` en un bloque de shortcode. Prueba como visitante. Al iniciar sesión desaparece.

Instala el ZIP individual desde Plugins → Añadir plugin → Subir plugin. Para usar el código fuente, copia la carpeta del plugin en `wp-content/plugins/simple-login-modal/`. No requiere compilación. Prueba primero en una web aislada.

## Usage and limitations

Insert [cmr_login] or [cmr_login label="Access"]. Visitors can reset their password or open the standard login screen. Uses the WordPress login endpoint. Test two-factor and captcha integrations separately. Use the standard login link if an extra authentication step requires the full login screen. Style .cmr-login in your theme.

## Distribución

La versión 1.0.0 contiene el plugin y catálogos de español. El dominio de traducción es **simple-login-modal**. El ZIP instalable debe tener una única carpeta raíz con ese nombre y excluir los archivos de desarrollo de .distignore. Conserva los archivos de licencia y las traducciones. Consulta [readme.txt](readme.txt) para los requisitos y el historial.

## Verificación

Comprueba activación y desactivación por separado, acceso con perfiles diferentes, traducciones y comportamiento con el tema activo. Repite Plugin Check con cada versión. No utilices datos reales para los ejemplos.
