<?php
if (!defined('ABSPATH')) exit;

class Drag_Drop_Post_Type {

    public function __construct() {
        add_action('init', array($this, 'register_post_type'));
        add_action('pre_get_posts', array($this, 'order_admin_posts'));
    }

    public function register_post_type() {
        register_post_type('dds_image', array(
            'label' => 'Drag Images',
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'supports' => array('title','thumbnail'),
            'menu_icon' => 'dashicons-images-alt2',
            'capability_type' => 'post',
        ));
    }

    public function order_admin_posts($query) {
        if (is_admin() && $query->get('post_type') === 'dds_image') {
            $query->set('orderby', 'menu_order');
            $query->set('order', 'ASC');
        }
    }
}