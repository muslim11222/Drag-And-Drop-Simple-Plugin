<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Drag_Drop_Sorter {

    public function __construct() {
        new Drag_Drop_Post_Type();
        new Drag_Drop_Admin();
        new Drag_Drop_Ajax();
        new Drag_Drop_Shortcode();
    }
}