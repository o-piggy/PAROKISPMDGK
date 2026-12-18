<?php
/**
 * Kartu romo. $args['post'] = WP_Post.
 */
$r = $args['post'];
$jabatan = get_post_meta( $r->ID, 'jabatan', true );
$masa    = get_post_meta( $r->ID, 'masa_tugas', true );
?>
<figure class="romo">
	<?php
	if ( has_post_thumbnail( $r ) ) {
		echo get_the_post_thumbnail( $r, 'ijen-portrait', array( 'class' => 'romo-foto', 'loading' => 'lazy' ) );
	} else {
		echo '<span class="romo-foto card-placeholder">' . esc_html( mb_substr( get_the_title( $r ), 0, 1 ) ) . '</span>';
	}
	?>
	<figcaption>
		<strong><?php echo esc_html( get_the_title( $r ) ); ?></strong>
		<?php if ( $jabatan ) : ?>
			<span><?php echo esc_html( $jabatan ); ?></span>
		<?php endif; ?>
		<?php if ( $masa ) : ?>
			<span class="meta"><?php echo esc_html( $masa ); ?></span>
		<?php endif; ?>
	</figcaption>
</figure>
