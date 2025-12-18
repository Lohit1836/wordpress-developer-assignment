<?php
/**
 * The main template file for the front page
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php
    // Announcement Bar
    $announcement_text = get_field('announcement_text', 'option');
    if ($announcement_text) :
    ?>
    <div class="announcement-bar">
        <div class="announcement-content">
            <?php echo esc_html($announcement_text); ?>
        </div>
    </div>
    <?php endif; ?>

    <header class="site-header">
        <div class="header-container">
            <?php
            // Logo
            if (has_custom_logo()) :
                the_custom_logo();
            else :
                echo '<a href="' . esc_url(home_url('/')) . '" class="site-logo">' . get_bloginfo('name') . '</a>';
            endif;
            ?>
            <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                <span class="menu-icon">☰</span>
                <span class="screen-reader-text"><?php esc_html_e('Menu', 'mobile-first-ecommerce'); ?></span>
            </button>
        </div>
    </header>

    <?php
    // Hero Section
    $hero_heading = get_field('hero_heading', 'option');
    $hero_subheading = get_field('hero_subheading', 'option');
    $hero_button_text = get_field('hero_button_text', 'option');
    $hero_button_link = get_field('hero_button_link', 'option');
    $hero_image = get_field('hero_image', 'option');
    ?>
    <section class="hero">
        <div class="hero-content">
            <?php if ($hero_heading) : ?>
                <h1><?php echo esc_html($hero_heading); ?></h1>
            <?php endif; ?>
            
            <?php if ($hero_subheading) : ?>
                <p><?php echo esc_html($hero_subheading); ?></p>
            <?php endif; ?>
            
            <?php if ($hero_button_text && $hero_button_link) : ?>
                <a href="<?php echo esc_url($hero_button_link); ?>" class="btn">
                    <?php echo esc_html($hero_button_text); ?>
                </a>
            <?php endif; ?>
        </div>
        
        <?php if ($hero_image) : ?>
            <div class="hero-image">
                <?php echo wp_get_attachment_image($hero_image, 'large'); ?>
            </div>
        <?php endif; ?>
    </section>

    <?php
    // Brands Section
    $brands_heading = get_field('brands_heading', 'option');
    $brand_logos = get_field('brand_logos', 'option');
    
    if ($brand_logos) :
    ?>
    <section class="brands">
        <?php if ($brands_heading) : ?>
            <h2><?php echo esc_html($brands_heading); ?></h2>
        <?php endif; ?>
        
        <div class="brands-grid">
            <?php foreach ($brand_logos as $logo) : ?>
                <?php if ($logo['logo']) : ?>
                    <div class="brand-logo">
                        <?php echo wp_get_attachment_image($logo['logo'], 'medium'); ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php
    // New Arrivals Section
    $new_arrivals_heading = get_field('new_arrivals_heading', 'option');
    $products_category = get_field('products_category', 'option');
    
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => 2,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );
    
    if ($products_category) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $products_category,
            ),
        );
    }
    
    $products_query = new WP_Query($args);
    
    if ($products_query->have_posts()) :
    ?>
    <section class="products">
        <?php if ($new_arrivals_heading) : ?>
            <h2 class="section-title"><?php echo esc_html($new_arrivals_heading); ?></h2>
        <?php endif; ?>
        
        <div class="products-grid">
            <?php while ($products_query->have_posts()) : $products_query->the_post();
                global $product;
                $product_image = get_the_post_thumbnail_url(get_the_ID(), 'woocommerce_thumbnail');
            ?>
                <article class="product-card">
                    <a href="<?php the_permalink(); ?>" class="product-link">
                        <div class="product-image">
                            <?php if ($product_image) : ?>
                                <img src="<?php echo esc_url($product_image); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php else : ?>
                                <img src="<?php echo wc_placeholder_img_src(); ?>" alt="<?php esc_attr_e('Placeholder', 'mobile-first-ecommerce'); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title"><?php the_title(); ?></h3>
                            <div class="product-price">
                                <?php echo $product->get_price_html(); ?>
                            </div>
                        </div>
                    </a>
                </article>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php
get_footer();
