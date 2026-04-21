<?php
declare(strict_types=1);

// ============================================================
//  Markdown → HTML mínimo y seguro.
//  Todo el texto se escapa primero; luego se transforman sólo
//  patrones conocidos hacia un conjunto cerrado de etiquetas.
//  No se permite HTML crudo del autor.
// ============================================================

function md_to_html(string $src): string {
    $src = str_replace(["\r\n", "\r"], "\n", $src);
    $lines = explode("\n", $src);
    $out = [];
    $i = 0;
    $n = count($lines);

    while ($i < $n) {
        $line = $lines[$i];

        // --- bloque de código cercado ---
        if (preg_match('/^```([a-zA-Z0-9_+\-]*)\s*$/', $line, $m)) {
            $lang = $m[1];
            $buf = [];
            $i++;
            while ($i < $n && !preg_match('/^```\s*$/', $lines[$i])) {
                $buf[] = $lines[$i];
                $i++;
            }
            $i++; // skip cierre
            $code = htmlspecialchars(implode("\n", $buf), ENT_QUOTES, 'UTF-8');
            $cls = $lang ? ' class="lang-' . htmlspecialchars($lang, ENT_QUOTES) . '"' : '';
            $out[] = "<pre><code{$cls}>{$code}</code></pre>";
            continue;
        }

        // --- imagen standalone (línea que solo contiene ![alt](url)) ---
        if (preg_match('/^!\[([^\]]*)\]\(([^)\s]+)\)\s*$/', $line, $m)) {
            $url = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8');
            if (preg_match('#^(https?:|/)#i', $url)) {
                $alt = htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8');
                $src = htmlspecialchars($m[2], ENT_QUOTES, 'UTF-8');
                $cap = $m[1] !== '' ? '<figcaption>' . $alt . '</figcaption>' : '';
                $out[] = '<figure><img src="' . $src . '" alt="' . $alt . '" loading="lazy" decoding="async">' . $cap . '</figure>';
            }
            $i++;
            continue;
        }

        // --- encabezados ---
        if (preg_match('/^(#{1,6})\s+(.+)$/', $line, $m)) {
            $lvl = strlen($m[1]);
            $out[] = "<h{$lvl}>" . md_inline($m[2]) . "</h{$lvl}>";
            $i++;
            continue;
        }

        // --- regla horizontal ---
        if (preg_match('/^---+\s*$/', $line)) {
            $out[] = '<hr>';
            $i++;
            continue;
        }

        // --- blockquote ---
        if (preg_match('/^>\s?(.*)$/', $line)) {
            $buf = [];
            while ($i < $n && preg_match('/^>\s?(.*)$/', $lines[$i], $m)) {
                $buf[] = $m[1];
                $i++;
            }
            $out[] = '<blockquote>' . md_inline(implode(' ', $buf)) . '</blockquote>';
            continue;
        }

        // --- listas ---
        if (preg_match('/^\s*[-*]\s+.+/', $line)) {
            $buf = [];
            while ($i < $n && preg_match('/^\s*[-*]\s+(.+)/', $lines[$i], $m)) {
                $buf[] = '<li>' . md_inline($m[1]) . '</li>';
                $i++;
            }
            $out[] = '<ul>' . implode('', $buf) . '</ul>';
            continue;
        }
        if (preg_match('/^\s*\d+\.\s+.+/', $line)) {
            $buf = [];
            while ($i < $n && preg_match('/^\s*\d+\.\s+(.+)/', $lines[$i], $m)) {
                $buf[] = '<li>' . md_inline($m[1]) . '</li>';
                $i++;
            }
            $out[] = '<ol>' . implode('', $buf) . '</ol>';
            continue;
        }

        // --- línea vacía ---
        if (trim($line) === '') {
            $i++;
            continue;
        }

        // --- párrafo ---
        $buf = [];
        while ($i < $n && trim($lines[$i]) !== ''
               && !preg_match('/^(#{1,6})\s+/', $lines[$i])
               && !preg_match('/^```/', $lines[$i])
               && !preg_match('/^>\s?/', $lines[$i])
               && !preg_match('/^\s*[-*]\s+/', $lines[$i])
               && !preg_match('/^\s*\d+\.\s+/', $lines[$i])
               && !preg_match('/^---+\s*$/', $lines[$i])) {
            $buf[] = $lines[$i];
            $i++;
        }
        if ($buf) {
            $out[] = '<p>' . md_inline(implode("\n", $buf)) . '</p>';
        }
    }

    return implode("\n", $out);
}

function md_inline(string $s): string {
    // Escapa TODO primero: evita XSS por defecto.
    $s = htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

    // code inline `x`
    $s = preg_replace_callback('/`([^`]+)`/', function ($m) {
        return '<code>' . $m[1] . '</code>';
    }, $s);

    // enlaces [txt](url)  — sólo http(s)/mailto, url ya escapada
    $s = preg_replace_callback(
        '/\[([^\]]+)\]\(([^)\s]+)\)/',
        function ($m) {
            $url = $m[2];
            if (!preg_match('#^(https?:|mailto:|/|\#)#i', html_entity_decode($url, ENT_QUOTES, 'UTF-8'))) {
                return $m[0];
            }
            return '<a href="' . $url . '" rel="noopener noreferrer" target="_blank">' . $m[1] . '</a>';
        },
        $s
    );

    // imágenes ![alt](url)
    $s = preg_replace_callback(
        '/!\[([^\]]*)\]\(([^)\s]+)\)/',
        function ($m) {
            $url = $m[2];
            if (!preg_match('#^(https?:|/)#i', html_entity_decode($url, ENT_QUOTES, 'UTF-8'))) {
                return $m[0];
            }
            return '<img src="' . $url . '" alt="' . $m[1] . '" loading="lazy" decoding="async">';
        },
        $s
    );

    // bold **x** y italic *x*
    $s = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $s);
    $s = preg_replace('/\*([^*]+)\*/', '<em>$1</em>', $s);

    // saltos de línea simples → <br>
    $s = nl2br($s, false);

    return $s;
}

// Slugify seguro para URLs
function slugify(string $text): string {
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text !== '' ? substr($text, 0, 80) : 'post-' . time();
}

function reading_time(string $md): int {
    $hasCode = preg_match('/```.*?```/s', $md) === 1;
    $plain = preg_replace('/```.*?```/s', '', $md);
    $plain = strip_tags($plain);
    $wc    = str_word_count($plain);
    $wpm   = $hasCode ? 80 : 130;
    return max(1, (int) round($wc / $wpm));
}

// Resumen plano para listados
function md_excerpt(string $src, int $chars = 180): string {
    $plain = preg_replace('/```.*?```/s', '', $src);
    $plain = preg_replace('/[#>*_`]+/', ' ', $plain);
    $plain = preg_replace('/^\s*[-*\d.]+\s+/m', '', $plain); // marcadores de lista
    $plain = preg_replace('/[ \t]+/', ' ', $plain);           // espacios horizontales
    $plain = preg_replace('/\n{3,}/', "\n\n", $plain);        // máx. doble salto
    $plain = trim($plain);
    if (mb_strlen($plain) <= $chars) return $plain;
    return mb_substr($plain, 0, $chars) . '…';
}
