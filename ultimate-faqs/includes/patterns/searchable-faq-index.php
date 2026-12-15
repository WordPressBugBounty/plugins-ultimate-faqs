<?php
/** Searchable FAQ index pattern. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'title'       => __( 'Searchable FAQ index', 'ultimate-faqs' ),
	'description' => _x( 'A ready-to-use FAQ page with an introduction, search, and answers shown before visitors type. Use Search FAQs for just the search block.', 'Block pattern description', 'ultimate-faqs' ),
	'categories'  => array( 'ewd-ufaq-block-patterns' ),
	'content'     => '<!-- wp:group --><div class="wp-block-group">'
		. '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html__( 'Find an answer', 'ultimate-faqs' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Search for a question or browse the answers below.', 'ultimate-faqs' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:ultimate-faqs/ewd-ufaq-search-block ' . serialize_block_attributes( array(
			'show_on_load'  => 'yes',
			'empty_message' => __( 'No answers have been published here yet.', 'ultimate-faqs' ),
		) ) . ' /--></div><!-- /wp:group -->',
);
