<?php get_header(); ?>

<?php
$current_cat    = get_queried_object();
$current_cat_id = $current_cat->term_id;

// Get child categories
$child_categories = get_categories([
    'taxonomy'   => 'category',
    'parent'     => $current_cat_id,
    'hide_empty' => true,
]);
?>

<!-- Header -->
<div class="container-fluid bg-primary py-5 mb-5 page-header">
    <div class="container py-5 text-center">
        <h1 class="display-4 text-white">
            <?php single_cat_title(); ?>
        </h1>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">

        <!-- =========================
             CASE 1: HAS CHILD CATEGORIES
        ========================== -->
        <?php if ( ! empty($child_categories) ) : ?>

            <div class="text-center mb-5">
                <h6 class="section-title bg-white text-primary px-3">Category</h6>
                <h1><?php single_cat_title(); ?></h1>
            </div>

            <div class="row g-4">
                <?php foreach ($child_categories as $child_cat) : ?>

                    <?php
                    // Default image
                    $img = get_template_directory_uri() . '/assets/img/default-800.jpg';

                    // Get ONE post from child category
                    $q = new WP_Query([
                        'cat'            => $child_cat->term_id,
                        'posts_per_page' => 1,
                    ]);

                    if ($q->have_posts()) {
                        $q->the_post();

                        if (has_post_thumbnail()) {
                            // ✅ USE LARGE (NOT CROPPED)
                            $img = get_the_post_thumbnail_url(get_the_ID(), 'large');
                        }

                        wp_reset_postdata();
                    }
                    ?>

                    <div class="col-lg-3 col-md-6">
                        <div class="team-item bg-light h-100">

                            <a href="<?php echo esc_url(get_category_link($child_cat->term_id)); ?>">
                                <img class="img-fluid w-100"
                                     src="<?php echo esc_url($img); ?>"
                                     alt="<?php echo esc_attr($child_cat->name); ?>">
                            </a>

                            <div class="text-center p-3">
                                <h5 class="mb-0">
                                    <?php echo esc_html($child_cat->name); ?>
                                </h5>
                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>
            </div>

        <!-- =========================
             CASE 2: NO CHILD CATEGORIES
             (LAST LEVEL → SHOW POSTS)
        ========================== -->
        <?php else : ?>

            <div class="row g-4">

                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

                    <?php
                        // Large image for popup
                        $large_img = has_post_thumbnail()
                            ? get_the_post_thumbnail_url(get_the_ID(), 'large')
                            : get_template_directory_uri() . '/assets/img/default-800.jpg';
                    ?>

                    <div class="col-lg-3 col-md-6">
                        <div class="team-item bg-light h-100">

                            <!-- POPUP IMAGE -->
                            <a href="<?php echo esc_url($large_img); ?>"
                               class="post-gallery"
                               data-gallery="subcategory-gallery"
                               data-title="<?php the_title(); ?>">

                                <?php if ( has_post_thumbnail() ) : ?>
                                    
                                    <!-- ✅ USE LARGE (FULL IMAGE, NO CROP) -->
                                    <?php the_post_thumbnail(
                                        'large',
                                        ['class' => 'img-fluid w-100']
                                    ); ?>

                                <?php else : ?>

                                    <img class="img-fluid w-100"
                                         src="<?php echo get_template_directory_uri(); ?>/assets/img/default-800.jpg"
                                         alt="">

                                <?php endif; ?>

                            </a>

                        </div>
                    </div>

                <?php endwhile; endif; ?>

            </div>

        <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>