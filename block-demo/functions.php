<?php

add_action( 'init', function() {

	register_block_style( 'core/quote', [
		'name'  => 'bordered',
		'label' => 'Bordered',
	] );

} );
