<?php
/**
 * Kartu konten standar (berita, katekese, galeri, dll.).
 */
?>
<article <?php post_class( 'card' ); ?>>
	<a class="card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'ijen-card', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="card-placeholder"><?php echo esc_html( ijen_type_label() ); ?></span>
		<?php endif; ?>
	</a>
	<div class="card-body">
		<p class="meta">
			<?php
			$label = ijen_type_label();
			if ( $label && ! is_post_type_archive() && ! is_home() ) {
				echo '<span class="badge">' . esc_html( $label ) . '</span> ';
			}
			echo esc_html( ijen_tanggal() );
			?>
		</p>
		<h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( 'album' !== get_post_type() && 'lingkungan' !== get_post_type() ) : ?>
			<p class="card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
		<?php endif; ?>
	</div>
</article>
