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
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  #body-md-raw {
    min-height: 520px;
    resize: vertical;
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-variant-ligatures: common-ligatures;
    font-size: 0.95rem;
    line-height: 1.7;
    letter-spacing: 0.01em;
    tab-size: 4;
    white-space: pre;
    overflow-wrap: normal;
    overflow-x: auto;
  }
  .cm-toolbar {
    display: flex; gap: 4px; flex-wrap: wrap;
    padding: 6px 0 8px;
  }
  .cm-btn {
    padding: 4px 10px;
    border: 1px solid var(--border);
    background: var(--surface);
    color: var(--muted);
    font-family: 'Space Mono', monospace;
    font-size: 0.75rem;
    border-radius: 3px;
    cursor: pointer;
    transition: border-color 0.15s, color 0.15s;
    letter-spacing: 0.03em;
    user-select: none;
  }
  .cm-btn:hover { border-color: var(--accent); color: var(--accent); }
  .cm-btn.sep { border: 0; background: 0; color: var(--dim); padding: 0 4px; cursor: default; }
  .field textarea[name="excerpt"] { min-height: unset; resize: vertical; }

  /* Guía rápida */
  .md-guide {
    margin-top: 8px;
    border: 1px solid var(--border);
    border-radius: 4px;
    background: var(--surface);
  }
  .md-guide summary {
    padding: 8px 12px;
    cursor: pointer;
    font-size: 0.78rem;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    user-select: none;
  }
  .md-guide summary:hover { color: var(--accent); }
  .md-guide-body {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    padding: 12px 16px 16px;
    border-top: 1px solid var(--border);
  }
  .md-guide-col strong {
    display: block;
    font-size: 0.72rem;
    color: var(--accent);
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 8px;
  }
  .md-guide-col table { border-collapse: collapse; width: 100%; }
  .md-guide-col td {
    padding: 3px 8px 3px 0;
    font-size: 0.78rem;
    color: var(--muted);
    vertical-align: middle;
  }
  .md-guide-col td:first-child { white-space: nowrap; }
  .md-guide-col code {
    background: var(--bg2);
    border: 1px solid var(--border);
    padding: 1px 5px;
    border-radius: 3px;
    font-family: 'Fira Code', monospace;
    font-size: 0.78rem;
    color: var(--accent);
  }
  kbd {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-bottom-width: 2px;
    padding: 1px 6px;
    border-radius: 3px;
    font-family: 'Space Mono', monospace;
    font-size: 0.75rem;
    color: var(--text);
  }
  @media (max-width: 600px) {
    .md-guide-body { grid-template-columns: 1fr; }
  }
</style>

<p><a class="back-link" href="/admin/">← Volver al panel</a></p>
<h1 style="margin-top: 10px;"><?= $editing ? 'Editar entrada' : 'Nueva entrada' ?></h1>

<?php if (!empty($_GET['ok'])): ?><div class="flash ok">Guardado.</div><?php endif; ?>
<?php if ($error): ?><div class="flash err"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="stack" id="post-form">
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
    <textarea name="excerpt" maxlength="300" rows="2" style="min-height:unset; height:64px;"><?= e($post['excerpt']) ?></textarea>
  </div>
  <div class="field">
    <label>Contenido (Markdown)</label>
    <div class="cm-toolbar">
      <button type="button" tabindex="-1" class="cm-btn" data-action="bold"      title="Ctrl+B"><b>B</b></button>
      <button type="button" tabindex="-1" class="cm-btn" data-action="italic"    title="Ctrl+I"><i>I</i></button>
      <button type="button" tabindex="-1" class="cm-btn" data-action="strike"    title="Tachado">~~S~~</button>
      <span class="cm-btn sep">|</span>
      <button type="button" tabindex="-1" class="cm-btn" data-action="h1"        title="Heading 1">H1</button>
      <button type="button" tabindex="-1" class="cm-btn" data-action="h2"        title="Heading 2">H2</button>
      <button type="button" tabindex="-1" class="cm-btn" data-action="h3"        title="Heading 3">H3</button>
      <span class="cm-btn sep">|</span>
      <button type="button" tabindex="-1" class="cm-btn" data-action="code"      title="Código inline">`code`</button>
      <button type="button" tabindex="-1" class="cm-btn" data-action="codeblock" title="Bloque de código">```</button>
      <span class="cm-btn sep">|</span>
      <button type="button" tabindex="-1" class="cm-btn" data-action="link"      title="Enlace">[url]</button>
      <button type="button" tabindex="-1" class="cm-btn" data-action="img"       title="Imagen">img</button>
      <button type="button" tabindex="-1" class="cm-btn" data-action="quote"     title="Cita">&gt;</button>
      <span class="cm-btn sep">|</span>
      <button type="button" tabindex="-1" class="cm-btn" data-action="ul"        title="Lista sin orden">• ul</button>
      <button type="button" tabindex="-1" class="cm-btn" data-action="ol"        title="Lista numerada">1. ol</button>
      <button type="button" tabindex="-1" class="cm-btn" data-action="hr"        title="Línea horizontal">—</button>
    </div>
    <textarea id="body-md-raw" name="body_md" required spellcheck="false"><?= e($post['body_md']) ?></textarea>
    <details class="md-guide">
      <summary>Guía rápida</summary>
      <div class="md-guide-body">
        <div class="md-guide-col">
          <strong>Markdown</strong>
          <table>
            <tr><td><code># Título</code></td><td>Encabezado H1</td></tr>
            <tr><td><code>## Título</code></td><td>Encabezado H2</td></tr>
            <tr><td><code>### Título</code></td><td>Encabezado H3</td></tr>
            <tr><td><code>**texto**</code></td><td><strong>Negrita</strong></td></tr>
            <tr><td><code>*texto*</code></td><td><em>Cursiva</em></td></tr>
            <tr><td><code>~~texto~~</code></td><td><s>Tachado</s></td></tr>
            <tr><td><code>`código`</code></td><td>Código inline</td></tr>
            <tr><td><code>```lang</code></td><td>Bloque de código</td></tr>
            <tr><td><code>&gt; texto</code></td><td>Cita</td></tr>
            <tr><td><code>- item</code></td><td>Lista sin orden</td></tr>
            <tr><td><code>1. item</code></td><td>Lista numerada</td></tr>
            <tr><td><code>[texto](url)</code></td><td>Enlace</td></tr>
            <tr><td><code>![alt](url)</code></td><td>Imagen</td></tr>
            <tr><td><code>---</code></td><td>Separador horizontal</td></tr>
          </table>
        </div>
        <div class="md-guide-col">
          <strong>Atajos de teclado</strong>
          <table>
            <tr><td><kbd>Tab</kbd></td><td>Indentar (4 espacios)</td></tr>
            <tr><td><kbd>Shift+Tab</kbd></td><td>Desindentaar</td></tr>
            <tr><td><kbd>Backspace</kbd></td><td>Borra tab completo si aplica</td></tr>
            <tr><td><kbd>Ctrl+B</kbd></td><td>Negrita</td></tr>
            <tr><td><kbd>Ctrl+I</kbd></td><td>Cursiva</td></tr>
            <tr><td><kbd>Ctrl+Z</kbd></td><td>Deshacer</td></tr>
            <tr><td><kbd>Ctrl+Y</kbd></td><td>Rehacer</td></tr>
          </table>
        </div>
      </div>
    </details>
  </div>
  <div style="display:flex; gap: 10px;">
    <button class="btn" type="submit"><?= $editing ? 'Guardar cambios' : 'Crear entrada' ?></button>
    <a class="btn ghost" href="/admin/">Cancelar</a>
  </div>
</form>

<script>
(function () {
  var ta = document.getElementById('body-md-raw');
  var savedStart = 0, savedEnd = 0;

  function savePos() {
    savedStart = ta.selectionStart;
    savedEnd   = ta.selectionEnd;
  }
  ['keyup', 'mouseup', 'click', 'select', 'blur'].forEach(function (ev) {
    ta.addEventListener(ev, savePos);
  });

  // Inserta 'text' reemplazando el rango [from, to] usando execCommand para
  // que Ctrl+Z / Ctrl+Y del navegador funcionen sobre estos cambios.
  function ins(from, to, text) {
    ta.focus();
    ta.setSelectionRange(from, to);
    document.execCommand('insertText', false, text);
  }

  // ── Teclado ────────────────────────────────────────────────────────────────
  ta.addEventListener('keydown', function (e) {
    var s = ta.selectionStart, end = ta.selectionEnd, v = ta.value;
    var lineStart, spaces, col, toDelete, chunk;

    // Tab / Shift+Tab
    if (e.key === 'Tab') {
      e.preventDefault();
      e.stopPropagation();
      if (e.shiftKey) {
        lineStart = v.lastIndexOf('\n', s - 1) + 1;
        spaces = 0;
        while (spaces < 4 && v[lineStart + spaces] === ' ') spaces++;
        if (spaces > 0) {
          ins(lineStart, lineStart + spaces, '');
          ta.setSelectionRange(Math.max(lineStart, s - spaces), Math.max(lineStart, s - spaces));
        }
      } else {
        ins(s, end, '    ');
      }
      savePos();
      return;
    }

    // Backspace inteligente: borra hasta el tab stop anterior de una vez
    if (e.key === 'Backspace' && s === end && s > 0) {
      lineStart = v.lastIndexOf('\n', s - 1) + 1;
      col       = s - lineStart;
      toDelete  = col % 4 || 4;
      chunk     = v.substring(s - toDelete, s);
      if (toDelete > 1 && chunk === '    '.substring(0, toDelete)) {
        e.preventDefault();
        ins(s - toDelete, s, '');
        savePos();
        return;
      }
    }

    // Ctrl+B / Ctrl+I
    if (e.ctrlKey || e.metaKey) {
      if (e.key === 'b' || e.key === 'B') { e.preventDefault(); doWrap('**'); }
      if (e.key === 'i' || e.key === 'I') { e.preventDefault(); doWrap('*');  }
    }
    // Ctrl+Z y Ctrl+Y los maneja el navegador nativamente — no interceptar
  });

  // ── Helpers ────────────────────────────────────────────────────────────────
  function restoreAndFocus() {
    ta.focus();
    ta.setSelectionRange(savedStart, savedEnd);
  }

  function doWrap(marker, markerEnd) {
    markerEnd = markerEnd || marker;
    var s = ta.selectionStart, e = ta.selectionEnd, v = ta.value;
    var sel = v.substring(s, e);
    ins(s, e, marker + sel + markerEnd);
    ta.setSelectionRange(s + marker.length, s + marker.length + sel.length);
    savePos();
  }

  function doPrefix(prefix) {
    var s = ta.selectionStart, v = ta.value;
    var lineStart = v.lastIndexOf('\n', s - 1) + 1;
    var lineEnd   = v.indexOf('\n', s); if (lineEnd === -1) lineEnd = v.length;
    var line = v.substring(lineStart, lineEnd);
    var newLine, newPos;
    if (line.startsWith(prefix)) {
      newLine = line.slice(prefix.length);
      newPos  = Math.max(lineStart, s - prefix.length);
    } else {
      newLine = prefix + line;
      newPos  = s + prefix.length;
    }
    ins(lineStart, lineEnd, newLine);
    ta.setSelectionRange(newPos, newPos);
    savePos();
  }

  // ── Toolbar ────────────────────────────────────────────────────────────────
  document.querySelectorAll('.cm-btn[data-action]').forEach(function (btn) {
    btn.addEventListener('mousedown', function (e) { e.preventDefault(); });
    btn.addEventListener('click', function () {
      restoreAndFocus();
      var action = btn.getAttribute('data-action');
      var s, selEnd, sel, text;
      switch (action) {
        case 'bold':      doWrap('**');   break;
        case 'italic':    doWrap('*');    break;
        case 'strike':    doWrap('~~');   break;
        case 'h1':        doPrefix('# ');   break;
        case 'h2':        doPrefix('## ');  break;
        case 'h3':        doPrefix('### '); break;
        case 'code':      doWrap('`');    break;
        case 'codeblock':
          s = ta.selectionStart;
          ins(s, s, '```\n\n```');
          ta.setSelectionRange(s + 4, s + 4);
          savePos();
          break;
        case 'link':
          s = ta.selectionStart; selEnd = ta.selectionEnd;
          sel  = ta.value.substring(s, selEnd) || 'texto';
          text = '[' + sel + '](url)';
          ins(s, selEnd, text);
          ta.setSelectionRange(s, s + text.length);
          savePos();
          break;
        case 'img':
          s = ta.selectionStart; selEnd = ta.selectionEnd;
          sel  = ta.value.substring(s, selEnd) || 'alt';
          text = '![' + sel + '](url)';
          ins(s, selEnd, text);
          savePos();
          break;
        case 'quote': doPrefix('> ');  break;
        case 'ul':    doPrefix('- ');  break;
        case 'ol':    doPrefix('1. '); break;
        case 'hr':
          s = ta.selectionStart;
          ins(s, s, '\n---\n');
          ta.setSelectionRange(s + 5, s + 5);
          savePos();
          break;
      }
    });
  });
})();
</script>
<?php layout_footer();
