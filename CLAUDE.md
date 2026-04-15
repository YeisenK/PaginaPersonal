# CLAUDE.md — Pagina personal

Sitio web personal de Yeisen Kenneth. PHP puro sin framework, SQLite en local y MySQL en producción (Hostinger).

## Siempre al terminar

**Decir exactamente qué archivos se modificaron.** Sin excepción, aunque sea un cambio de una línea.

## Stack

- **Backend:** PHP 8+ con `declare(strict_types=1)` en todos los archivos
- **BD:** SQLite (local) / MySQL (producción), acceso vía PDO con prepared statements
- **Frontend:** HTML5, CSS3 con variables, JavaScript vanilla — sin frameworks
- **Tipografías:** Syne (títulos), Space Mono (body global), Fira Code (código)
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
--bg:      #080a0f
--bg2:     #0d1117
--surface: #111620   /* fondo de tarjetas, reading-area del blog */
--border:  #1e2736
--accent:  #4af0a0   /* verde principal */
--accent2: #00c4ff
--accent3: #ff6b35   /* peligro / errores */
--text:    #e8edf5
--muted:   #5a6a82
```

## Fuentes — reglas claras

- **Títulos** (`h1`–`h4`): Syne (ya en `layout_header`)
- **Texto general / UI / admin**: Space Mono (heredado del `body`)
- **Código** (`code`, `pre`) y **editor de contenido admin**: Fira Code con ligaduras
- **Prosa del blog** (`.reading-area .prose`): Space Mono (fuente del body, no cambiar a otra)
- No usar Inter ni otras fuentes sans-serif — el sitio es intencionalmente monoespaciado

## Editor de contenido (`admin/_form.php`)

Implementado con **textarea + JavaScript vanilla puro**. No usar librerías externas (CodeMirror, etc.) — fallan desde CDN y rompen todo silenciosamente.

Comportamiento requerido:
- `Tab` → insertar 4 espacios, **nunca** mover el foco fuera del textarea
- `Shift+Tab` → quitar hasta 4 espacios al inicio de la línea
- `Ctrl+B` / `Ctrl+I` → negrita / cursiva
- Botones de toolbar: `mousedown + preventDefault` para no robar foco + guardar posición en `blur` para restaurarla
- Los botones deben funcionar aunque el textarea no esté activamente enfocado

## Blog — `post.php`

- Fondo de `.reading-area`: `#111620` (var `--surface`)
- Código (`code`, `pre`) usa Fira Code
- El resto del texto usa Space Mono heredado — no sobreescribir `font-family` en `.prose`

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
