//<?php
/**
 * Evo Accessibility
 *
 * @category plugin
 * @version 1.0.0
 * @internal @events OnWebPagePrerender
 * @internal @modx_category Accessibility
 * @internal @installset base
 */
if ($modx->event->name !== 'OnWebPagePrerender') {
    return;
}

$loader = MODX_BASE_PATH . 'assets/plugins/evoaccessibility/plugin.php';
if (is_file($loader)) {
    require $loader;
}
