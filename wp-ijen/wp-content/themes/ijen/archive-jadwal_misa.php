<?php
/**
 * Halaman /jadwal-misa/.
 */
get_header();
?>
<header class="page-header">
	<div class="container">
		<h1 class="page-title">Jadwal Misa</h1>
		<p class="page-desc">Jadwal Misa di Gereja Katedral Ijen dan kapel-kapel di wilayah paroki.</p>
	</div>
</header>
<section class="section section-tight">
	<div class="container">
		<?php get_template_part( 'template-parts/jadwal-misa' ); ?>
		<?php if ( get_theme_mod( 'ijen_catatan_misa' ) ) : ?>
			<p class="jadwal-note"><?php echo nl2br( esc_html( get_theme_mod( 'ijen_catatan_misa' ) ) ); ?></p>
		<?php endif; ?>
		<?php
		$malang_raya = get_page_by_path( 'jadwal-misa-malang-raya' );
		if ( $malang_raya ) :
			?>
			<p style="margin-top:28px"><a class="btn btn-gold" href="<?php echo esc_url( get_permalink( $malang_raya ) ); ?>">Jadwal Misa paroki lain di Malang Raya &rarr;</a></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
