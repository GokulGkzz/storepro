<?php if (have_rows('categories_list')): ?>
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Categories</h2>
        <div class="divider"></div>

        <?php while (have_rows('categories_list')): the_row(); 
            $title       = get_sub_field('category_title');
            $description = get_sub_field('category_description');
            $image       = get_sub_field('category_image');
            $button_link = get_sub_field('category_button_link');
            $hover_color = get_sub_field('hover_color'); // optional ACF color
            $accent = $hover_color ? $hover_color : '#b07b57';

            if (is_array($button_link)) {
                $btn_url = $button_link['url'] ?? '#';
                $btn_title = $button_link['title'] ?? 'Explore';
                $btn_target = $button_link['target'] ?? '_self';
            } else {
                $btn_url = $button_link ?: '#';
                $btn_title = 'Explore';
                $btn_target = '_self';
            }
        ?>
        <div class="category-block" style="--accent: <?php echo esc_attr($accent); ?>;">
            <div class="category-content">
                <?php if ($title): ?>
                    <h3 class="category-title"><?php echo esc_html($title); ?></h3>
                <?php endif; ?>

                <?php if ($description): ?>
                    <p class="category-desc"><?php echo esc_html($description); ?></p>
                <?php endif; ?>

                <a href="<?php echo esc_url($btn_url); ?>" target="<?php echo esc_attr($btn_target); ?>" class="category-btn"><?php echo esc_html($btn_title); ?>Shop Now</a>
            </div>

            <div class="category-image">
                <?php if (!empty($image['url'])): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                <?php endif; ?>
            </div>
        </div>
		 <div class="divider"></div>
        <?php endwhile; ?>
    </div>
</section>
<?php endif; ?>