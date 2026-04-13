<?php
if (!isset($_GET['id'])) { header('Location: /admin/'); exit; }
require __DIR__ . '/_form.php';
