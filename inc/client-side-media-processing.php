<?php
/**
 * Disabled the Client-Side Media Processing feature for WordPress 7.0 and above.
 * @package GWT
 * @since Government Website Template v27.1.1
 * eol-8
 */
add_filter( 'wp_client_side_media_processing_enabled', '__return_false' );