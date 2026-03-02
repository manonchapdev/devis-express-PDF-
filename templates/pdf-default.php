<?php
/**
 * Plugin Name: Devis Express PDF
 * Description: Génère un devis PDF à partir d'un formulaire personnalisable et l'envoie par email.
 * Version: 0.1.0
 * Author: MS Studio
 * Requires at least: 6.0
 * Requires PHP: 8.0
 */

if (!defined('ABSPATH')) exit;

define('DXP_VERSION', '0.1.0');
define('DXP_PLUGIN_FILE', __FILE__);
define('DXP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('DXP_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once DXP_PLUGIN_DIR . 'includes/class-plugin.php';

add_action('plugins_loaded', function () {
    \DXP\Plugin::instance()->boot();
});