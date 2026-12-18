<?php
/**
 * Beranda.
 */
get_header();

$link_pengumuman = get_post_type_archive_link( 'pengumuman' );
$link_warta      = get_post_type_archive_link( 'warta' );
$link_katekese   = get_post_type_archive_link( 'katekese' );
$link_galeri     = get_post_type_archive_link( 'album' );
$link_jadwal     = get_post_type_archive_link( 'jadwal_misa' );
$posts_page      = get_option( 'page_for_posts' );
$link_berita     = $posts_page ? get_permalink( $posts_page ) : home_url( '/' );
?>

<section class="hero" style="--hero-img:url('<?php echo esc_url( ijen_hero_url() ); ?>')">
	<div class="container hero-inner">
		<p class="eyebrow"><?php echo esc_html( get_theme_mod( 'ijen_hero_kecil', 'Katedral Ijen · Keuskupan Malang' ) ); ?></p>
		<h1 class="hero-title"><?php echo esc_html( get_theme_mod( 'ijen_hero_judul', 'Paroki Santa Perawan Maria dari Gunung Karmel' ) ); ?></h1>
		<p class="hero-text"><?php echo esc_html( get_theme_mod( 'ijen_hero_teks', 'Persekutuan umat beriman yang disinari terang Kitab Suci, menjadi garam dan terang bagi sesama.' ) ); ?></p>
		<div class="hero-actions">
			<a class="btn btn-gold" href="#jadwal">Jadwal Misa</a>
			<?php if ( $link_pengumuman ) : ?>
				<a class="btn btn-ghost" href="<?php echo esc_url( $link_pengumuman ); ?>">Pengumuman</a>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php /* ---------------- Jadwal Misa ---------------- */ ?>
<section id="jadwal" class="section section-jadwal">
	<div class="container">
		<?php get_template_part( 'template-parts/jadwal-misa' ); ?>
		<?php if ( get_theme_mod( 'ijen_catatan_misa' ) ) : ?>
			<p class="jadwal-note"><?php echo nl2br( esc_html( get_theme_mod( 'ijen_catatan_misa' ) ) ); ?></p>
		<?php endif; ?>
		<?php
		$banner = get_theme_mod( 'ijen_banner' );
		if ( $banner ) :
			?>
			<div class="banner"><?php echo wp_get_attachment_image( $banner, 'large' ); ?></div>
		<?php endif; ?>
	</div>
</section>

<?php /* ---------------- Pengumuman aktif ---------------- */ ?>
<?php
$pengumuman = function_exists( 'ijen_pengumuman_aktif' ) ? ijen_pengumuman_aktif( 4 ) : array();
if ( $pengumuman ) :
	?>
	<section class="section">
		<div class="container">
			<div class="section-head">
				<h2 class="section-title">Pengumuman &amp; Undangan</h2>
				<a class="link-more" href="<?php echo esc_url( $link_pengumuman ); ?>">Semua pengumuman &rarr;</a>
			</div>
			<div class="grid grid-4">
				<?php
				global $post;
				foreach ( $pengumuman as $post ) :
					setup_postdata( $post );
					get_template_part( 'template-parts/card', 'poster' );
				endforeach;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php /* ---------------- Berita terbaru ---------------- */ ?>
<?php
$berita = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) );
if ( $berita->have_posts() ) :
	?>
	<section class="section section-alt">
		<div class="container">
			<div class="section-head">
				<h2 class="section-title">Berita Paroki</h2>
				<a class="link-more" href="<?php echo esc_url( $link_berita ); ?>">Semua berita &rarr;</a>
			</div>
			<div class="grid grid-3">
				<?php
				while ( $berita->have_posts() ) :
					$berita->the_post();
					get_template_part( 'template-parts/card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php /* ---------------- Warta + Katekese ---------------- */ ?>
<section class="section">
	<div class="container two-col">
		<?php
		$warta = new WP_Query( array( 'post_type' => 'warta', 'posts_per_page' => 1 ) );
		if ( $warta->have_posts() ) :
			$warta->the_post();
			?>
			<article class="warta-box">
				<p class="eyebrow eyebrow-dark">Warta Mingguan</p>
				<h2 class="warta-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="warta-content prose"><?php the_content(); ?></div>
				<a class="link-more" href="<?php echo esc_url( $link_warta ); ?>">Warta minggu sebelumnya &rarr;</a>
			</article>
			<?php
			wp_reset_postdata();
		endif;
		?>

		<?php
		$katekese = new WP_Query( array( 'post_type' => 'katekese', 'posts_per_page' => 5 ) );
		if ( $katekese->have_posts() ) :
			?>
			<aside class="katekese-box">
				<p class="eyebrow eyebrow-dark">Pewartaan</p>
				<h2 class="section-title">Katekese</h2>
				<ul class="list-links">
					<?php
					while ( $katekese->have_posts() ) :
						$katekese->the_post();
						?>
						<li>
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							<span class="meta"><?php echo esc_html( ijen_tanggal() ); ?></span>
						</li>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</ul>
				<a class="link-more" href="<?php echo esc_url( $link_katekese ); ?>">Semua katekese &rarr;</a>
			</aside>
		<?php endif; ?>
	</div>
</section>

<?php /* ---------------- Romo ---------------- */ ?>
<?php
$romo = ijen_romo( 'aktif' );
if ( $romo ) :
	?>
	<section class="section section-alt">
		<div class="container">
			<div class="section-head">
				<h2 class="section-title">Uskup &amp; Romo yang Berkarya</h2>
				<a class="link-more" href="<?php echo esc_url( get_post_type_archive_link( 'romo' ) ); ?>">Selengkapnya &rarr;</a>
			</div>
			<div class="grid grid-4 romo-grid">
				<?php foreach ( $romo as $r ) : ?>
					<?php get_template_part( 'template-parts/romo', null, array( 'post' => $r ) ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php /* ---------------- Galeri ---------------- */ ?>
<?php
$galeri = new WP_Query( array( 'post_type' => 'album', 'posts_per_page' => 6 ) );
if ( $galeri->have_posts() ) :
	?>
	<section class="section">
		<div class="container">
			<div class="section-head">
				<h2 class="section-title">Galeri</h2>
				<a class="link-more" href="<?php echo esc_url( $link_galeri ); ?>">Semua album &rarr;</a>
			</div>
			<div class="galeri-strip">
				<?php
				while ( $galeri->have_posts() ) :
					$galeri->the_post();
					?>
					<a class="galeri-item" href="<?php the_permalink(); ?>">
						<?php the_post_thumbnail( 'ijen-card' ); ?>
						<span><?php the_title(); ?></span>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
