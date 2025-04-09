<?php
/**
 * Plugin Name: Digital Citizenship widgets
 * Description: Shortcodes that embed the FaceSeek reverse face search and AI / deepfake detector widgets.
 * Version: 0.1.0
 * License: MIT
 */

if (!defined('ABSPATH')) {
    exit;
}

function citizenship_wp_shortcodes_ref() {
    $ref = get_option('citizenship_wp_shortcodes_ref', 'YOURCODE');
    return preg_replace('/[^A-Za-z0-9_-]/', '', (string) $ref);
}

function citizenship_wp_shortcodes_render($src, $url, $text) {
    $out  = '<script src="' . esc_url($src) . '" data-ref="' . esc_attr(citizenship_wp_shortcodes_ref()) . '"></script>';
    $out .= '<p style="font:12px/1.4 sans-serif;text-align:center;margin:6px 0">Powered by <a href="' . esc_url($url) . '" target="_blank" rel="noopener">FaceSeek</a> &mdash; ' . $text . '</p>';
    return $out;
}

add_shortcode('face_search_widget', function () {
    return citizenship_wp_shortcodes_render('https://www.faceseek.online/widget.js', 'https://www.faceseek.online/face-search', 'free reverse face search');
});

add_shortcode('ai_detector_widget', function () {
    return citizenship_wp_shortcodes_render('https://www.faceseek.online/ai-widget.js', 'https://www.faceseek.online/ai-image-detector', 'free AI &amp; deepfake detector');
});

add_action('admin_init', function () {
    register_setting('citizenship_wp_shortcodes_group', 'citizenship_wp_shortcodes_ref', array('type' => 'string', 'sanitize_callback' => 'sanitize_text_field'));
});

add_action('admin_menu', function () {
    add_options_page('FaceSeek widgets', 'FaceSeek widgets', 'manage_options', 'citizenship_wp_shortcodes', function () {
        ?>
        <div class="wrap">
            <h1>FaceSeek widgets</h1>
            <form method="post" action="options.php">
                <?php settings_fields('citizenship_wp_shortcodes_group'); ?>
                <p>
                    <label for="citizenship_wp_shortcodes_ref">Referral code</label><br>
                    <input id="citizenship_wp_shortcodes_ref" name="citizenship_wp_shortcodes_ref" type="text" value="<?php echo esc_attr(citizenship_wp_shortcodes_ref()); ?>">
                </p>
                <p>Use <code>[face_search_widget]</code> or <code>[ai_detector_widget]</code> in any post or page.</p>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    });
});
