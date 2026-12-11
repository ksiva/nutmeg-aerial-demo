<?php
add_filter('show_admin_bar','__return_false');
add_action('init',function(){ update_option('elementor_onboarded',1); update_option('elementor_css_print_method','internal'); delete_transient('elementor_activation_redirect'); },1);
/* Demo: (re)builds the "Nutmeg Aerial Media" page from uploads/nutmeg/page.json when its mtime changes. */
add_action('init', function () {
    $f = WP_CONTENT_DIR . '/uploads/nutmeg/page.json';
    if (!file_exists($f)) return;
    $m = (string) filemtime($f);
    if (get_option('nm_page_mtime') === $m && !isset($_GET['nm_reload'])) return;
    $data = file_get_contents($f);
    $id = (int) get_option('nm_page_id');
    if (!$id || !get_post($id)) {
        $id = wp_insert_post(['post_title' => 'Nutmeg Aerial Media', 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'home']);
        update_option('nm_page_id', $id);
    }
    update_post_meta($id, '_elementor_edit_mode', 'builder');
    update_post_meta($id, '_elementor_template_type', 'wp-page');
    update_post_meta($id, '_wp_page_template', 'elementor_canvas');
    update_post_meta($id, '_elementor_version', defined('ELEMENTOR_VERSION') ? ELEMENTOR_VERSION : '3.30.0');
    update_post_meta($id, '_elementor_data', wp_slash($data));
    delete_post_meta($id, '_elementor_css');
    delete_post_meta($id, '_elementor_element_cache');
    update_option('show_on_front', 'page'); update_option('page_on_front', $id);
    update_option('elementor_disable_color_schemes', 'yes'); update_option('elementor_disable_typography_schemes', 'yes');
    update_option('blogname', 'Nutmeg Aerial Media');
    if (class_exists('\Elementor\Plugin')) { \Elementor\Plugin::$instance->files_manager->clear_cache(); }
    update_option('nm_page_mtime', $m);
}, 99);
/* Demo shortcut: /?nm_edit=1 opens the Nutmeg page in the Elementor editor. */
add_action('init', function () {
    if (!isset($_GET['nm_edit'])) return;
    $id = (int) get_option('nm_page_id');
    if ($id) { wp_safe_redirect(admin_url("post.php?post=$id&action=elementor")); exit; }
}, 120);
