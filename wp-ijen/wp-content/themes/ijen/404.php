<?php
get_header();
?>
<header class="page-header">
	<div class="container container-narrow">
		<h1 class="page-title">Halaman tidak ditemukan</h1>
		<p class="page-desc">Maaf, halaman yang Anda cari tidak ada atau sudah dipindahkan.</p>
	</div>
</header>
<section class="section section-tight">
	<div class="container container-narrow">
		<?php get_search_form(); ?>
		<p><a class="btn btn-gold" href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke Beranda</a></p>
	</div>
</section>
<?php
get_footer();
