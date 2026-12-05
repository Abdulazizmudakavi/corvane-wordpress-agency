<?php
/**
 * Title: Studio numbers
 * Slug: corvane/stats
 * Categories: corvane
 * Description: A row of four headline figures on a sand background.
 * Viewport Width: 1400
 *
 * @package Corvane
 */

$stats = array(
	array( '2019', 'Studio founded' ),
	array( '60+', 'Websites launched' ),
	array( '1.4s', 'Median load time on our builds' ),
	array( '100%', 'Editable by your own team' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent-5","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns -->
	<div class="wp-block-columns">
		<?php foreach ( $stats as $stat ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"2.75rem","fontWeight":"600","letterSpacing":"-0.03em","lineHeight":"1"}}} -->
			<p style="font-size:2.75rem;font-weight:600;letter-spacing:-0.03em;line-height:1"><?php echo esc_html( $stat[0] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"accent-4"} -->
			<p class="has-accent-4-color has-text-color"><?php echo esc_html( $stat[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
	<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.75rem"}},"textColor":"accent-4"} -->
	<p class="has-accent-4-color has-text-color" style="font-size:0.75rem">Figures belong to the fictional Corvane Studio and are illustrative.</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
