<?php
namespace DXP;

if (!defined('ABSPATH')) exit;

final class CPT {
    public static function register(): void {
        register_post_type('dxp_form', [
            'label' => 'Modèles de devis',
            'public' => false,
            'show_ui' => true,
            'menu_icon' => 'dashicons-media-spreadsheet',
            'supports' => ['title'],
        ]);
    }
}