# CLAUDE.md — Pagina personal

Sitio web personal de Yeisen Kenneth. PHP puro sin framework, SQLite en local y MySQL en producción (Hostinger).

## Siempre al terminar

**Decir exactamente qué archivos se modificaron.** Sin excepción, aunque sea un cambio de una línea.

## Stack

- **Backend:** PHP 8+ con `declare(strict_types=1)` en todos los archivos
- **BD:** SQLite (local) / MySQL (producción), acceso vía PDO con prepared statements
- **Frontend:** HTML5, CSS3 con variables, JavaScript vanilla — sin frameworks
- **Tipografías:** JetBrains Mono en todo el sitio público; el admin usa Syne, Space Mono y Fira Code
- **Sin dependencias de CDN** para funcionalidad crítica — el editor de contenido aprendió esto por las malas (CodeMirror desde CDN falló repetidamente)

## Estructura clave

```
admin/_form.php     # formulario nueva/editar entrada (editor de contenido)
admin/edit.php      # carga _form.php en modo edición
admin/new.php       # carga _form.php en modo nuevo
blog/post.php       # vista de entrada individual
blog/index.php      # listado paginado
includes/layout.php # layout_header() / layout_footer()
includes/markdown.php # procesador Markdown propio (sin dependencias)
assets/css/site.css # estilos globales compartidos
```

## Paleta de colores

```css
--bg:      #1e1f21
--bg2:     #2b2d30   /* paneles de capturas */
--surface: #242528   /* reading-area del blog */
--border:  #3b3d40
--accent:  #a9c4dc   /* enlaces y botones, único color */
--accent3: #f0a195   /* peligro / errores */
--text:    #e7e7e5
--muted:   #a6a8aa
--code-bg: #18191b   /* bloques de código */
```

El admin conserva su paleta y sus fuentes con `body.admin` en `site.css`.

## Fuentes — reglas claras

- **Sitio público** (títulos, texto y código): JetBrains Mono, pesos 400 y 700, sin ligaduras salvo en código
- **Admin**: Syne en títulos, Space Mono en texto, Fira Code con ligaduras en código y editor de contenido
- Usar `--font`, `--font-title` y `--font-code`, no nombres de fuente sueltos en `site.css`
- No usar Inter ni otras fuentes sans-serif — el sitio es intencionalmente monoespaciado

## Inicio (`index.php`)

- Proyectos y herramientas viven en `$projects` y `$tools`; de ahí salen la página y la vista Markdown (`/?view=md`)
- Trama es de código cerrado: no enlazar su repositorio ni mostrar código. Las capturas usan datos de ejemplo y sin fotos de personas. Kubernetes está diseñado, no implementado
- La muestra de Juglar usa `assets/audio/juglar-{es,en}.mp3`; el guion y los tiempos de cada línea están en `$sample`
- El botón de Silex cifra el párrafo con AES-256-GCM real (Web Crypto); sin soporte, queda oculto

## Editor de contenido (`admin/_form.php`)

Implementado con **textarea + JavaScript vanilla puro**. No usar librerías externas (CodeMirror, etc.) — fallan desde CDN y rompen todo silenciosamente.

Comportamiento requerido:
- `Tab` → insertar 4 espacios, **nunca** mover el foco fuera del textarea
- `Shift+Tab` → quitar hasta 4 espacios al inicio de la línea
- `Ctrl+B` / `Ctrl+I` → negrita / cursiva
- Botones de toolbar: `mousedown + preventDefault` para no robar foco + guardar posición en `blur` para restaurarla
- Los botones deben funcionar aunque el textarea no esté activamente enfocado

## Blog — `post.php`

- `&view=md` muestra la entrada en Markdown
- `blog/og.php?slug=` genera la imagen para compartir con GD y `assets/fonts/`; sin GD redirige al icono
- Fondo de `.reading-area`: `var(--surface)`
- Código (`code`, `pre`) usa `var(--font-code)`
- El resto del texto hereda la fuente del `body` — no sobreescribir `font-family` en `.prose`

## Convenciones PHP

- `e()` para escapar output HTML (definida en `layout.php`)
- `db()` singleton PDO (en `includes/db.php`)
- `require_auth()` al inicio de cada página admin
- `csrf_token()` / `csrf_require()` en todos los formularios POST
- Nunca permitir HTML crudo del autor — el Markdown pasa por escape previo

## Lo que NO hacer

- No agregar librerías desde CDN para funcionalidad del editor
- No cambiar la fuente del cuerpo de las entradas del blog a sans-serif
- No crear helpers o abstracciones para operaciones de una sola vez
- No agregar comentarios donde la lógica sea evidente
