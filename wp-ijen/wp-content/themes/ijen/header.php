<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#konten">Langsung ke isi</a>

<header class="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php
			$logo_id = get_theme_mod( 'custom_logo' );
			if ( $logo_id ) {
				echo wp_get_attachment_image( $logo_id, 'thumbnail', false, array( 'class' => 'brand-logo', 'alt' => '' ) );
			}
			?>
			<span class="brand-text">
				<span class="brand-name"><?php bloginfo( 'name' ); ?></span>
				<span class="brand-sub"><?php bloginfo( 'description' ); ?></span>
			</span>
		</a>

		<button class="nav-toggle" aria-expanded="false" aria-controls="nav-utama">
			<span class="nav-toggle-bar"></span>
			<span class="screen-reader-text">Menu</span>
		</button>

		<nav id="nav-utama" class="nav-utama" aria-label="Menu utama">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'utama',
				'container'      => false,
				'fallback_cb'    => 'ijen_menu_fallback',
				'depth'          => 2,
			) );
			?>
		</nav>
	</div>
</header>

<main id="konten" class="site-main">
