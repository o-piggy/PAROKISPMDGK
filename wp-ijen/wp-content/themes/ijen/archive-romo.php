<?php
/**
 * Halaman /romo/: yang sedang berkarya dan riwayat.
 */
get_header();
$aktif   = ijen_romo( 'aktif' );
$riwayat = ijen_romo( 'riwayat' );
?>
<header class="page-header">
	<div class="container">
		<h1 class="page-title">Romo &amp; Rohaniwan</h1>
		<p class="page-desc">Uskup dan para romo yang melayani umat Paroki Santa Perawan Maria dari Gunung Karmel.</p>
	</div>
</header>
<section class="section section-tight">
	<div class="container">
		<?php if ( $aktif ) : ?>
			<h2 class="section-title" style="margin-bottom:20px">Sedang berkarya</h2>
			<div class="grid grid-4 romo-grid">
				<?php foreach ( $aktif as $r ) : ?>
					<?php get_template_part( 'template-parts/romo', null, array( 'post' => $r ) ); ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ( $riwayat ) : ?>
			<h2 class="section-title" style="margin:48px 0 20px">Pernah berkarya di paroki ini</h2>
			<div class="grid grid-4 romo-grid">
				<?php foreach ( $riwayat as $r ) : ?>
					<?php get_template_part( 'template-parts/romo', null, array( 'post' => $r ) ); ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
