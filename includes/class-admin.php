<?php
namespace DXP;

if (!defined('ABSPATH')) exit;

final class Admin {
    public static function menu(): void {
        add_options_page(
            'Devis Express PDF',
            'Devis Express PDF',
            'manage_options',
            'dxp-settings',
            [self::class, 'render']
        );
    }

    public static function register_settings(): void {
        register_setting('dxp_settings', 'dxp_company', [
            'type' => 'array',
            'sanitize_callback' => [self::class, 'sanitize_company'],
            'default' => [],
        ]);

        add_settings_section('dxp_main', 'Informations entreprise', '__return_false', 'dxp-settings');

        $fields = [
            'name' => 'Nom / Raison sociale',
            'siret' => 'SIRET',
            'email' => 'Email',
            'phone' => 'Téléphone',
            'address' => 'Adresse',
            'next_number' => 'Prochain numéro de devis',
        ];

        foreach ($fields as $key => $label) {
            add_settings_field(
                "dxp_$key",
                $label,
                function() use ($key) {
                    $opt = get_option('dxp_company', []);
                    $val = isset($opt[$key]) ? esc_attr($opt[$key]) : '';
                    printf('<input type="text" class="regular-text" name="dxp_company[%s]" value="%s" />', esc_attr($key), $val);
                },
                'dxp-settings',
                'dxp_main'
            );
        }
    }

    public static function sanitize_company($input): array {
        $out = [];
        $out['name'] = sanitize_text_field($input['name'] ?? '');
        $out['siret'] = sanitize_text_field($input['siret'] ?? '');
        $out['email'] = sanitize_email($input['email'] ?? '');
        $out['phone'] = sanitize_text_field($input['phone'] ?? '');
        $out['address'] = sanitize_text_field($input['address'] ?? '');
        $out['next_number'] = max(1, (int)($input['next_number'] ?? 1));
        return $out;
    }

    public static function render(): void {
        if (!current_user_can('manage_options')) return;
        echo '<div class="wrap"><h1>Devis Express PDF</h1>';
        echo '<form method="post" action="options.php">';
        settings_fields('dxp_settings');
        do_settings_sections('dxp-settings');
        submit_button();
        echo '</form></div>';
    }
}