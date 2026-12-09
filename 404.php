<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

http_response_code(404);
layout_header('Page not found', 'This page does not exist.', ['lang' => 'en']);
?>
<h1>Page not found</h1>
<p>This page doesn't exist or has moved to another address.</p>
<div class="actions">
  <a class="btn" href="/">← Home</a>
  <a class="btn ghost" href="/blog/">Read the blog</a>
</div>
<?php layout_footer();
