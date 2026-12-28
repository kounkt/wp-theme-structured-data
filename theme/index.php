<?php get_header(); ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article>
	<h1><?php the_title(); ?></h1>
	<?php the_content(); ?>
</article>
<?php endwhile; else : ?>
<h1>ページが見つかりません</h1>
<p>お探しのページは、移動したか削除された可能性があります。</p>
<?php endif; ?>
<?php get_footer(); ?>
