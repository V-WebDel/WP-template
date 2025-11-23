<!doctype html>

<html <?php language_attributes(); ?>>

	<?php get_template_part( '/template-parts/head' ); ?>

	<body <?php body_class(); ?>>

		<?php wp_body_open(); ?>
		<?php get_template_part( '/template-parts/metrics/metrics' ); ?>

		<div class="wrapper">
		
	        <?php get_template_part( '/template-parts/header' ); ?>