<?php get_header(); ?>
<h1><?php echo is_tax() ? esc_html( single_term_title( '', false ) ) : '機器一覧'; ?></h1>
<ul class="cards">
<?php while ( have_posts() ) : the_post(); ?>
	<li><a href="<?php the_permalink(); ?>"><strong><?php the_title(); ?></strong><span><?php echo esc_html( get_post_meta( get_the_ID(), 'maker', true ) ); ?></span></a></li>
<?php endwhile; ?>
</ul>
<?php the_posts_pagination(); ?>
<?php get_footer(); ?>
