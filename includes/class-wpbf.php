<?php

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// --------------------------------------------------------------
// Page Builder Framework: Remove meta boxes from sidebar
// --------------------------------------------------------------

// Remove meta boxes from sidebar
function prefix_remove_pbf_metaboxes_funerals() {
  remove_meta_box( 'wpbf' , 'funeral-notice' , 'side' );
  remove_meta_box( 'wpbf_header' , 'funeral-notice' , 'side' );
  remove_meta_box( 'wpbf_sidebar' , 'funeral-notice' , 'side' );
  remove_meta_box( 'tagsdiv-funeral-location' , 'funeral-notice' , 'side' );
  remove_meta_box( 'generate_layout_options_meta_box' , 'funeral-notice' , 'side' );
  
}
add_action( 'admin_head' , 'prefix_remove_pbf_metaboxes_funerals' );


// Let staff who can read private pages see them in builder REST lists.
//
// Only a query that asks for published posts, or doesn't ask for a status, is
// widened. Never replace another status: on an upload WordPress looks for a
// binned post using the same name, and when this answered with the live page
// instead, WordPress renamed that page to "{slug}__trashed". An image called
// funeral.jpg moved every notice on a site that way (3.2.6).
add_action( 'pre_get_posts', function( $query ) {
	if ( ! defined( 'REST_REQUEST' ) || ! REST_REQUEST ) {
		return;
	}

	$status = array_filter( (array) $query->get( 'post_status' ) );
	if ( $status && array( 'publish' ) !== array_values( $status ) ) {
		return;
	}

	if ( ! current_user_can( 'read_private_pages' ) ) {
		return;
	}

	$query->set( 'post_status', array( 'private', 'publish' ) );
} );
