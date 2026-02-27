<?php
if (!defined('ABSPATH')) exit;

class Drag_Drop_Ajax {

    public function __construct() {
        add_action('wp_ajax_dds_save_order', array($this, 'save_order'));
    }

    public function save_order() {
        if (isset($_POST['order'])) {
            foreach ($_POST['order'] as $position => $id) {
                wp_update_post(array(
                    'ID' => intval($id),
                    'menu_order' => intval($position)
                ));
            }
        }
        wp_die();
    }
}