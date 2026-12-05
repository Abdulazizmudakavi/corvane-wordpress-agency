<?php
/**
 * Title: Featured work
 * Slug: corvane/featured-work
 * Categories: corvane, portfolio
 * Description: Heading, link to the portfolio and the three most recent case studies.
 * Viewport Width: 1400
 *
 * @package Corvane
 */

$base  = get_stylesheet_directory_uri() . '/assets/images/';
$works = array_slice( corvane_works(), 0, 3 );
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"corvane-eyebrow","style":{"typography":{"fontSize":"0.75rem"}},"textColor":"accent-1"} -->
			<p class="corvane-eyebrow has-accent-1-color has-text-color" style="font-size:0.75rem">Selected work</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading -->
			<h2 class="wp-block-heading">Recent projects we&#8217;re proud of.</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/portfolio/">View all work</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)">
		<?php foreach ( $works as $work ) : ?>
		<!-- wp:group {"className":"corvane-work","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group corvane-work">
			<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
			<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $base . $work[0] . '.svg' ); ?>" alt="<?php echo esc_attr( 'Abstract artwork for the ' . $work[1] . ' case study' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
			<!-- /wp:image -->
			<!-- wp:paragraph {"className":"corvane-eyebrow","style":{"typography":{"fontSize":"0.75rem"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"textColor":"accent-1"} -->
			<p class="corvane-eyebrow has-accent-1-color has-text-color" style="margin-top:var(--wp--preset--spacing--40);font-size:0.75rem"><?php echo esc_html( $work[2] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $work[1] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"accent-4"} -->
			<p class="has-accent-4-color has-text-color"><?php echo esc_html( $work[3] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
