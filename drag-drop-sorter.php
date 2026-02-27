<?php
/*
Plugin Name: Drag & Drop Sorter
Description: Drag & Drop Image Sorter with admin ordering and shortcode gallery
Version: 1.0.0
*/

if (!defined('ABSPATH')) exit;

define('DDS_PATH', plugin_dir_path(__FILE__));
define('DDS_URL', plugin_dir_url(__FILE__));

// Include all files
require_once DDS_PATH . 'includes/post-type.php';
require_once DDS_PATH . 'includes/admin-assets.php';
require_once DDS_PATH . 'includes/ajax-handler.php';
require_once DDS_PATH . 'includes/gallery-shortcode.php';

// Initialize all classes
new Drag_Drop_Post_Type();
new Drag_Drop_Admin();
new Drag_Drop_Ajax();
new Drag_Drop_Shortcode();