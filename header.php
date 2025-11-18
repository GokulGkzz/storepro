<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package e2m
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'e2m' ); ?></a>

	<header id="masthead" class="site-header">
		
		<div class ="header-inner">
			<nav class="menu-left">
				<?php if(have_rows('left_menu', 'option')): ?>
				<ul>
					<?php while( have_rows('left_menu', 'option') ): the_row();
					$text = get_sub_field('menu_text');
					$link = get_sub_field('menu_link');
					?>
					<li> <a href="<?php echo esc_url($link['url']); ?>"><?php echo esc_html($text); ?></a> 						</li>
					<?php endwhile; ?>
				</ul>
						<?php endif; ?>
			</nav>
				<div class="logo">
					<?php $logo = get_field('logo', 'option'); ?>
					<?php if($logo): ?>
					<a href="<?php echo home_url(); ?>">
						<img src="<?php echo esc_url($logo['url']);?>">
					</a>
					<?php else: ?>
					<a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a> 
					<?php endif; ?>
				</div>
			
			<nav class="menu-right">
				<?php if(have_rows('right_menu', 'option')): ?>
				<ul>
					<?php while( have_rows('right_menu', 'option') ): the_row();
					$text = get_sub_field('menu_text');
					$link = get_sub_field('menu_link');
					?>
					<li> <a href="<?php echo esc_url($link['url']); ?>"><?php echo esc_html($text); ?></a> 						</li>
					<?php endwhile; ?>
				</ul>
						<?php endif; ?>
			</nav>
		</div>
	<!-- #site-navigation -->
	</header><!-- #masthead -->
