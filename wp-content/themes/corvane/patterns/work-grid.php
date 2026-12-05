<?php
/**
 * Title: Work grid
 * Slug: corvane/work-grid
 * Categories: corvane, portfolio
 * Description: Grid of case-study cards (image, category, title, summary). Used on Home (first three) and Portfolio (all).
 * Viewport Width: 1400
 *
 * @package Corvane
 */

$base  = get_stylesheet_directory_uri() . '/assets/images/';
$works = corvane_works();
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"grid","minimumColumnWidth":"22rem"}} -->
	<div class="wp-block-group">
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
	<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"},"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"textColor":"accent-4"} -->
	<p class="has-accent-4-color has-text-color" style="margin-top:var(--wp--preset--spacing--60);font-size:0.875rem">All projects and brands shown are fictional examples created for this demonstration site.</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
