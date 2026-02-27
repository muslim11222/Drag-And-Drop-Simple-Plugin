<?php
if (!defined('ABSPATH')) exit;

class Drag_Drop_Shortcode {

    public function __construct() {
        add_shortcode('dds_gallery', array($this, 'render_gallery'));
    }

    public function render_gallery() {

        $query = new WP_Query(array(
            'post_type' => 'dds_image',
            'posts_per_page' => -1,
            'orderby' => 'menu_order',
            'order' => 'ASC'
        ));

        $output = '<div style="display:flex;flex-wrap:wrap;gap:10px;">';

        while ($query->have_posts()) {
            $query->the_post();
            $output .= '<div>';
            $output .= get_the_post_thumbnail(get_the_ID(),'medium');
            $output .= '</div>';
        }

        wp_reset_postdata();
        $output .= '</div>';

        return $output;
    }
}