<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<!-- Google Tag Manager（見本のため、IDは仮の物） -->
<script>window.dataLayer=window.dataLayer||[];window.dataLayer.push({'pageType':'<?php echo esc_js( is_singular( 'machine' ) ? 'machine' : 'other' ); ?>'});</script>
<!-- /Google Tag Manager -->
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<div class="wrap">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
		<nav class="site-nav" aria-label="メインメニュー">
			<ul>
				<li><a href="<?php echo esc_url( get_post_type_archive_link( 'machine' ) ); ?>">機器一覧</a></li>
				<li><a href="<?php echo esc_url( home_url( '/service/' ) ); ?>">販売・買取・レンタル</a></li>
				<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせ</a></li>
			</ul>
		</nav>
		<a class="tel js-tel-track" href="tel:0000000000" data-tel-place="header">000-000-0000</a>
	</div>
</header>
<main>
	<div class="wrap">
<?php sample_kiko_breadcrumb(); ?>
