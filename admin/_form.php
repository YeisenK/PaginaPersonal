<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/markdown.php';
require_once __DIR__ . '/../includes/layout.php';
require_auth();

$editing = isset($_GET['id']);
$post = [
    'id' => 0, 'slug' => '', 'title' => '', 'excerpt' => '',
    'body_md' => '', 'tags' => '', 'status' => 'draft',
];
$error = null;

if ($editing) {
    $id = (int)$_GET['id'];
    $stmt = db()->prepare('SELECT * FROM posts WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) { http_response_code(404); exit('Not found'); }
    $post = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();

    $title   = trim((string)($_POST['title']   ?? ''));
    $slug    = trim((string)($_POST['slug']    ?? ''));
    $excerpt = trim((string)($_POST['excerpt'] ?? ''));
    $body    = (string)($_POST['body_md']       ?? '');
    $tags    = trim((string)($_POST['tags']    ?? ''));
    $status  = $_POST['status'] === 'published' ? 'published' : 'draft';

    if ($title === '' || $body === '') {
        $error = 'Título y contenido son obligatorios.';
    } else {
        if ($slug === '') $slug = slugify($title);
        if (!preg_match('/^[a-z0-9-]{1,96}$/', $slug)) {
            $error = 'Slug inválido (solo a-z, 0-9 y guiones).';
        } else {
            // Unicidad del slug
            $chk = db()->prepare('SELECT id FROM posts WHERE slug = ? AND id <> ? LIMIT 1');
            $chk->execute([$slug, (int)$post['id']]);
            if ($chk->fetch()) {
                $error = 'Ese slug ya está en uso.';
            }
        }
    }

    if (!$error) {
        if ($excerpt === '') $excerpt = md_excerpt($body);
        $tags = preg_replace('/\s*,\s*/', ',', $tags);

        if ($editing) {
            $wasPublished = $post['status'] === 'published';
            $sql = 'UPDATE posts SET slug=?, title=?, excerpt=?, body_md=?, tags=?, status=?';
            $params = [$slug, $title, $excerpt, $body, $tags, $status];
            if ($status === 'published' && !$wasPublished) {
                $sql .= ', published_at = NOW()';
            }
            $sql .= ' WHERE id = ?';
            $params[] = (int)$post['id'];
            db()->prepare($sql)->execute($params);
            header('Location: /admin/edit.php?id=' . (int)$post['id'] . '&ok=1');
            exit;
        } else {
            $pubAt = $status === 'published' ? date('Y-m-d H:i:s') : null;
            $stmt = db()->prepare(
                'INSERT INTO posts (slug, title, excerpt, body_md, tags, status, published_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$slug, $title, $excerpt, $body, $tags, $status, $pubAt]);
            $newId = (int) db()->lastInsertId();
            header('Location: /admin/edit.php?id=' . $newId . '&ok=1');
            exit;
        }
    }

    // Preservar datos en formulario tras error
    $post = array_merge($post, compact('title','slug','excerpt','tags','status') + ['body_md' => $body]);
}

layout_header($editing ? 'Editar entrada' : 'Nueva entrada');
?>
<p><a class="back-link" href="/admin/">← Volver al panel</a></p>
<h1 style="margin-top: 10px;"><?= $editing ? 'Editar entrada' : 'Nueva entrada' ?></h1>

<?php if (!empty($_GET['ok'])): ?><div class="flash ok">Guardado.</div><?php endif; ?>
<?php if ($error): ?><div class="flash err"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="stack">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <div class="field">
    <label>Título</label>
    <input type="text" name="title" required maxlength="200" value="<?= e($post['title']) ?>">
  </div>
  <div class="row">
    <div class="field">
      <label>Slug (URL)</label>
      <input type="text" name="slug" maxlength="96" value="<?= e($post['slug']) ?>" placeholder="se genera del título si se deja vacío">
    </div>
    <div class="field">
      <label>Estado</label>
      <select name="status">
        <option value="draft"     <?= $post['status']==='draft'    ?'selected':'' ?>>Borrador</option>
        <option value="published" <?= $post['status']==='published'?'selected':'' ?>>Publicado</option>
      </select>
    </div>
  </div>
  <div class="field">
    <label>Tags (separados por coma)</label>
    <input type="text" name="tags" maxlength="200" value="<?= e($post['tags']) ?>">
  </div>
  <div class="field">
    <label>Resumen (opcional — se autogenera)</label>
    <input type="text" name="excerpt" maxlength="300" value="<?= e($post['excerpt']) ?>">
  </div>
  <div class="field">
    <label>Contenido (Markdown)</label>
    <textarea name="body_md" required spellcheck="false"><?= e($post['body_md']) ?></textarea>
    <small style="color: var(--muted);">Admite: <code># Heading</code>, <code>**bold**</code>, <code>*italic*</code>, <code>`code`</code>, <code>```lang\n…\n```</code>, listas, citas, enlaces, imágenes. HTML crudo se escapa por seguridad.</small>
  </div>
  <div style="display:flex; gap: 10px;">
    <button class="btn" type="submit"><?= $editing ? 'Guardar cambios' : 'Crear entrada' ?></button>
    <a class="btn ghost" href="/admin/">Cancelar</a>
  </div>
</form>
<?php layout_footer();
