<?php

add_action( 'init', function() {

    register_block_style( 'core/quote', [
        'name'  => 'bordered',
        'label' => 'Bordered',
    ] );

    register_block_pattern( 'block-demo/hero', [
        'title'      => 'Simple Hero',
        'categories' => [ 'featured' ],
        'content'    => '<!-- wp:group {"layout":{"type":"constrained"}} --><div class="wp-block-group"><!-- wp:heading {"level":1} --><h1>Welcome</h1><!-- /wp:heading --><!-- wp:paragraph --><p>Replace this with your intro text.</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
    ] );

} );
