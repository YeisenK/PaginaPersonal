<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/markdown.php';
require_once __DIR__ . '/../includes/layout.php';
require_auth();

// ── Helpers de referencias ──────────────────────────────────────────────────

// Extrae las etiquetas <ref>...</ref> del body_md y las devuelve para el textarea
function refs_from_body(string $body): string {
    $body = str_replace(["\r\n", "\r"], "\n", $body);
    if (!preg_match('/\n##\s+referencias?\s*\n(.*?)(?=\n##\s|\z)/is', $body, $m)) {
        return '';
    }
    preg_match_all('/<ref>(.*?)<\/ref>/is', $m[1], $hits);
    $out = [];
    foreach ($hits[1] as $ref) {
        $ref = trim($ref);
        if ($ref !== '') $out[] = '<ref>' . $ref . '</ref>';
    }
    return implode("\n", $out);
}

// Devuelve el body_md sin la sección ## Referencias
function body_strip_refs(string $body): string {
    $body = str_replace(["\r\n", "\r"], "\n", $body);
    return rtrim(preg_replace('/\n##\s+referencias?\s*\n.*?(?=\n##\s|\z)/is', '', $body));
}

// Convierte etiquetas <ref>...</ref> al bloque ## Referencias para guardar en body_md
function refs_to_md(string $raw): string {
    preg_match_all('/<ref>(.*?)<\/ref>/is', $raw, $hits);
    $items = [];
    foreach ($hits[1] as $ref) {
        $ref = trim($ref);
        if ($ref !== '') $items[] = '<ref>' . $ref . '</ref>';
    }
    return $items ? "\n\n## Referencias\n\n" . implode("\n", $items) . "\n" : '';
}

// ── Idiomas soportados ──────────────────────────────────────────────────────
const LANGS = ['es' => 'Español', 'de' => 'Deutsch', 'zh' => '中文'];

function save_translations(int $post_id, array $post_data): void {
    foreach (array_keys(LANGS) as $lang) {
        $t = trim((string)($post_data["lang_{$lang}_title"] ?? ''));
        $e = trim((string)($post_data["lang_{$lang}_excerpt"] ?? ''));
        $b = (string)($post_data["lang_{$lang}_body_md"] ?? '');
        try {
            if ($t !== '') {
                db()->prepare(
                    'INSERT INTO post_translations (post_id, lang, title, excerpt, body_md)
                     VALUES (?, ?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE title=VALUES(title), excerpt=VALUES(excerpt), body_md=VALUES(body_md)'
                )->execute([$post_id, $lang, $t, $e, $b]);
            } else {
                db()->prepare('DELETE FROM post_translations WHERE post_id = ? AND lang = ?')
                    ->execute([$post_id, $lang]);
            }
        } catch (Throwable) {
            // table not yet available
        }
    }
}

// ── Estado inicial ──────────────────────────────────────────────────────────

$editing = isset($_GET['id']);
$post = [
    'id' => 0, 'slug' => '', 'title' => '', 'excerpt' => '',
    'body_md' => '', 'tags' => '', 'status' => 'draft',
];
$error = null;

$translations = [];
if ($editing) {
    $id = (int)$_GET['id'];
    $stmt = db()->prepare('SELECT * FROM posts WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) { http_response_code(404); exit('Not found'); }
    $post = $row;

    try {
        $tr = db()->prepare('SELECT lang, title, excerpt, body_md FROM post_translations WHERE post_id = ?');
        $tr->execute([$post['id']]);
        foreach ($tr->fetchAll() as $row) $translations[$row['lang']] = $row;
    } catch (Throwable) {
        // table not yet available
    }
}

// Valores de pantalla (content sin refs, refs separadas)
$body_display = body_strip_refs($post['body_md']);
$refs_display = refs_from_body($post['body_md']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();

    $title    = trim((string)($_POST['title']   ?? ''));
    $slug     = trim((string)($_POST['slug']    ?? ''));
    $excerpt  = trim((string)($_POST['excerpt'] ?? ''));
    $body_raw = (string)($_POST['body_md']      ?? '');   // contenido sin refs
    $refs_raw = (string)($_POST['refs']         ?? '');   // líneas de referencias
    $tags     = trim((string)($_POST['tags']    ?? ''));
    $status   = $_POST['status'] === 'published' ? 'published' : 'draft';

    // body completo = contenido + sección ## Referencias generada
    $body = rtrim($body_raw) . refs_to_md($refs_raw);

    if ($title === '' || trim($body_raw) === '') {
        $error = 'Título y contenido son obligatorios.';
    } else {
        if ($slug === '') $slug = slugify($title);
        if (!preg_match('/^[a-z0-9-]{1,96}$/', $slug)) {
            $error = 'Slug inválido (solo a-z, 0-9 y guiones).';
        } else {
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
            save_translations((int)$post['id'], $_POST);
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
            save_translations($newId, $_POST);
            header('Location: /admin/edit.php?id=' . $newId . '&ok=1');
            exit;
        }
    }

    // Preservar en pantalla tras error
    $body_display = $body_raw;
    $refs_display = $refs_raw;
    $post = array_merge($post, compact('title', 'slug', 'excerpt', 'tags', 'status') + ['body_md' => $body]);
}

layout_header($editing ? 'Editar entrada' : 'Nueva entrada');
?>
<style>
  #body-md-raw {
    min-height: 520px;
    resize: vertical;
    font-family: 'Fira Code', monospace;
    font-variant-ligatures: common-ligatures;
    font-size: 0.95rem;
    line-height: 1.7;
    letter-spacing: 0.01em;
    tab-size: 4;
    white-space: pre-wrap;
    overflow-wrap: break-word;
    overflow-x: hidden;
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

  /* Split editor/preview */
  #editor-split { display: grid; }
  #editor-split.split-active { grid-template-columns: 1fr 1fr; gap: 10px; }
  @media (max-width: 700px) {
    #editor-split.split-active { grid-template-columns: 1fr; }
    #editor-split.split-active #body-md-raw { display: none; }
  }
  #preview-pane {
    border: 1px solid var(--border); border-radius: 4px;
    background: var(--bg2); padding: 24px 28px;
    font-size: 0.97rem; line-height: 1.8; color: #dce5f0;
    overflow-y: auto; min-height: 520px;
  }
  #preview-pane h1,#preview-pane h2,#preview-pane h3,#preview-pane h4
    { font-family:'Syne',sans-serif; color:var(--text); margin: 24px 0 8px; }
  #preview-pane h1 { font-size:1.7rem; }
  #preview-pane h2 { font-size:1.3rem; }
  #preview-pane h3 { font-size:1.05rem; color:var(--accent); }
  #preview-pane p  { margin:12px 0; }
  #preview-pane ul,#preview-pane ol { padding-left:20px; margin:10px 0; }
  #preview-pane li { margin:3px 0; }
  #preview-pane a  { color:var(--accent2); text-decoration:underline; }
  #preview-pane blockquote {
    border-left:3px solid var(--accent); padding:6px 12px;
    color:var(--muted); background:rgba(74,240,160,0.04); margin:12px 0;
  }
  #preview-pane code {
    background:var(--surface); border:1px solid var(--border); padding:1px 5px;
    border-radius:3px; font-family:'Fira Code','Space Mono',monospace; font-size:0.86em; color:var(--accent);
  }
  #preview-pane pre {
    background:var(--surface); border:1px solid var(--border); border-left:3px solid var(--accent);
    padding:14px; border-radius:6px; overflow-x:auto; margin:12px 0;
    font-family:'Fira Code','Space Mono',monospace; font-size:0.85rem; line-height:1.6;
  }
  #preview-pane pre code { background:none; border:0; padding:0; color:#d4e4f7; }
  #preview-pane hr  { border:0; border-top:1px solid var(--border); margin:18px 0; }
  #preview-pane img { max-width:100%; border-radius:6px; border:1px solid var(--border); }
  #preview-pane s   { color:var(--muted); }
  .preview-refs {
    margin-top:18px; border:1px solid var(--border); border-left:3px solid var(--accent2);
    border-radius:6px; background:var(--surface); padding:12px 18px;
  }
  .preview-refs-title {
    font-family:'Syne',sans-serif; font-size:0.7rem; font-weight:700;
    text-transform:uppercase; letter-spacing:0.1em; color:var(--accent2); margin-bottom:8px;
  }
  .preview-refs ol { margin:0; padding-left:18px; }
  .preview-refs li { font-size:0.85rem; color:var(--muted); margin:3px 0; }
  .preview-refs a  { color:var(--accent2); }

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
  /* Traducciones — window tabs */
  .lang-tabs { }
  .lang-tab-nav { display: flex; gap: 3px; }
  .lang-tab-btn {
    padding: 7px 20px;
    border: 1px solid var(--border); border-bottom: none;
    border-radius: 5px 5px 0 0;
    background: var(--bg); color: var(--muted);
    font-family: 'Space Mono', monospace; font-size: 0.78rem; letter-spacing: 0.1em;
    cursor: pointer; position: relative; top: 1px;
    transition: color 0.15s, background 0.15s; user-select: none;
  }
  .lang-tab-btn:hover { color: var(--text); background: var(--bg2); }
  .lang-tab-btn.active { color: var(--accent); background: var(--surface); }
  .lang-tab-btn.has-content::after {
    content: ''; display: inline-block; width: 5px; height: 5px;
    border-radius: 50%; background: var(--accent); margin-left: 6px; vertical-align: middle;
  }
  .lang-tab-panel {
    border: 1px solid var(--border);
    border-radius: 0 6px 6px 6px;
    background: var(--surface);
    padding: 16px; display: none;
  }
  .lang-tab-panel.active { display: block; }
  .lang-body-ta {
    min-height: 380px; resize: vertical;
    font-family: 'Fira Code', monospace;
    font-size: 0.9rem; line-height: 1.7; tab-size: 4;
    white-space: pre-wrap; overflow-wrap: break-word; overflow-x: hidden;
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
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2px;">
      <label style="margin:0;">Contenido (Markdown)</label>
      <button type="button" id="preview-btn" tabindex="-1" class="cm-btn"
              style="font-size:0.78rem; padding:3px 12px;">Vista previa</button>
    </div>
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
    <div id="editor-split">
      <textarea id="body-md-raw" name="body_md" required spellcheck="false"><?= e($body_display) ?></textarea>
      <div id="preview-pane" hidden></div>
    </div>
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
  <div class="field">
    <label>Referencias</label>
    <textarea name="refs" id="refs-raw" spellcheck="false"
              placeholder="<ref>Apellido, A. A. (Año). Título. Revista, vol(n), pp. https://doi.org/xxx</ref>&#10;<ref>Apellido, B. (Año). Título del libro. Editorial.</ref>"
              style="min-height:unset; height:130px; resize:vertical; font-family:'Fira Code',monospace; font-size:0.85rem; line-height:1.6;"><?= e($refs_display) ?></textarea>
    <small style="color:var(--muted);">Una referencia por etiqueta <code>&lt;ref&gt;…&lt;/ref&gt;</code> en formato APA. Las URLs dentro se vuelven clickeables automáticamente.</small>
  </div>
  <div class="field">
    <label style="margin-bottom: 10px; display: block;">Traducciones</label>
    <small style="color:var(--muted); display:block; margin-bottom: 12px;">
      Deja el título vacío para que el idioma no aparezca en el post.
    </small>
    <div class="lang-tabs">
      <div class="lang-tab-nav">
        <?php foreach (LANGS as $lc => $lname):
          $active = array_key_first(LANGS) === $lc ? ' active' : '';
          $has    = !empty($translations[$lc]['title']) ? ' has-content' : '';
        ?>
          <button type="button" class="lang-tab-btn<?= $active . $has ?>"
                  data-target="ltab-<?= $lc ?>"><?= strtoupper($lc) ?></button>
        <?php endforeach; ?>
      </div>
      <?php foreach (LANGS as $lc => $lname):
        $active = array_key_first(LANGS) === $lc ? ' active' : '';
      ?>
      <div id="ltab-<?= $lc ?>" class="lang-tab-panel<?= $active ?>">
        <div class="field">
          <label>Título (<?= strtoupper($lc) ?>)</label>
          <input type="text" name="lang_<?= $lc ?>_title" maxlength="200"
                 value="<?= e($translations[$lc]['title'] ?? '') ?>">
        </div>
        <div class="field">
          <label>Resumen (<?= strtoupper($lc) ?>, opcional)</label>
          <textarea name="lang_<?= $lc ?>_excerpt" rows="2"
                    style="min-height:unset; height:64px;"><?= e($translations[$lc]['excerpt'] ?? '') ?></textarea>
        </div>
        <div class="field">
          <label>Contenido (<?= strtoupper($lc) ?>, Markdown)</label>
          <textarea name="lang_<?= $lc ?>_body_md" class="lang-body-ta"
                    spellcheck="false"><?= e($translations[$lc]['body_md'] ?? '') ?></textarea>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div style="display:flex; gap: 10px; flex-wrap: wrap; align-items: center;">
    <button class="btn" type="submit"><?= $editing ? 'Guardar cambios' : 'Crear entrada' ?></button>
    <a class="btn ghost" href="/admin/">Cancelar</a>
    <?php if (false && $editing && $post['status'] === 'published'): /* newsletter oculto hasta nuevo aviso */ ?>
      <?php
        try {
            $nl_exists = db()->prepare(
                "SELECT id, status, created_at FROM newsletter_campaigns
                 WHERE post_id=? AND status IN ('enqueued','sending','done')"
            );
            $nl_exists->execute([$post['id']]);
            $nl_campaign = $nl_exists->fetch();
        } catch (Throwable) { $nl_campaign = false; }
      ?>
      <?php if ($nl_campaign): ?>
        <span style="font-size:0.78rem;color:var(--accent);padding:0 4px;">
          ✔ Newsletter enviado el <?= e(date('M d, Y', strtotime($nl_campaign['created_at']))) ?>
          <a href="/admin/newsletter_campaign.php?id=<?= (int)$nl_campaign['id'] ?>" style="color:var(--muted);margin-left:4px;">Ver</a>
        </span>
      <?php else: ?>
        <a class="btn" href="/admin/newsletter_send.php?id=<?= (int)$post['id'] ?>"
           style="background:var(--accent2);border-color:var(--accent2);color:var(--bg);">
          Enviar a subscriptores
        </a>
      <?php endif; ?>
    <?php endif; ?>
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
        case 'refs':
          s = ta.selectionStart;
          text = '\n\n## Referencias\n\n- [Título](url)\n';
          ins(s, s, text);
          ta.setSelectionRange(s + text.length, s + text.length);
          savePos();
          break;
      }
    });
  });

  // ── Renderer Markdown JS (espeja el parser PHP) ──────────────────────────
  function esc(s) {
    return String(s)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
  }

  function mdInline(s) {
    s = esc(s);
    // Extraer inline-code para protegerlo de otras sustituciones
    var codes = [];
    s = s.replace(/`([^`]+)`/g, function(_, c) {
      codes.push(c); return '\x00C' + (codes.length - 1) + '\x00';
    });
    // Imágenes
    s = s.replace(/!\[([^\]]*)\]\((https?:\/\/[^)\s]+|\/[^)\s]*)\)/g,
      '<img src="$2" alt="$1" loading="lazy">');
    // Enlaces
    s = s.replace(/\[([^\]]+)\]\((https?:\/\/[^)\s]+|mailto:[^)\s]+|\/[^)\s]*|#[^)\s]*)\)/g,
      '<a href="$2" target="_blank" rel="noopener">$1</a>');
    // Negrita, cursiva, tachado
    s = s.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
    s = s.replace(/\*([^*]+)\*/g,     '<em>$1</em>');
    s = s.replace(/~~([^~]+)~~/g,     '<s>$1</s>');
    // Restaurar inline-code
    s = s.replace(/\x00C(\d+)\x00/g, function(_, i) {
      return '<code>' + esc(codes[+i]) + '</code>';
    });
    s = s.replace(/\n/g, '<br>');
    return s;
  }

  function mdToHtml(src) {
    src = src.replace(/\r\n|\r/g, '\n');
    var lines = src.split('\n'), out = [], i = 0, n = lines.length, m, buf, items;

    while (i < n) {
      var line = lines[i];

      // Bloque de código cercado
      m = line.match(/^```([a-zA-Z0-9_+\-]*)\s*$/);
      if (m) {
        var lang = m[1]; buf = []; i++;
        while (i < n && !/^```\s*$/.test(lines[i])) buf.push(lines[i++]);
        i++;
        var cls = lang ? ' class="lang-' + esc(lang) + '"' : '';
        out.push('<pre><code' + cls + '>' + esc(buf.join('\n')) + '</code></pre>');
        continue;
      }
      // Encabezados
      m = line.match(/^(#{1,6})\s+(.+)$/);
      if (m) { var l = m[1].length; out.push('<h'+l+'>'+mdInline(m[2])+'</h'+l+'>'); i++; continue; }
      // Línea horizontal
      if (/^---+\s*$/.test(line)) { out.push('<hr>'); i++; continue; }
      // Blockquote
      if (/^>\s?/.test(line)) {
        buf = [];
        while (i < n && /^>\s?/.test(lines[i])) buf.push(lines[i++].replace(/^>\s?/,''));
        out.push('<blockquote>' + mdInline(buf.join(' ')) + '</blockquote>');
        continue;
      }
      // Lista sin orden
      if (/^\s*[-*]\s+.+/.test(line)) {
        items = [];
        while (i < n && /^\s*[-*]\s+(.+)/.test(lines[i]))
          items.push('<li>' + mdInline(lines[i++].replace(/^\s*[-*]\s+/,'')) + '</li>');
        out.push('<ul>' + items.join('') + '</ul>');
        continue;
      }
      // Lista numerada
      if (/^\s*\d+\.\s+.+/.test(line)) {
        items = [];
        while (i < n && /^\s*\d+\.\s+.+/.test(lines[i]))
          items.push('<li>' + mdInline(lines[i++].replace(/^\s*\d+\.\s+/,'')) + '</li>');
        out.push('<ol>' + items.join('') + '</ol>');
        continue;
      }
      // Línea vacía
      if (line.trim() === '') { i++; continue; }
      // Párrafo
      buf = [];
      while (i < n && lines[i].trim() !== ''
        && !/^#{1,6}\s/.test(lines[i]) && !/^```/.test(lines[i])
        && !/^>\s?/.test(lines[i])     && !/^\s*[-*]\s+/.test(lines[i])
        && !/^\s*\d+\.\s+/.test(lines[i]) && !/^---+\s*$/.test(lines[i]))
        buf.push(lines[i++]);
      if (buf.length) out.push('<p>' + mdInline(buf.join('\n')) + '</p>');
    }
    return out.join('\n');
  }

  function refsToHtml(raw) {
    var items = [], re = /<ref>([\s\S]*?)<\/ref>/gi, m;
    while ((m = re.exec(raw || '')) !== null) {
      var text = m[1].trim();
      if (!text) continue;
      // Escapar y luego hacer clickeables las URLs
      var html = esc(text).replace(/(https?:\/\/[^\s<>&]+)/g,
        '<a href="$1" target="_blank" rel="noopener">$1</a>');
      items.push('<li>' + html + '</li>');
    }
    if (!items.length) return '';
    return '<div class="preview-refs"><div class="preview-refs-title">Referencias (APA)</div><ol>'
           + items.join('') + '</ol></div>';
  }

  // ── Toggle & actualización en vivo ─────────────────────────────────────────
  var btn        = document.getElementById('preview-btn');
  var pane       = document.getElementById('preview-pane');
  var split      = document.getElementById('editor-split');
  var refsTA     = document.getElementById('refs-raw');
  var active     = false;
  var debTimer;

  function render() {
    pane.innerHTML = mdToHtml(ta.value) + refsToHtml(refsTA ? refsTA.value : '');
  }

  function debounce() {
    if (!active) return;
    clearTimeout(debTimer);
    debTimer = setTimeout(render, 220);
  }

  btn.addEventListener('click', function () {
    active = !active;
    if (active) {
      render();
      pane.hidden = false;
      split.classList.add('split-active');
      btn.textContent = 'Cerrar preview';
    } else {
      pane.hidden = true;
      split.classList.remove('split-active');
      btn.textContent = 'Vista previa';
    }
  });

  ta.addEventListener('input', debounce);
  if (refsTA) refsTA.addEventListener('input', debounce);
})(); // fin IIFE principal

// ── Lang tabs ──────────────────────────────────────────────────────────────
(function () {
  document.querySelectorAll('.lang-tab-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var nav = btn.closest('.lang-tab-nav');
      nav.querySelectorAll('.lang-tab-btn').forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      var tabs = btn.closest('.lang-tabs');
      tabs.querySelectorAll('.lang-tab-panel').forEach(function (p) { p.classList.remove('active'); });
      tabs.querySelector('#' + btn.getAttribute('data-target')).classList.add('active');
    });
  });

  // Tab=4 spaces en los textareas de traducción
  document.querySelectorAll('.lang-body-ta').forEach(function (ta) {
    ta.addEventListener('keydown', function (e) {
      if (e.key !== 'Tab') return;
      e.preventDefault();
      var s = ta.selectionStart, v = ta.value;
      if (!e.shiftKey) {
        document.execCommand('insertText', false, '    ');
      } else {
        var lineStart = v.lastIndexOf('\n', s - 1) + 1, spaces = 0;
        while (spaces < 4 && v[lineStart + spaces] === ' ') spaces++;
        if (spaces > 0) {
          ta.setSelectionRange(lineStart, lineStart + spaces);
          document.execCommand('insertText', false, '');
          ta.setSelectionRange(Math.max(lineStart, s - spaces), Math.max(lineStart, s - spaces));
        }
      }
    });
  });
})();
</script>
<?php layout_footer();
