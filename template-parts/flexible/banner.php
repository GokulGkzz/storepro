<?php
$scrolling_text = get_sub_field('scrolling_text');
$background_color = get_sub_field('background_color');
$front_image = get_sub_field('front_image');
$description = get_sub_field('description');
$button_text = get_sub_field('button_text');

$default_gradient = 'linear-gradient(120deg, #9c6b4e 0%, #e2c2a8 100%)';

$banner_bg = get_field('banner_background_color');
if(is_array($banner_bg)) {
	$banner_bg = isset($banner_bg['color']) ? $banner_bg['color'] : '';
}
if(empty($banner_bg)) {
	$banner_bg = "linear-gradient(120deg, #9c6b4e 0%, #e2c2a8 100%)";
}else {
	$banner_bg = $banner_bg;
}
?>

<section class="banner-section" style="background:<?php echo esc_attr($banner_bg); ?>;">
	<div class="banner-content">
		<?php if ($scrolling_text): ?>
		<div class="scrolling-text-wrapper">
			<div class="scrolling-text">
		
			<span><?php echo esc_html($scrolling_text); ?></span>
			<span><?php echo esc_html($scrolling_text); ?></span>
			<span><?php echo esc_html($scrolling_text); ?></span>
			</div>		
		</div>
		<?php endif; ?>
		
		
		
		<?php if(!empty($front_image) && is_array($front_image)): ?>
		<?php
			$image_url = isset($front_image['url']) ? $front_image['url'] : '';
			$image_alt = isset($front_image['alt']) ? $front_image['alt'] : '';
		?>
		<?php if($image_url): ?>
		<div class="banner-image">
			<img src="<?php echo esc_url($image_url) ?>" alt="<?php echo esc_url($image_alt) ?>">
		</div>
		<?php endif; ?>
		<?php endif; ?>
		
		<div class="banner-bottom-left">
		<?php if ($description): ?>
		<p class="banner-description"> <?php echo esc_html($description); ?> </p>
		<?php endif; ?>	
		
		<?php if ($button_text): ?>
		<a href="#" class="banner-description"> <?php echo esc_html($button_text); ?> </a>
		<?php endif; ?>
		</div>
		
	</div>
	


</section>