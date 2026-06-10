<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
  <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
    <img
      src="http://192.168.56.101/wordpress/wp-content/uploads/2026/06/pagani-logo-png_seeklogo-527297.png"
      alt="<?php bloginfo( 'name' ); ?>"
    >
  </a>
  <nav class="site-nav" aria-label="Navegación principal">
    <a href="#marca">La Marca</a>
    <a href="#fundador">Fundador</a>
    <a href="#modelos">Modelos</a>
  </nav>
</header>
