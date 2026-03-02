<?php
namespace DXP;

if (!defined('ABSPATH')) exit;

final class Plugin {
    private static ?Plugin $instance = null;

    public static function instance(): Plugin {
        return self::$instance ??= new self();
    }

    public function boot(): void {
        $this->register_autoload();
        $this->hooks();
    }

    private function register_autoload(): void {
        spl_autoload_register(function($class){
            if (strpos($class, __NAMESPACE__ . '\\') !== 0) return;
            $rel = str_replace(__NAMESPACE__ . '\\', '', $class);
            $rel = strtolower(str_replace('\\', '-', $rel));
            $path = DXP_PLUGIN_DIR . 'includes/class-' . $rel . '.php';
            if (file_exists($path)) require_once $path;
        });
    }

    private function hooks(): void {
        add_action('init', [CPT::class, 'register']);
        add_action('admin_menu', [Admin::class, 'menu']);
        add_action('admin_init', [Admin::class, 'register_settings']);
    }
}