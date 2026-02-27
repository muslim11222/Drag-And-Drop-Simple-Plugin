<?php
if (!defined('ABSPATH')) exit;

class Drag_Drop_Admin {

    public function __construct() {
        add_action('admin_enqueue_scripts', array($this, 'enqueue_assets'));
    }

    public function enqueue_assets() {
        global $typenow;
        if ($typenow === 'dds_image') {
            wp_enqueue_script('jquery-ui-sortable');
            wp_enqueue_script(
                'dds-admin-sort',
                DDS_URL . 'assets/js/admin-sort.js',
                array('jquery'),
                '1.0.0',
                true
            );
            wp_localize_script('dds-admin-sort', 'dds_ajax', array(
                'ajax_url' => admin_url('admin-ajax.php')
            ));
        }
    }
}