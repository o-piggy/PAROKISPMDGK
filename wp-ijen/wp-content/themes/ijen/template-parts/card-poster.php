<?php
/**
 * Kartu poster untuk Pengumuman.
 */
$acara      = get_post_meta( get_the_ID(), 'tanggal_acara', true );
$kadaluarsa = get_post_meta( get_the_ID(), 'tanggal_kadaluarsa', true );
$lewat      = $kadaluarsa && $kadaluarsa < wp_date( 'Y-m-d' );
?>
<article <?php post_class( 'poster' . ( $lewat ? ' is-lewat' : '' ) ); ?>>
	<a href="<?php the_permalink(); ?>" class="poster-media">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'ijen-poster', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="card-placeholder">Pengumuman</span>
		<?php endif; ?>
	</a>
	<div class="poster-body">
		<h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="meta">
			<?php if ( $lewat ) : ?>
				<span class="badge badge-muted">Sudah lewat</span>
			<?php endif; ?>
			<?php echo esc_html( ijen_format_tgl( $acara ) ); ?>
		</p>
	</div>
</article>
