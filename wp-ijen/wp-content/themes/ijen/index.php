<?php
/**
 * Daftar konten: Berita, arsip jenis konten, kategori, pencarian.
 */
get_header();

$type = get_query_var( 'post_type' );
if ( is_array( $type ) ) {
	$type = reset( $type );
}
if ( ! $type ) {
	$type = is_search() ? 'search' : 'post';
}

if ( is_home() ) {
	$judul = get_the_title( get_option( 'page_for_posts' ) ) ?: 'Berita';
} elseif ( is_search() ) {
	$judul = 'Hasil pencarian: ' . get_search_query();
} else {
	$judul = get_the_archive_title();
}

$deskripsi = '';
if ( is_post_type_archive() ) {
	$obj       = get_post_type_object( $type );
	$deskripsi = $obj ? $obj->description : '';
} elseif ( is_tax() || is_category() ) {
	$deskripsi = term_description();
}

$layout = 'cards';
if ( in_array( $type, array( 'warta', 'katekese' ), true ) || is_search() ) {
	$layout = 'list';
} elseif ( 'pengumuman' === $type ) {
	$layout = 'posters';
}
?>

<header class="page-header">
	<div class="container">
		<h1 class="page-title"><?php echo esc_html( wp_strip_all_tags( $judul ) ); ?></h1>
		<?php if ( $deskripsi ) : ?>
			<div class="page-desc"><?php echo wp_kses_post( $deskripsi ); ?></div>
		<?php endif; ?>
		<?php if ( 'katekese' === $type || is_tax( 'jenis_katekese' ) ) : ?>
			<?php
			$seri = get_terms( array( 'taxonomy' => 'jenis_katekese', 'hide_empty' => true ) );
			if ( $seri && ! is_wp_error( $seri ) ) :
				?>
				<nav class="chips" aria-label="Seri">
					<a class="chip <?php echo is_post_type_archive() ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'katekese' ) ); ?>">Semua</a>
					<?php foreach ( $seri as $term ) : ?>
						<a class="chip <?php echo is_tax( 'jenis_katekese', $term->term_id ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</header>

<section class="section section-tight">
	<div class="container">
		<?php if ( have_posts() ) : ?>

			<?php if ( 'list' === $layout ) : ?>
				<ul class="list-entries">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<li class="list-entry">
							<p class="meta">
								<?php if ( is_search() && ijen_type_label() ) : ?>
									<span class="badge"><?php echo esc_html( ijen_type_label() ); ?></span>
								<?php endif; ?>
								<?php echo esc_html( ijen_tanggal() ); ?>
							</p>
							<h2 class="list-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
						</li>
					<?php endwhile; ?>
				</ul>

			<?php elseif ( 'posters' === $layout ) : ?>
				<div class="grid grid-4">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/card', 'poster' );
					endwhile;
					?>
				</div>

			<?php else : ?>
				<div class="grid grid-3">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/card' );
					endwhile;
					?>
				</div>
			<?php endif; ?>

			<div class="pagination">
				<?php
				the_posts_pagination( array(
					'prev_text' => '&larr; Sebelumnya',
					'next_text' => 'Berikutnya &rarr;',
				) );
				?>
			</div>

		<?php else : ?>
			<p class="empty">Belum ada konten di sini.</p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
