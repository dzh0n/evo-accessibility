<?php
/**
 * Evo Accessibility asset injector.
 * Runs on OnWebPagePrerender on public HTML documents only.
 */
if (!isset($modx) || !isset($modx->documentOutput) || !is_string($modx->documentOutput)) {
    return;
}

$html = $modx->documentOutput;
if (stripos($html, '</body>') === false || stripos($html, '<html') === false) {
    return;
}
// Prevent duplicate insertion.
if (strpos($html, 'data-evo-accessibility="1"') !== false) {
    return;
}

$base = rtrim((string) $modx->getConfig('base_url'), '/');
$assets = $base . '/assets/plugins/evoaccessibility';
$stylesheet = '<link rel="stylesheet" href="' . htmlspecialchars($assets . '/css/bvi.min.css?v=1.0.0', ENT_QUOTES, 'UTF-8') . '" data-evo-accessibility="1">';
$script = '<script src="' . htmlspecialchars($assets . '/js/bvi.min.js?v=1.0.0', ENT_QUOTES, 'UTF-8') . '"></script>';
$init = '<script src="' . htmlspecialchars($assets . '/js/init.js?v=1.0.0', ENT_QUOTES, 'UTF-8') . '"></script>';

if (stripos($html, '</head>') !== false) {
    $html = preg_replace('~</head>~i', $stylesheet . '\n</head>', $html, 1);
} else {
    $script = $stylesheet . "\n" . $script;
}
$html = preg_replace('~</body>~i', $script . "\n" . $init . "\n</body>", $html, 1);
$modx->documentOutput = $html;
