<?php
/**
 * Title: Hero Section
 * Slug: block-demo/hero
 * Categories: featured
 * Description: Full-width hero with heading, text, and a call-to-action button.
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"primary","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-background-color has-background">

	<!-- wp:heading {"level":1,"textColor":"white"} -->
	<h1 class="wp-block-heading has-white-color has-text-color">Welcome to Our Site</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"white"} -->
	<p class="has-white-color has-text-color">Add your intro text here. Tell visitors what this site is about.</p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button {"backgroundColor":"white","textColor":"primary"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-primary-color has-white-background-color has-text-color has-background wp-element-button">Get Started</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
