</main>

<footer class="site-footer">
	<div class="container footer-grid">
		<div>
			<h2 class="footer-title"><?php bloginfo( 'name' ); ?></h2>
			<p><?php bloginfo( 'description' ); ?></p>
			<?php if ( ijen_t_info( 'alamat' ) ) : ?>
				<p><?php echo esc_html( ijen_t_info( 'alamat' ) ); ?>
				<?php if ( ijen_t_info( 'peta_url' ) ) : ?>
					<br><a href="<?php echo esc_url( ijen_t_info( 'peta_url' ) ); ?>" target="_blank" rel="noopener">Lihat peta &rarr;</a>
				<?php endif; ?>
				</p>
			<?php endif; ?>
		</div>

		<div>
			<h2 class="footer-title">Sekretariat</h2>
			<ul class="plain">
				<?php if ( ijen_t_info( 'telepon' ) ) : ?>
					<li>Telp. <?php echo esc_html( ijen_t_info( 'telepon' ) ); ?></li>
				<?php endif; ?>
				<?php if ( ijen_t_info( 'whatsapp' ) ) : ?>
					<li>WA <?php echo esc_html( ijen_t_info( 'whatsapp' ) ); ?></li>
				<?php endif; ?>
				<?php if ( ijen_t_info( 'email' ) ) : ?>
					<li><a href="mailto:<?php echo esc_attr( ijen_t_info( 'email' ) ); ?>"><?php echo esc_html( ijen_t_info( 'email' ) ); ?></a></li>
				<?php endif; ?>
				<?php foreach ( ijen_t_lines( ijen_t_info( 'jam_kantor' ) ) as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div>
			<h2 class="footer-title">Tautan</h2>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'plain',
				'depth'          => 1,
				'fallback_cb'    => false,
			) );
			?>
			<ul class="plain social">
				<?php foreach ( array( 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'facebook' => 'Facebook' ) as $key => $label ) : ?>
					<?php if ( ijen_t_info( $key ) ) : ?>
						<li><a href="<?php echo esc_url( ijen_t_info( $key ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	<div class="container footer-bottom">
		&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> &middot; Keuskupan Malang
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
