<?php
if ( ! defined('ABSPATH') ) exit;

/**
 * Eduma Child – Custom Code only
 */

/**
 * FIX: Eduma nutzt den Handle "thim-style" + wp_add_inline_style('thim-style', ...).
 * Im Child zeigt get_stylesheet_uri() sonst auf die (leere) child style.css.
 * Deshalb: NICHT dequeue/deregister, sondern nur src auf Parent umbiegen.
 */
add_action('wp_enqueue_scripts', function () {

    global $wp_styles;

    // Wenn Eduma "thim-style" registriert hat, Quelle auf Parent setzen
    if ( isset($wp_styles->registered['thim-style']) ) {
        $wp_styles->registered['thim-style']->src = get_template_directory_uri() . '/style.css';
        $wp_styles->registered['thim-style']->ver = wp_get_theme(get_template())->get('Version');
    }

    // Child CSS danach (Overrides)
    wp_enqueue_style(
        'eduma-child',
        get_stylesheet_uri(),
        ['thim-style'],
        wp_get_theme()->get('Version')
    );

}, 1002);


/**
 * Deine Module (Custom Code)
 */
$inc = __DIR__ . '/inc/';

$files = [
    'avatars.php',
    'redirects.php',
    'gamipress.php',
    'search.php',
    'ui-popups.php',
    'query-clash.php',
	'relational-rift.php',
	'html-repair-rush.php',
	'phantom-catch.php',
	'indent-escape.php',
	'terminal-lockdown.php',
	'events-date.php',
];

foreach ($files as $file) {
    $path = $inc . $file;
    if ( file_exists($path) ) {
        require_once $path;
    }
}
add_action('wp_footer', function () {
  if ( ! current_user_can('administrator') ) return;
  echo "\n<!-- netzsim shortcode exists: " . ( shortcode_exists('netzsim_nonce') ? 'YES' : 'NO' ) . " -->\n";
}, 9999);








