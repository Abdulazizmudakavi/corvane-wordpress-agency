<?php
/**
 * Corvane child theme setup.
 *
 * @package Corvane
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load the parent and child stylesheets on the front end, and the child styles in the editor
 * so what editors see matches the live site.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$version = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'corvane-style', get_stylesheet_uri(), array(), $version );
	}
);

add_action(
	'after_setup_theme',
	static function () {
		add_editor_style( 'style.css' );
	}
);

/**
 * Group the theme's patterns under their own category in the block inserter.
 */
add_action(
	'init',
	static function () {
		register_block_pattern_category(
			'corvane',
			array(
				'label'       => __( 'Corvane', 'corvane' ),
				'description' => __( 'Sections designed for the Corvane Studio site.', 'corvane' ),
			)
		);
	}
);

/**
 * Fictional case studies shown in the work patterns: [image, title, category, summary].
 *
 * @return array<int, array<int, string>>
 */
function corvane_works() {
	return array(
		array( 'work-terra', 'Terra Ceramics', 'Brand · WooCommerce', 'A calm online store for a handmade pottery studio, with a product catalogue the owners update themselves.' ),
		array( 'work-ledger', 'Ledgerly', 'SaaS · Website design', 'A marketing site for a bookkeeping app that explains a complex product in three simple scrolls.' ),
		array( 'work-bloom', 'Bloom Wellness', 'WordPress · Booking', 'A clinic website with service pages, practitioner profiles and an online booking flow.' ),
		array( 'work-transit', 'Transit Labs', 'Strategy · Web app UI', 'Design system and dashboard screens for a logistics start-up tracking deliveries in real time.' ),
		array( 'work-harvest', 'Harvest Co-op', 'WordPress · Content', 'A multilingual site for a farming co-operative, built around stories from member farmers.' ),
		array( 'work-north', 'North Peak Outdoors', 'WooCommerce · Speed', 'Rebuilt a slow outdoor-gear store and cut its mobile load time by more than half.' ),
	);
}

