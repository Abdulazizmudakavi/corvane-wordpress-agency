<?php
/**
 * Title: Services grid
 * Slug: corvane/services-grid
 * Categories: corvane, services
 * Description: Section heading with six service cards in a responsive grid.
 * Viewport Width: 1400
 *
 * @package Corvane
 */

$services = array(
	array( '01', 'Brand & strategy', 'Positioning, messaging and a visual identity that tells customers who you are and why you are different.' ),
	array( '02', 'Website design', 'Clean, conversion-focused layouts designed in Figma and tested on real devices before a line of code is written.' ),
	array( '03', 'WordPress development', 'Custom block themes, Gutenberg patterns and Elementor builds that your team can edit with confidence.' ),
	array( '04', 'WooCommerce stores', 'Product catalogues, payments setup, shipping rules and checkout flows that make buying feel effortless.' ),
	array( '05', 'Speed & SEO', 'Core Web Vitals tuning, image optimisation, technical SEO and analytics so the right people find you.' ),
	array( '06', 'Care plans', 'Updates, backups, uptime monitoring and small content changes, handled every month without fuss.' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"layout":{"type":"constrained","contentSize":"680px","justifyContent":"left"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"corvane-eyebrow","style":{"typography":{"fontSize":"0.75rem"}},"textColor":"accent-1"} -->
		<p class="corvane-eyebrow has-accent-1-color has-text-color" style="font-size:0.75rem">What we do</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading -->
		<h2 class="wp-block-heading">Everything you need to launch and grow online.</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","minimumColumnWidth":"20rem"}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)">
		<?php foreach ( $services as $service ) : ?>
		<!-- wp:group {"className":"corvane-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"20px","width":"1px","color":"#1212141f"}},"backgroundColor":"white","layout":{"type":"default"}} -->
		<div class="wp-block-group corvane-card has-border-color has-white-background-color has-background" style="border-color:#1212141f;border-width:1px;border-radius:20px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
			<!-- wp:paragraph {"className":"corvane-eyebrow","style":{"typography":{"fontSize":"0.75rem"}},"textColor":"accent-1"} -->
			<p class="corvane-eyebrow has-accent-1-color has-text-color" style="font-size:0.75rem"><?php echo esc_html( $service[0] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $service[1] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"accent-4"} -->
			<p class="has-accent-4-color has-text-color"><?php echo esc_html( $service[2] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
