<?php
/**
 * Daftar lingkungan, dikelompokkan per wilayah.
 * Juga dipakai untuk halaman satu wilayah (taxonomy-wilayah.php).
 */
get_header();

$is_one = is_tax( 'wilayah' );
$terms  = $is_one
	? array( get_queried_object() )
	: get_terms( array(
		'taxonomy'   => 'wilayah',
		'hide_empty' => false,
		'orderby'    => 'term_order',
	) );

if ( ! $is_one && ! is_wp_error( $terms ) ) {
	// Urutkan "Wilayah 1, 2, … 12" secara alami.
	usort( $terms, function ( $a, $b ) {
		return strnatcmp( $a->name, $b->name );
	} );
}
?>

<header class="page-header">
	<div class="container">
		<h1 class="page-title"><?php echo $is_one ? esc_html( single_term_title( '', false ) ) : 'Wilayah &amp; Lingkungan'; ?></h1>
		<div class="page-desc">
			<?php if ( $is_one ) : ?>
				<?php echo wp_kses_post( term_description() ); ?>
			<?php else : ?>
				<p>Paroki kita terdiri dari 12 wilayah dan 32 lingkungan. Pilih lingkungan untuk melihat profilnya.</p>
			<?php endif; ?>
		</div>
	</div>
</header>

<section class="section section-tight">
	<div class="container wilayah-grid">
		<?php if ( ! is_wp_error( $terms ) ) : ?>
			<?php foreach ( $terms as $term ) : ?>
				<?php
				$items = get_posts( array(
					'post_type'      => 'lingkungan',
					'posts_per_page' => -1,
					'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
					'tax_query'      => array(
						array(
							'taxonomy' => 'wilayah',
							'terms'    => $term->term_id,
						),
					),
				) );
				?>
				<div class="wilayah-card">
					<h2 class="wilayah-title"><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a></h2>
					<ul class="plain">
						<?php foreach ( $items as $item ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
