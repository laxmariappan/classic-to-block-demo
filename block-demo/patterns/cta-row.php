<?php
/**
 * Title: Call to Action Row
 * Slug: block-demo/cta-row
 * Categories: featured
 * Description: Two-column row with text on the left and a button on the right.
 */
?>
<!-- wp:group {"backgroundColor":"light-grey","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-light-grey-background-color has-background">

	<!-- wp:columns {"verticalAlignment":"center"} -->
	<div class="wp-block-columns are-vertically-aligned-center">

		<!-- wp:column {"width":"70%"} -->
		<div class="wp-block-column" style="flex-basis:70%">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">Ready to get started?</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p>Join thousands of users who trust us every day.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"30%","verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%">
			<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"backgroundColor":"primary","textColor":"white"} -->
				<div class="wp-block-button"><a class="wp-block-button__link has-white-color has-primary-background-color has-text-color has-background wp-element-button">Sign Up Free</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
