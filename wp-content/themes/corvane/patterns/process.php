<?php
/**
 * Title: Our process
 * Slug: corvane/process
 * Categories: corvane
 * Description: Four numbered steps on a dark forest background.
 * Viewport Width: 1400
 *
 * @package Corvane
 */

$steps = array(
	array( '01', 'Discover', 'A workshop to understand your goals, audience and what success looks like in numbers.' ),
	array( '02', 'Design', 'Wireframes, then high-fidelity designs for mobile and desktop, reviewed together.' ),
	array( '03', 'Build', 'A WordPress block theme and reusable patterns, tested for speed and accessibility.' ),
	array( '04', 'Launch & grow', 'Training for your team, a smooth launch, and monthly care once you are live.' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}},"elements":{"heading":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"accent-3","textColor":"base","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-base-color has-accent-3-background-color has-text-color has-background has-heading-color" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"layout":{"type":"constrained","contentSize":"680px","justifyContent":"left"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"corvane-eyebrow","style":{"typography":{"fontSize":"0.75rem"}},"textColor":"accent-2"} -->
		<p class="corvane-eyebrow has-accent-2-color has-text-color" style="font-size:0.75rem">How we work</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading -->
		<h2 class="wp-block-heading">A clear process, from first call to launch day.</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--60)">
		<?php foreach ( $steps as $step ) : ?>
		<!-- wp:column {"style":{"border":{"top":{"color":"#ffffff33","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"}}}} -->
		<div class="wp-block-column" style="border-top-color:#ffffff33;border-top-width:1px;padding-top:var(--wp--preset--spacing--40)">
			<!-- wp:paragraph {"className":"corvane-step-number","style":{"typography":{"fontSize":"0.875rem"}},"textColor":"accent-2"} -->
			<p class="corvane-step-number has-accent-2-color has-text-color" style="font-size:0.875rem"><?php echo esc_html( $step[0] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $step[1] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"color":{"text":"#d5ddd9"}}} -->
			<p class="has-text-color" style="color:#d5ddd9"><?php echo esc_html( $step[2] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
