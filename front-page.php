<?php 
get_header(); ?>

<main class="homeage-sections">
	<?php
	if (have_rows('homepage_sections')) :
		while(have_rows('homepage_sections')) : the_row();
	
	if(get_row_layout() === 'banner_section') :
	get_template_part('template-parts/flexible/banner');
	
	elseif (get_row_layout() === 'category_section') :
	get_template_part('template-parts/flexible/category');
	
	endif;
	endwhile;
	else :
	echo '<p> No section found</p>';
	endif;
	?>
	
	
	
	
</main>

<?php get_footer(); ?>