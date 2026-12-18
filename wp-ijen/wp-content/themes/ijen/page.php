<?php
/**
 * Halaman statis (Sejarah, Visi Misi, DPP, dll.).
 */
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<header class="page-header">
			<div class="container container-narrow">
				<h1 class="page-title"><?php the_title(); ?></h1>
			</div>
		</header>
		<div class="container container-narrow section-tight">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="single-media"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="prose">
				<?php the_content(); ?>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
