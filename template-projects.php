<?php
/*
Template Name: Projects Portfolio
*/

get_header(); ?>

<section class="page-title" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/background/bgnd-1.jpg);">
    <div class="auto-container">
        <div class="content-box">
            <div class="title centred">
                <h1 class="text-white"><?php the_title(); ?></h1>
            </div>
        </div>
    </div>
</section>

<style>
    /* Override Theme SCSS Absolute Positioning Bug on Project Cards */
    .portfolio-section .portfolio-block-one .inner-box {
        position: relative !important;
        display: flex !important;
        flex-direction: column !important;
        overflow: hidden !important;
        background: #ffffff !important;
        border-radius: 10px !important;
        border: 1px solid rgba(0, 0, 0, 0.08) !important;
        transition: transform 0.3s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.3s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
    }
    
    .portfolio-section .portfolio-block-one .inner-box:hover {
        transform: translateY(-6px) !important;
        box-shadow: 0 14px 28px rgba(7, 106, 60, 0.15), 0 10px 10px rgba(0, 0, 0, 0.04) !important;
    }

    .portfolio-section .portfolio-block-one .inner-box .image-box {
        position: relative !important;
        display: block !important;
        width: 100% !important;
        height: 220px !important;
        margin: 0 !important;
        overflow: hidden !important;
        background: #f4f6f8 !important;
        border-radius: 10px 10px 0 0 !important;
    }

    .portfolio-section .portfolio-block-one .inner-box .image-box img {
        width: 100% !important;
        height: 220px !important;
        object-fit: cover !important;
        object-position: center !important;
        opacity: 1 !important;
        transition: transform 0.5s ease !important;
    }

    .portfolio-section .portfolio-block-one .inner-box:hover .image-box img {
        opacity: 1 !important;
        transform: scale(1.05) !important;
    }

    /* Reset Theme's Forced Absolute Positioning on Content Box */
    .portfolio-section .portfolio-block-one .inner-box .content-box {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        right: auto !important;
        bottom: auto !important;
        width: 100% !important;
        height: auto !important;
        flex-grow: 1 !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        padding: 1.25rem !important;
        background: #ffffff !important;
        z-index: 2 !important;
        text-align: left !important;
    }

    .portfolio-section .portfolio-block-one .inner-box .content-box h4 {
        font-size: 1.15rem !important;
        line-height: 1.4 !important;
        margin-bottom: 0.5rem !important;
    }

    .portfolio-section .portfolio-block-one .inner-box .content-box h4 a {
        color: #1a202c !important;
        transition: color 0.2s ease !important;
    }

    .portfolio-section .portfolio-block-one .inner-box .content-box h4 a:hover {
        color: #076a3c !important;
    }

    /* Reset Theme's Absolute Translate Link */
    .portfolio-section .portfolio-block-one .inner-box .content-box .link {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        transform: none !important;
        width: 100% !important;
        margin-top: 1rem !important;
        padding-top: 0.75rem !important;
        border-top: 1px solid #edf2f7 !important;
    }

    .portfolio-section .portfolio-block-one .inner-box .content-box .link a.btn {
        width: 100% !important;
        height: auto !important;
        line-height: 1.5 !important;
        border-radius: 6px !important;
        transform: none !important;
        box-shadow: none !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
    }

    .portfolio-section .portfolio-block-one .inner-box .content-box .link a.btn:hover {
        background-color: #076a3c !important;
        border-color: #076a3c !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(7, 106, 60, 0.3) !important;
    }

    .portfolio-section .portfolio-block-one .inner-box .content-box .link a.btn i {
        transition: transform 0.3s ease !important;
        display: inline-block !important;
    }

    .portfolio-section .portfolio-block-one .inner-box .content-box .link a.btn:hover i {
        transform: translateX(4px) !important;
    }
</style>

<section class="portfolio-section sec-pad bg-color-1">
    <div class="auto-container">
        <div class="sec-title centred">
            <h6><i class="flaticon-star text-success"></i><span>Edo Interventions</span><i class="flaticon-star text-success"></i></h6>
            <h2>Projects Portfolio</h2>
            <div class="title-shape"></div>
        </div>

        <div class="sortable-masonry mt-4">
            <div class="items-container row clearfix">
                <?php
                // Query strictly Custom Post Type 'project'
                $projects = new WP_Query(array(
                    'post_type'      => 'project',
                    'posts_per_page' => -1,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ));

                if ($projects->have_posts()) : 
                    while ($projects->have_posts()) : $projects->the_post(); 
                        $status   = get_post_meta(get_the_ID(), '_project_status', true);
                        $location = get_post_meta(get_the_ID(), '_project_location', true);
                ?>

                <div class="col-lg-3 col-md-6 col-sm-12 masonry-item small-column mb-4">
                    <div class="portfolio-block-one h-100">
                        <div class="inner-box shadow-sm rounded overflow-hidden h-100 bg-white d-flex flex-column">
                            <figure class="image-box m-0 position-relative">
                                <?php 
                                if (has_post_thumbnail()) {
                                    echo '<a href="' . get_permalink() . '">';
                                    the_post_thumbnail('medium_large', array('class' => 'w-100', 'style' => 'height: 220px; object-fit: cover;')); 
                                    echo '</a>';
                                } else {
                                    echo '<a href="' . get_permalink() . '"><img src="' . get_template_directory_uri() . '/assets/images/resource/explor-1.jpg" alt="" style="height: 220px; width: 100%; object-fit: cover;"></a>';
                                }
                                ?>
                                <?php if ($status) : ?>
                                    <span class="position-absolute badge badge-success p-2" style="top: 10px; right: 10px; z-index: 2;"><?php echo esc_html($status); ?></span>
                                <?php endif; ?>
                            </figure>
                            <div class="content-box p-3 flex-grow-1 d-flex flex-column justify-content-between">
                                <div>
                                    <?php if ($location) : ?>
                                        <small class="text-success font-weight-bold d-block mb-1"><i class="fas fa-map-marker-alt mr-1"></i> <?php echo esc_html($location); ?></small>
                                    <?php endif; ?>
                                    <h4 class="mb-2"><a href="<?php the_permalink(); ?>" class="text-dark font-weight-bold"><?php the_title(); ?></a></h4>
                                </div>
                                <div class="link mt-3 pt-2 border-top">
                                    <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-outline-success w-100">
                                        View Details <i class="flaticon-right-arrow ml-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php 
                    endwhile; 
                    wp_reset_postdata(); 
                else : 
                ?>
                    <p class="text-center w-100 py-5 text-muted">No projects found. Please add entries in WP Admin -> Projects.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>