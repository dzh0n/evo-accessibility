<?php
/**
 * Evo Accessibility asset injector, invoked by OnWebPagePrerender.
 */
if (!isset($modx, $modx->documentOutput) || !is_string($modx->documentOutput)) {
    return;
}

$html = $modx->documentOutput;
if (stripos($html, '<html') === false || stripos($html, '</body>') === false) {
    return;
}
if (strpos($html, 'data-evo-accessibility="1"') !== false) {
    return;
}

$base = rtrim((string) $modx->getConfig('base_url'), '/');
$assets = $base . '/assets/plugins/evoaccessibility';
$href = htmlspecialchars($assets . '/css/bvi.min.css?v=1.0.0', ENT_QUOTES, 'UTF-8');
$cssTrigger = htmlspecialchars($assets . '/css/evo-accessibility.css?v=1.0.0', ENT_QUOTES, 'UTF-8');
$src = htmlspecialchars($assets . '/js/bvi.min.js?v=1.0.0', ENT_QUOTES, 'UTF-8');
$init = htmlspecialchars($assets . '/js/init.js?v=1.0.0', ENT_QUOTES, 'UTF-8');

$head = '<link rel="stylesheet" href="' . $href . '" data-evo-accessibility="1">' . "\n"
    . '<link rel="stylesheet" href="' . $cssTrigger . '">';
$body = '<script src="' . $src . '"></script>' . "\n"
    . '<script src="' . $init . '"></script>';

if (stripos($html, '</head>') !== false) {
    $html = preg_replace('~</head>~i', $head . "\n</head>", $html, 1);
} else {
    $body = $head . "\n" . $body;
}
$modx->documentOutput = preg_replace('~</body>~i', $body . "\n</body>", $html, 1);
