<?php
/** Topic help page pattern. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'title'       => __( 'Topic help page', 'ultimate-faqs' ),
	'description' => _x( 'A ready-to-use help page with an introduction, FAQs grouped by category, and a next-step message. Use FAQs for just the FAQ list.', 'Block pattern description', 'ultimate-faqs' ),
	'categories'  => array( 'ewd-ufaq-block-patterns' ),
	'content'     => '<!-- wp:group --><div class="wp-block-group">'
		. '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html__( 'Help by topic', 'ultimate-faqs' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Browse these topics to find answers to common questions.', 'ultimate-faqs' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:ultimate-faqs/ewd-ufaq-display-faq-block ' . serialize_block_attributes( array(
			'group_by_category' => 'yes',
			'empty_message'     => __( 'No answers have been published here yet.', 'ultimate-faqs' ),
		) ) . ' /-->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'If you need more help, contact the site owner.', 'ultimate-faqs' ) . '</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->',
);
