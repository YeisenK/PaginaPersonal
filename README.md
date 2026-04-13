# Despliegue en Hostinger

## 1. Requisitos
- Plan con **PHP 8.0+** y **MySQL / MariaDB** (cualquier plan Premium / Business de Hostinger ya los incluye).
- Dominio apuntando a `public_html/`.

## 2. Subir archivos
Sube **todo el contenido** de este directorio al `public_html/` del dominio mediante el **File Manager** de hPanel o por FTP/SFTP. Estructura esperada en el servidor:

```
public_html/
├── index.php                 ← home (PHP: inyecta últimos posts del blog)
├── img/
│   └── icono.png             ← favicon + logo en la nav
├── icpc/
│   ├── icpc.html
│   └── problemset.html
├── blog/
│   ├── index.php             ← listado público paginado
│   └── post.php              ← entrada individual
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── index.php             ← panel (listado + acciones)
│   ├── new.php
│   ├── edit.php
│   ├── delete.php
│   ├── _form.php             ← formulario compartido (no accesible directo)
│   └── setup.php             ← BORRAR tras el primer uso
├── includes/
│   ├── config.php            ← credenciales (editar en el servidor)
│   ├── db.php
│   ├── auth.php
│   ├── markdown.php
│   └── layout.php
├── assets/
│   └── css/site.css          ← estilos compartidos blog + admin
├── db/
│   └── schema.sql
├── .htaccess                 ← seguridad + cache + compresión
└── INSTALL.md                ← este archivo (bloqueado por .htaccess)
```

> Nota: **NO** subas la carpeta `Ejemplo/` al servidor (es material de referencia local).

## 3. Crear la base de datos
1. hPanel → **Databases → MySQL Databases**.
2. Crea una BD y un usuario (anota host, nombre, usuario y contraseña).
3. Abre **phpMyAdmin** sobre esa BD y ejecuta el SQL de `db/schema.sql`.
    - Crea las tablas: `admin_users`, `posts`, `login_attempts`.

## 4. Configurar credenciales
Edita **`includes/config.php`** en el servidor y coloca:
- `db.host`, `db.name`, `db.user`, `db.pass` (datos del paso 3).
- `site_url` — tu dominio final (ej. `https://yeisenk.com`).
- `site_name` — nombre que aparece en títulos y footer.
- `debug` — deja en `false` en producción.
- `session_ttl` — duración de sesión admin (por defecto 2 h).

## 5. Crear usuario admin
1. Visita **una sola vez** `https://tudominio.com/admin/setup.php`.
2. Elige usuario y contraseña (mínimo **12 caracteres** — usa un gestor).
3. **BORRA `admin/setup.php` del servidor** inmediatamente después. El archivo se autobloquea tras crear el primer usuario, pero bórralo de todas formas.

## 6. Probar
- `/` → portfolio (muestra automáticamente las últimas 3 entradas publicadas).
- `/blog/` → listado público paginado.
- `/blog/post.php?slug=...` → entrada individual.
- `/admin/login.php` → login.
- `/admin/` → panel (requiere sesión).
- Crea una entrada, publícala, y verifícala en `/blog/` y en la home.

## 7. HTTPS
Activa el SSL gratuito (Let's Encrypt) en hPanel → **SSL**. Una vez activo, descomenta el bloque de redirección HTTPS al final de `.htaccess`:

```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [R=301,L]
```

## 8. Mantenimiento
- **Cambios al portfolio**: editar `index.php` y subirlo.
    - Añadir un proyecto: copia un bloque `<article class="project-card reveal">…</article>`.
    - Para proyecto destacado añade `featured` a la clase (ocupa 2 columnas y muestra detalles).
    - Para ocupar toda la fila (como ICPC) usa `wide`.
    - Los *chips* de tipo (`featured`, `security`, `mobile`, `trophy`) son clases sobre `.tag-pill`.
- **Nuevos posts**: escríbelos en Markdown desde `/admin/`.
- **Favicon**: reemplaza `img/icono.png` por otro PNG (mismo nombre) para actualizarlo globalmente.
- **Backups**: exporta periódicamente la tabla `posts` desde phpMyAdmin.

## Markdown soportado en el blog
```
# H1 … ###### H6        encabezados
**bold**  *italic*      énfasis
`code`                  código inline
```lang\n…\n```         bloque de código
> quote                 blockquote
- item / 1. item        listas
[texto](url)            enlaces (solo http(s), mailto, rutas internas)
![alt](url)             imágenes (solo http(s) y rutas internas)
---                     regla horizontal
```

HTML crudo del autor se **escapa** (no se interpreta) → sin riesgo de XSS.

## Notas de seguridad
- `includes/config.php` bloqueado por `.htaccess`; además **nunca lo subas a GitHub** (añádelo a `.gitignore`).
- Los accesos directos a `/includes/` y `/db/` devuelven 404.
- Contraseñas con **bcrypt cost 12**.
- Todos los formularios validan **token CSRF** por sesión.
- Cookies de sesión: `HttpOnly`, `SameSite=Lax`, `Secure` bajo HTTPS.
- `session_regenerate_id(true)` en cada login.
- Expiración absoluta de sesión (`session_ttl`).
- **Rate-limit** de login: 10 intentos fallidos → bloqueo 15 min por IP.
- Cabeceras HTTP: `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, `Content-Security-Policy`.
- Todas las queries usan **PDO prepared statements**.
- Markdown pasa por escape previo + allowlist cerrada de tags.

## Problemas frecuentes
- **500 al abrir `/`** → `includes/config.php` mal configurado o la BD no existe todavía. La home se intenta degradar a "sin posts" si la conexión falla, pero si el error persiste activa temporalmente `debug => true` para ver el mensaje.
- **La nav se ve sin logo** → sube `img/icono.png` a la ruta correcta.
- **Las fuentes no cargan** → revisa la CSP en `.htaccess` (ya incluye `fonts.googleapis.com` y `fonts.gstatic.com`).
- **404 en `/admin/`** → comprueba que PHP esté habilitado en ese subdirectorio (debería ser por defecto en Hostinger).
