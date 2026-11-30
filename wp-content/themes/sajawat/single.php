<?php get_header(); ?>

<!-- Header Start -->
<div class="container-fluid bg-primary py-5 mb-5 page-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h1 class="display-3 text-white animated slideInDown">
                    <?php the_title(); ?>
                </h1>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item">
                            <a class="text-white" href="<?php echo home_url(); ?>">Home</a>
                        </li>
                        <li class="breadcrumb-item text-white active" aria-current="page">
                            <?php the_title(); ?>
                        </li>
                    </ol>
                </nav>

            </div>
        </div>
    </div>
</div>
<!-- Header End -->

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

<!-- Page Content Start -->
<div class="container-xxl py-5">
    <div class="container">

        <div class="row g-5">

            <!-- Page Content -->
            <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s">
                <?php the_content(); ?>
            </div>

        </div>

    </div>
</div>
<!-- Page Content End -->

<?php endwhile; endif; ?>

<?php get_footer(); ?>
