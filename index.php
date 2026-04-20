<?php
session_start();

define('BASE_PATH', __DIR__);

ob_start(function ($buffer) {

    if (stripos($buffer, '<html') === false || stripos($buffer, '</head>') === false) {
        return $buffer;
    }

    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $basePath = rtrim($scriptDir, '/');

    if ($basePath === '/' || $basePath === '.') {
        $basePath = '';
    }

    $faviconHref = $basePath . '/assets/img/logos/logo_plasticos_universales.png';

    if (stripos($buffer, 'rel="icon"') !== false) {
        $favicon = '';
    } else {
        $favicon = "\n<link rel=\"icon\" type=\"image/png\" href=\"{$faviconHref}\">\n";
    }

    $rewrites = [
        ' src="/assets/' => ' src="' . $basePath . '/assets/',
        ' href="/assets/' => ' href="' . $basePath . '/assets/',
        ' src="/uploads/' => ' src="' . $basePath . '/uploads/',
        ' href="/uploads/' => ' href="' . $basePath . '/uploads/',
        " src='/assets/" => " src='" . $basePath . "/assets/",
        " href='/assets/" => " href='" . $basePath . "/assets/",
        " src='/uploads/" => " src='" . $basePath . "/uploads/",
        " href='/uploads/" => " href='" . $basePath . "/uploads/",
        'url(/assets/' => 'url(' . $basePath . '/assets/',
        'url(/uploads/' => 'url(' . $basePath . '/uploads/'
    ];

    $buffer = str_replace(array_keys($rewrites), array_values($rewrites), $buffer);

    if ($basePath !== '') {
        $buffer = preg_replace_callback(
            '/\b(href|src|action)\s*=\s*(["\"])(\/[^"\']*)\2/i',
            function ($matches) use ($basePath) {
                $attr = $matches[1];
                $quote = $matches[2];
                $url = $matches[3];

                if (
                    $url === '/' ||
                    strpos($url, $basePath . '/') === 0 ||
                    strpos($url, '//') === 0
                ) {
                    return $matches[0];
                }

                return $attr . '=' . $quote . $basePath . $url . $quote;
            },
            $buffer
        );
    }

    return str_ireplace('</head>', $favicon . '</head>', $buffer);
});

require BASE_PATH . '/app/config/app.php';
require BASE_PATH . '/app/config/database.php';
require BASE_PATH . '/routes/web.php';