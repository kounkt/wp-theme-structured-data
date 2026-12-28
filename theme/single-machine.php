<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<article>
	<h1><?php the_title(); ?></h1>
	<?php the_content(); ?>
	<table class="spec">
		<tr><th scope="row">メーカー</th><td><?php echo esc_html( get_post_meta( get_the_ID(), 'maker', true ) ); ?></td></tr>
		<tr><th scope="row">型番</th><td><?php echo esc_html( get_post_meta( get_the_ID(), 'model', true ) ); ?></td></tr>
	</table>
	<a class="cta" id="gtm-cta-machine" data-gtm="cta-machine" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">この機器について相談する</a>
</article>
<?php endwhile; ?>
<?php get_footer(); ?>
