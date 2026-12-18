<?php
/**
 * Kartu jadwal Misa (beranda & halaman Jadwal Misa).
 * Data dari menu admin "Jadwal Misa": satu entri = satu tempat + hari.
 */
$groups = ijen_jadwal_misa();
if ( ! $groups ) {
	if ( current_user_can( 'edit_posts' ) ) {
		echo '<p class="empty">Jadwal Misa belum diisi. Tambahkan lewat menu admin <strong>Jadwal Misa</strong>.</p>';
	}
	return;
}
?>
<div class="jadwal-grid">
	<?php foreach ( $groups as $jenis => $items ) : ?>
		<?php
		// Kelompokkan per tempat agar "Gereja Katedral" tidak berulang.
		$per_tempat = array();
		foreach ( $items as $p ) {
			$per_tempat[ get_the_title( $p ) ][] = $p;
		}
		?>
		<div class="jadwal-card">
			<h2 class="jadwal-title"><?php echo esc_html( ijen_jenis_misa_label( $jenis ) ); ?></h2>
			<?php foreach ( $per_tempat as $tempat => $rows ) : ?>
				<p class="jadwal-tempat"><?php echo esc_html( $tempat ); ?></p>
				<dl class="jadwal-list">
					<?php foreach ( $rows as $p ) : ?>
						<?php $ket = get_post_meta( $p->ID, 'keterangan', true ); ?>
						<div class="jadwal-row">
							<dt><?php echo esc_html( get_post_meta( $p->ID, 'hari', true ) ); ?></dt>
							<dd>
								<?php echo esc_html( get_post_meta( $p->ID, 'jam', true ) ); ?>
								<?php if ( $ket ) : ?>
									<small><?php echo esc_html( $ket ); ?></small>
								<?php endif; ?>
							</dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endforeach; ?>
		</div>
	<?php endforeach; ?>
</div>
