<?php
/**
 * Plugin Name:       Merch Template Part Block
 * Description:       Gutenberg block that renders template-parts/merch.php (or template-part/merch.php) from the active theme.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Codex
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       merch-template-part-block
 *
 * @package MerchTemplatePartBlock
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Registers the block assets and block type.
 */
function merch_template_part_block_register(): void
{
    $dir = __DIR__;

    wp_register_script(
        'merch-template-part-block-editor',
        plugins_url('index.js', __FILE__),
        array('wp-blocks', 'wp-element', 'wp-i18n', 'wp-server-side-render'),
        filemtime($dir . '/index.js')
    );

    register_block_type(
        $dir . '/block.json',
        array(
            'editor_script'   => 'merch-template-part-block-editor',
            'render_callback' => 'merch_template_part_block_render',
        )
    );
}
add_action('init', 'merch_template_part_block_register');

/**
 * Renders the merch template part from the active theme.
 *
 * @return string
 */
function merch_template_part_block_render(): string
{
    $template_path = locate_template(
        array(
            'template-parts/merch.php',
            'template-part/merch.php',
        ),
        false,
        false
    );

    if (! $template_path || ! file_exists($template_path)) {
        if (is_admin()) {
            return '<p>' . esc_html__('No se encontró template-parts/merch.php ni template-part/merch.php en el tema activo.', 'merch-template-part-block') . '</p>';
        }

        return '';
    }

    ob_start();
    include $template_path;

    return (string) ob_get_clean();
}
