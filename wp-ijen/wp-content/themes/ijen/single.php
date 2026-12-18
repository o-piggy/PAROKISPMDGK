<?php
/**
 * Satu konten (berita, pengumuman, warta, katekese, album, lingkungan, romo).
 */
get_header();

while ( have_posts() ) :
	the_post();
	$type        = get_post_type();
	$id          = get_the_ID();
	$archive_url = 'post' === $type
		? ( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) )
		: get_post_type_archive_link( $type );

	// Keterangan tambahan per jenis konten (label => nilai).
	$detail = array();
	if ( 'pengumuman' === $type ) {
		$detail = array(
			'Tanggal' => ijen_format_tgl( get_post_meta( $id, 'tanggal_acara', true ) ),
			'Jam'     => get_post_meta( $id, 'jam_acara', true ),
			'Lokasi'  => get_post_meta( $id, 'lokasi', true ),
		);
	} elseif ( 'lingkungan' === $type ) {
		$detail = array(
			'Wilayah'         => wp_strip_all_tags( (string) get_the_term_list( $id, 'wilayah', '', ', ' ) ),
			'Pesta pelindung' => get_post_meta( $id, 'pesta_pelindung', true ),
			'Ketua'           => get_post_meta( $id, 'ketua', true ),
			'Jumlah KK'       => get_post_meta( $id, 'jumlah_kk', true ),
		);
	} elseif ( 'romo' === $type ) {
		$detail = array(
			'Jabatan'    => get_post_meta( $id, 'jabatan', true ),
			'Masa tugas' => get_post_meta( $id, 'masa_tugas', true ),
		);
	}
	$detail = array_filter( $detail, 'strlen' );

	// Baris meta di bawah judul.
	if ( 'warta' === $type ) {
		$meta = trim( get_post_meta( $id, 'nama_minggu', true ) . ' · ' . ijen_format_tgl( get_post_meta( $id, 'tanggal_minggu', true ) ), ' ·' );
	} elseif ( 'album' === $type ) {
		$meta = ijen_format_tgl( get_post_meta( $id, 'tanggal_foto', true ) ) ?: ijen_tanggal();
	} elseif ( 'katekese' === $type ) {
		$meta = ijen_tanggal();
		$jenis = wp_strip_all_tags( (string) get_the_term_list( $id, 'jenis_katekese', '', ', ' ) );
		$masa  = get_post_meta( $id, 'masa_liturgi', true );
		$meta .= $jenis ? ' · ' . $jenis : '';
		$meta .= $masa ? ' · Masa ' . $masa : '';
	} elseif ( in_array( $type, array( 'lingkungan', 'romo', 'pengumuman' ), true ) ) {
		$meta = '';
	} else {
		$meta = ijen_tanggal();
	}
	?>
	<article <?php post_class( 'single' ); ?>>
		<header class="page-header">
			<div class="container container-narrow">
				<?php if ( $archive_url ) : ?>
					<a class="back-link" href="<?php echo esc_url( $archive_url ); ?>">&larr; <?php echo esc_html( ijen_type_label() ); ?></a>
				<?php endif; ?>
				<h1 class="page-title"><?php echo esc_html( ( 'lingkungan' === $type ? 'Lingkungan ' : '' ) . get_the_title() ); ?></h1>
				<?php if ( $meta ) : ?>
					<p class="meta"><?php echo esc_html( $meta ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<div class="container container-narrow section-tight">
			<?php if ( $detail ) : ?>
				<dl class="detail-box">
					<?php foreach ( $detail as $label => $value ) : ?>
						<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>

			<?php if ( has_post_thumbnail() && in_array( $type, array( 'post', 'pengumuman', 'lingkungan', 'romo' ), true ) ) : ?>
				<figure class="single-media <?php echo in_array( $type, array( 'pengumuman', 'romo' ), true ) ? 'is-poster' : ''; ?>">
					<?php the_post_thumbnail( 'large' ); ?>
				</figure>
			<?php endif; ?>

			<div class="prose">
				<?php the_content(); ?>
			</div>

			<?php
			if ( in_array( $type, array( 'post', 'katekese', 'warta' ), true ) ) :
				$prev = get_previous_post();
				$next = get_next_post();
				if ( $prev || $next ) :
					?>
					<nav class="post-nav" aria-label="Navigasi">
						<?php if ( $prev ) : ?>
							<a href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><span>&larr; Sebelumnya</span><?php echo esc_html( get_the_title( $prev ) ); ?></a>
						<?php endif; ?>
						<?php if ( $next ) : ?>
							<a class="next" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><span>Berikutnya &rarr;</span><?php echo esc_html( get_the_title( $next ) ); ?></a>
						<?php endif; ?>
					</nav>
					<?php
				endif;
			endif;
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
