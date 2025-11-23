<head>

	<meta charset="<?php bloginfo( 'charset' ); ?>">

	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<link rel="apple-touch-icon" sizes="180x180" href="<?= get_template_directory_uri() ?>/assets/favicons/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="<?= get_template_directory_uri() ?>/assets/favicons/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="<?= get_template_directory_uri() ?>/assets/favicons/favicon-16x16.png">
	<link rel="mask-icon" href="<?= get_template_directory_uri() ?>/assets/favicons/safari-pinned-tab.svg" color="#5bbad5">

	<meta name="apple-mobile-web-app-title" content="Project">
	<meta name="application-name" content="Project">
	<meta name="msapplication-TileColor" content="#ffffff">
	<meta name="theme-color" content="#ffffff">

	<meta property="og:image" content="<?= get_template_directory_uri() ?>/assets/img/logotype.jpg">
	<meta property="og:image:width" content="900">
	<meta property="og:image:height" content="600">
	

	<?php wp_head(); ?>
	
	<?php get_template_part( '/template-parts/metrics/metrics-head' ); ?>

</head>