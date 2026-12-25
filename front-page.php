<?php get_header(); ?>

<?php
// Top Urgent / Public Notice alert bar (hidden automatically when none are active)
$urgent_notices = edonewmap_get_active_notices( 1, array( 'Urgent', 'Public Notice' ) );
foreach ( $urgent_notices as $urgent_notice ) :
?>
<div class="bg-danger text-white py-2 px-3 alert-dismissible fade show m-0 text-center position-relative" style="z-index: 1000;" role="alert">
    <div class="auto-container d-flex justify-content-between align-items-center">
        <span class="small font-weight-bold text-uppercase">
            <i class="fas fa-exclamation-triangle mr-2"></i> <strong>ANNOUNCEMENT:</strong> <?php echo esc_html( get_the_title( $urgent_notice->ID ) ); ?>
        </span>
        <a href="<?php echo esc_url( get_permalink( $urgent_notice->ID ) ); ?>" class="btn btn-sm btn-light text-danger font-weight-bold ml-3 py-0">View Notice</a>
    </div>
</div>
<?php endforeach; ?>
<!-- .banner-carousel .slide-item:before {
    
    background: none;} -->
<style>
    .banner-carousel .slide-item.governor-slide {
        height: 600px;
        padding: 0;
        display: flex;
        align-items: center;
        background: radial-gradient(circle at 75% 40%, #0d4b2f 0%, #072c1c 58%, #041d12 100%);
        overflow: hidden;
    }

    .banner-carousel .slide-item.governor-slide::before {
        background: linear-gradient(
            90deg,
            rgba(7, 44, 28, 0.96) 0%,
            rgba(7, 44, 28, 0.88) 40%,
            rgba(7, 44, 28, 0.28) 72%,
            rgba(7, 44, 28, 0.08) 100%
        );
        opacity: 1;
        z-index: 2;
    }

    .banner-carousel .slide-item.governor-slide .governor-image-layer {
        left: auto;
        right: 0;
        top: 0;
        width: 58%;
        max-width: 820px;
        height: 100%;
        background-position: center 12%;
        background-size: cover;
        transform-origin: center 18%;
        -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.7) 18%, #000 38%, #000 100%);
        mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.7) 18%, #000 38%, #000 100%);
    }

    .banner-carousel .active .slide-item.governor-slide .governor-image-layer {
        -webkit-transform: scale(1.06);
        -ms-transform: scale(1.06);
        transform: scale(1.06);
    }

    .banner-carousel .slide-item.governor-slide .auto-container {
        width: 100%;
    }

    .banner-carousel .slide-item.governor-slide .content-box {
        max-width: 660px;
    }

    .banner-carousel .slide-item.governor-slide .content-box h1.governor-name {
        font-size: 62px;
        line-height: 1.12;
        color: #ffffff;
        text-shadow: 0px 4px 12px rgba(0, 0, 0, 0.55);
        margin-bottom: 18px;
    }

    .banner-carousel .slide-item.governor-slide .content-box p.governor-title {
        font-size: 24px;
        line-height: 1.4;
        font-weight: 600;
        color: #ffd147;
        text-shadow: 0px 2px 8px rgba(0, 0, 0, 0.65);
        padding-left: 16px;
        border-left: 4px solid #309E5A;
        margin-bottom: 0;
    }

    .banner-carousel .slide-item.governor-slide.inspection-slide .governor-image-layer {
        background-position: center 22%;
    }

    .banner-carousel .slide-item.governor-slide.inspection-slide .content-box h1.governor-name {
        font-size: 50px;
        line-height: 1.15;
        margin-bottom: 14px;
    }

    .banner-carousel .slide-item.governor-slide.inspection-slide .content-box p.governor-title {
        font-size: 17px;
        line-height: 1.6;
        font-weight: 400;
        color: #eef7f2;
        max-width: 540px;
    }

    @media (max-width: 991px) {
        .banner-carousel .slide-item.governor-slide {
            align-items: flex-end;
            padding-bottom: 48px;
        }

        .banner-carousel .slide-item.governor-slide .governor-image-layer {
            width: 100%;
            max-width: none;
            background-position: center 15%;
            -webkit-mask-image: none;
            mask-image: none;
        }

        .banner-carousel .slide-item.governor-slide::before {
            background: linear-gradient(
                to top,
                rgba(7, 44, 28, 0.95) 0%,
                rgba(7, 44, 28, 0.72) 45%,
                rgba(7, 44, 28, 0.15) 100%
            );
        }
    }

    @media (max-width: 767px) {
        .banner-section.style-one {
            height: auto !important;
        }

        .banner-carousel .slide-item.governor-slide {
            height: 480px;
            padding-bottom: 36px;
        }

        .banner-carousel .slide-item.governor-slide .content-box h1.governor-name {
            font-size: 36px;
            line-height: 1.15;
            margin-bottom: 12px;
        }

        .banner-carousel .slide-item.governor-slide .content-box p.governor-title {
            font-size: 18px;
        }

        .banner-carousel .slide-item.governor-slide.inspection-slide .content-box h1.governor-name {
            font-size: 30px;
            line-height: 1.18;
            margin-bottom: 10px;
        }

        .banner-carousel .slide-item.governor-slide.inspection-slide .content-box p.governor-title {
            font-size: 14px;
            line-height: 1.5;
        }
    }
    .about-emblem-col {
        padding-top: 20px;
    }

    .about-emblem-img {
        width: 100%;
        max-width: 210px;
        height: auto;
        display: block;
        margin: 0 auto;
    }

    @media (max-width: 991px) {
        .about-emblem-col {
            padding-top: 28px;
        }

        .about-emblem-img {
            max-width: 180px;
        }
    }

    @media (max-width: 575px) {
        .about-emblem-img {
            max-width: 150px;
        }
    }

    .clients-section .partner-card {
        height: 112px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px 20px;
        border: 1px solid #e3ebe6;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .clients-section .partner-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(7, 106, 60, 0.1) !important;
    }

    .clients-section .partner-card img {
        max-height: 70px;
        max-width: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
    }

    .clients-section .partner-card img.partner-logo-seal {
        max-height: 78px;
    }

    @media (max-width: 575px) {
        .clients-section .partner-card {
            height: 96px;
            padding: 12px 14px;
        }

        .clients-section .partner-card img {
            max-height: 58px;
        }

        .clients-section .partner-card img.partner-logo-seal {
            max-height: 64px;
        }
    }
</style>
<!--background: #252638;-->
<title>EDO NEWMAP-EIB, Benin</title>
        <!-- banner-section -->
        <section class="banner-section style-one" style="height:600px">
            <div class="banner-carousel owl-theme owl-carousel owl-dots-none">
                <div class="slide-item">
                    <div class="image-layer" style="background-image:url(<?php echo get_template_directory_uri(); ?>/assets/images/banner/banner-5.jpg)"></div>
                    <div class="auto-container">
                        <div class="content-box">
                            <h6 class="text-white"><i class="flaticon-star text-white"></i>EDO NEWMAP-EIB</h6>
                            <p class="font-weight-bold" style="font-size:65px; line-height:1.2em; text-shadow: 0px 5px 5px rgba(26, 22, 22, 0.79); ">Enhancing Lives, Communities &amp;<br> the Environment.</p>
                            <!--<p>Righteous indignation and dislike men who are so beguiled & demoralized by the charms of pleasure of the moment.</p>-->
                            <!--<div class="btn-box">
                                <a href="index.html" class="theme-btn">Read More</a>
                            </div>-->
                        </div> 
                    </div>
                </div>
                <?php edonewmap_render_governor_hero_slide( 'governor-okpebholo-1.jpg' ); ?>
                <?php
                edonewmap_render_hero_split_slide(
                    array(
                        'image'       => 'inspection-field-1.jpg',
                        'aria_label'  => 'Governor Sen. Monday Okpebholo speaking with engineers and stakeholders during a flood and erosion site inspection in Edo State',
                        'eyebrow'     => 'ON-SITE FIELD INSPECTION',
                        'title'       => 'Flood & Erosion Site Assessment',
                        'description' => 'Governor Sen. Monday Okpebholo joins engineers, project officials, and stakeholders to assess flood-affected corridors and coordinate rapid drainage solutions.',
                        'slide_class' => 'inspection-slide',
                    )
                );
                ?>
                <div class="slide-item">
                    <div class="image-layer" style="background-image:url(<?php echo get_template_directory_uri(); ?>/assets/images/banner/banner-8.jpg)"></div>
                    <div class="auto-container">
                        <div class="content-box">
                            <h6 class="text-white"><i class="flaticon-star text-white"></i>Iguosa Village gully erosion</h6>
                            <h1 style=" text-shadow: 0px 5px 5px rgba(26, 22, 22, 0.79);">Amazing Transformations, <span class="text-warning">Before &amp; After...</span></h1>
                            <!--<p>Before &amp; After.</p>-->
                            <!--<div class="btn-box">
                                <a href="index.html" class="theme-btn">Read More</a>
                            </div>-->
                        </div> 
                    </div>
                </div>
                <?php
                edonewmap_render_hero_split_slide(
                    array(
                        'image'       => 'inspection-field-2.jpg',
                        'aria_label'  => 'Governor Sen. Monday Okpebholo and engineers inspecting active gully erosion and stormwater remediation works in Edo State',
                        'eyebrow'     => 'CLIMATE & WATERSHED ACTION',
                        'title'       => 'Monitoring Remediation Works',
                        'description' => 'On-the-ground supervision of active gully erosion control and stormwater containment works protecting lives, infrastructure, and local communities.',
                        'slide_class' => 'inspection-slide',
                    )
                );
                ?>
                <div class="slide-item">
                    <div class="image-layer" style="background-image:url(<?php echo get_template_directory_uri(); ?>/assets/images/banner/banner-7.jpg)"></div>
                    <div class="auto-container">
                        <div class="content-box">
                            <!--<h6 class="text-white"><i class="flaticon-star text-white"></i>Tourist Attractions</h6>-->
                            <h1 style="text-shadow: 0px 5px 5px rgba(26, 22, 22, 0.79);">Enhancing Landscapes...Restoring Livelihoods.</h1>
                            <!--<p>Undertakes laborious physical exercise, except to obtain some advantage from it? But who has any right to find fault with a man.</p>
                            <div class="btn-box">
                                <a href="index.html" class="theme-btn">Read More</a>
                            </div>-->
                        </div> 
                    </div>
                </div>
                <?php edonewmap_render_governor_hero_slide( 'governor-okpebholo-2.jpg' ); ?>
            </div>
        </section>
        <!-- banner-section end -->


        <!-- activities-section -->
       <!-- <section class="activities-section centred bg-color-1">
            <div class="auto-container">
                <div class="inner-container">
                    <div class="row clearfix">
                        <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                            <div class="single-item">
                                <div class="icon-box"><i class="flaticon-garbage-truck"></i></div>
                                <h6>Schedule</h6>
                                <h4>Garbage & Recycling</h4>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                            <div class="single-item">
                                <div class="icon-box"><i class="flaticon-parking"></i></div>
                                <h6>In Effect</h6>
                                <h4>Alternate Side Parking</h4>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                            <div class="single-item">
                                <div class="icon-box"><i class="flaticon-school"></i></div>
                                <h6>Schools</h6>
                                <h4>All Schools are Open</h4>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                            <div class="single-item">
                                <div class="icon-box"><i class="flaticon-taxes"></i></div>
                                <h6>Council Tax</h6>
                                <h4>Pay Your Council Tax</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>-->
        <!-- activities-section end -->


        <!-- about-section -->
        <section class="about-section sec-pad bg-color-1" style="background-color:#076a3c">
            <div class="auto-container">
                <div class="row clearfix align-items-center">
                    <div class="col-lg-9 col-md-12 col-sm-12 content-column">
                        <div class="content_block_1">
                            <div class="content-box">
                                <div class="sec-title">
                                    <h6><i class="flaticon-star text-success"></i><span class="text-success">Welcome to EDO NEWMAP-EIB</span></h6>
                                    <h2 class="text-white">Building an Integrated Flood and Erosion Management system. </h2>
                                    <div class="title-shape"></div>
                                </div>
                                <div class="text">
                                    
                                    <p class="text-white">Edo NEWMAP-EIB is on a mission to contribute to Edo State climate change adaptation, resilience and mitigation through watershed management approach for sustainable development in line with Governor's SHINE Agenda.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-sm-12 image-column about-emblem-col">
                        <div class="image_block_1">
                            <div class="image-box text-center">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-sidebar2.png" alt="EDO NEWMAP-EIB" class="about-emblem-img">
<!--                                <div class="text">
                                    <h4>“Residents Showed Commitment & Courage In this Crucial Situation.”</h4>
                                </div>
-->                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about-section end -->
<style>
 /*       .explore-block-one .inner-box .content-box .overlay-content{
	background: #309E5A;
}
    .explore-block-one .inner-box:before{
	border: 3px solid #309E5A;
}*/
    .explore-section {
    position: relative;
    overflow: hidden;
    padding: 90px 0px 80px 0px;
}
/* NEW: Fixed Height for 'Projects' Images */
.explore-block-one .image-box img {
    width: 100%;
    height: 260px;      /* Adjust height as needed */
    object-fit: cover;  /* Prevents squishing */
}

/* NEW: Fixed Height for 'News' Images */
.news-block-one .image-box figure.image img {
    width: 100%;
    height: 260px;      /* Adjust height as needed */
    object-fit: cover;  /* Prevents squishing */
}
</style>

        <!-- explore-section -->
        <section class="explore-section centred bg-color-2">
    <!-- <figure class="vector-image"><img src="<?php echo get_template_directory_uri(); ?> /assets/images/icons/vector-1.png" alt=""></figure>
    <div class="pattern-layer" style="background-image: url(<?php echo get_template_directory_uri(); ?> /assets/images/shape/shape-1.png);"></div> -->
    <div class="auto-container">
        <div class="sec-title centred light">
          <h2>Projects</h2>
           <h6 class="text-white"><i class="flaticon-star"></i><span>We are proud of our legacy, having helped communities solve complex flood, erosion, and environmental challenges.</span><i class="flaticon-star"></i></h6>
            <div class="title-shape"></div>
        </div>
        <div class="row clearfix">
            
            <?php
            // 1. QUERY THE 4 LATEST PROJECTS for the Homepage (CPT 'project')
            $project_args = array(
                'post_type'      => 'project',
                'posts_per_page' => 4,             
                'orderby'        => 'date',
                'order'          => 'DESC'
            );

            $recent_projects = new WP_Query($project_args);

            if ($recent_projects->have_posts()) :
                while ($recent_projects->have_posts()) : $recent_projects->the_post();
            ?>

            <div class="col-lg-3 col-md-6 col-sm-12 explore-block">
                <div class="explore-block-one wow fadeInUp" data-wow-duration="1500ms">
                    <div class="inner-box">
                        <figure class="image-box">
                            <?php 
                            if (has_post_thumbnail()) {
                                echo '<a href="' . get_permalink() . '">';
                                the_post_thumbnail('medium_large'); 
                                echo '</a>';
                            } else {
                                echo '<img src="' . get_template_directory_uri() . '/assets/images/resource/explor-1.jpg" alt="">';
                            }
                            ?>
                        </figure>
                        <div class="content-box">
                            <div class="text">
                                <div class="icon-box"><i class="flaticon-scroll"></i></div>
                                <h4><?php the_title(); ?></h4>
                            </div>
                            <div class="overlay-content">
                                <h4><?php the_title(); ?></h4>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>
                                <ul class="link-box clearfix">
                                    <li>
                                        <a href="<?php the_permalink(); ?>">
                                            <i class="flaticon-dog"></i>
                                            <span>View Project</span>
                                        </a>
                                    </li>
                                </ul>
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
                <p class="text-white text-center w-100">No projects found.</p>
            <?php endif; ?>
            
            <div class="col-lg-12 col-md-6 col-sm-12 mt-4">
                <div class="btn-box"  style="margin-top:70px">
                    <a href="<?php echo site_url('/projects'); ?>" class="btn btn-success btn-lg py-3 pl-3 pr-3">Load More Projects</a>
                </div>
            </div>
            
        </div>
    </div>
</section>
        <!-- explore-section end -->


        <!-- explore-banner -->
<!--        <div class="explore-banner bg-color-1">
            <div class="auto-container">
                <div class="inner-container clearfix">
                    <div class="single-item">
                        <div class="title-box">
                            <h3>Recent Documents</h3>
                            <p>Enjoy a pleasure that annoying consequences.</p>
                        </div>
                    </div>
                    <div class="single-item">
                        <div class="inner-box">
                            <figure class="icon-box"><img src="assets/images/icons/icon-1.png" alt=""></figure>
                            <h4>Tax_Paid_Challan</h4>
                            <p><a href="index.html">Download the Challan Details file</a></p>
                        </div>
                    </div>
                    <div class="single-item">
                        <div class="inner-box">
                            <figure class="icon-box"><img src="assets/images/icons/icon-1.png" alt=""></figure>
                            <h4>Tender_Schedules</h4>
                            <p><a href="index.html">Download Your List at Free of Cost</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->
        <!-- explore-banner end -->


        <!-- service-section -->
        <section class="service-section" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/background/service-bg-1.jpg);">
            <div class="auto-container">
                <div class="row clearfix">
                    <!--<div class="col-lg-3 col-md-6 col-sm-12 service-block">
                        <div class="service-block-one wow fadeInLeft animated animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <h4><a href="police-crime.html">Policing & Crime Department</a></h4>
                                <div class="btn-box"><a href="police-crime.html">More</a></div>
                                <div class="icon-box"><i class="flaticon-police"></i></div>
                            </div>
                        </div>
                    </div>-->
                    <div class="col-lg-12 col-md-12 col-sm-12 title-column">
                        <div class="sec-title centred">
                            <div class="sec-title centred">
                                <!--<h6><i class="flaticon-star"></i><span>Departments</span><i class="flaticon-star"></i></h6>-->
                                <h2>Departments and Functions</h2>
                                <div class="title-shape"></div>
                                <!--<a href="departments.html" class="links">All Departments<i class="flaticon-right-arrow"></i></a>-->
                            </div>
                        </div>
                    </div>
                    <!--<div class="col-lg-3 col-md-6 col-sm-12 service-block">
                        <div class="service-block-one wow fadeInRight animated animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <h4><a href="tourism-travel.html">Finance & Legal Department</a></h4>
                                <div class="btn-box"><a href="tourism-travel.html">More</a></div>
                                <div class="icon-box"><i class="flaticon-justice"></i></div>
                            </div>
                        </div>
                    </div>-->
                    <div class="col-lg-3 col-md-3 col-sm-12 service-block">
                        <div class="service-block-one wow fadeInUp animated animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <h4><a href="<?php echo site_url('/safeguards')?>">Safeguards</a></h4>
                                <div class="btn-box"><a href="<?php echo site_url('/safeguards')?>">More</a></div>
                                <div class="icon-box"><i class="flaticon-traffic-sign"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-12 service-block">
                        <div class="service-block-one wow fadeInUp animated animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <h4 class="mb-4 pb-3"><a href="<?php echo site_url('/fiduciary')?>">Fiduciary Directorate</a></h4>
                                <div class="btn-box"><a href="<?php echo site_url('/fiduciary')?>">More</a></div>
                                <div class="icon-box"><i class="flaticon-statue"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-12 service-block">
                        <div class="service-block-one wow fadeInUp animated animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <h4><a href="<?php echo site_url('/remediation')?>">Remediation...</a></h4>
                                <div class="btn-box"><a href="<?php echo site_url('/remediation')?>">More</a></div>
                                <div class="icon-box"><i class="flaticon-chinese-house"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-12 service-block">
                        <div class="service-block-one wow fadeInUp animated animated" data-wow-delay="600ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <h4><a href="<?php echo site_url('/monitoring')?>">Monitoring...</a></h4>
                                <div class="btn-box"><a href="<?php echo site_url('/monitoring')?>">More</a></div>
                                <div class="icon-box"><i class="flaticon-hospital"></i></div>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-12 col-md-6 col-sm-12 text-center">
                    
                    <div class="btn-box"  style="margin-top:10px">
                                <a href="#" class="btn btn-success btn-lg py-3 pl-3 pr-3">Explore all Departments</a>
                            </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- service-section end -->


        <!-- schedules-section -->
      
        <!-- schedules-section end -->


        <!-- solutions-section -->
        <!-- solutions-section end -->


        <!-- testimonial-section -->
        <!-- testimonial-section end -->


        


        <!-- news-section -->
        <section class="news-section bg-color-1">
    <div class="auto-container">
        <div class="sec-title centred">
            <h6 class="mt-4"><i class="flaticon-star"></i><span>News</span><i class="flaticon-star"></i></h6>
            <h2>Latest From Our Newsroom</h2>
            <div class="title-shape"></div>
        </div>
        <div class="row clearfix">
            
            <?php
            // --- NEWS QUERY START ---
            // Get the 3 latest posts from the 'news' category
            $news_args = array(
                'post_type'      => 'post',
                'posts_per_page' => 3,
                'category_name'  => 'news', // Ensure your category slug is 'news'
                'orderby'        => 'date',
                'order'          => 'DESC'
            );

            $news_query = new WP_Query($news_args);

            if ($news_query->have_posts()) :
                while ($news_query->have_posts()) : $news_query->the_post();
            ?>

            <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                <div class="news-block-one wow fadeInUp" data-wow-duration="1500ms">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image">
                                <a href="<?php the_permalink(); ?>"><i class="fas fa-link"></i></a>
                                <?php 
                                if (has_post_thumbnail()) {
                                    // Shows the featured image
                                    the_post_thumbnail('medium_large'); 
                                } else {
                                    // Fallback if no image
                                    echo '<img src="' . get_template_directory_uri() . '/assets/images/news/n-1.jpg" alt="">';
                                }
                                ?>
                            </figure>
                            <div class="post-date">
                                <h3><?php echo get_the_date('d'); ?><span><?php echo get_the_date('M\'y'); ?></span></h3>
                            </div>
                        </div>
                        <div class="lower-content">
                            <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                            
                            <div class="">
                                <a href="<?php the_permalink(); ?>" class="btn btn-success">Read More<i class="flaticon-right-arrow"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php 
                endwhile; 
                wp_reset_postdata(); // Important to reset data after custom loops
            else : 
            ?>
                <div class="col-12 text-center">
                    <p>No recent news found.</p>
                </div>
            <?php endif; ?>
            <!-- NEWS QUERY END  -->

        </div>
    </div>
</section>

<?php
$home_notices = edonewmap_get_active_notices( 4 );
if ( ! empty( $home_notices ) ) :
    $notices_archive_url = get_post_type_archive_link( 'notice' );
    if ( empty( $notices_archive_url ) ) {
        $notices_archive_url = site_url( '/notices' );
    }
    $home_stack_class = ( 1 === count( $home_notices ) ) ? 'nm-notices-stack nm-notices-stack--single' : 'nm-notices-stack';
?>
<!-- Notices & Announcements Section (rendered only when active notices exist) -->
<section class="notices-section nm-notices-section sec-pad">
    <div class="auto-container">
        <div class="sec-title centred">
            <h6><i class="flaticon-star text-success"></i><span>Public Information</span><i class="flaticon-star text-success"></i></h6>
            <h2>Notices &amp; Official Announcements</h2>
            <div class="title-shape"></div>
        </div>
        <div class="<?php echo esc_attr( $home_stack_class ); ?> mt-5">
            <?php
            foreach ( $home_notices as $home_notice ) {
                edonewmap_render_notice_card( $home_notice );
            }
            ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?php echo esc_url( $notices_archive_url ); ?>" class="btn btn-success btn-lg px-4 py-2">View All Notices</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Partners & Stakeholders Section (TOR §4B) -->
<section class="clients-section bg-light py-5 border-top">
    <div class="auto-container">
        <div class="sec-title centred mb-4">
            <h6><i class="flaticon-star text-success"></i><span>Institutional Support</span><i class="flaticon-star text-success"></i></h6>
            <h3 class="font-weight-bold text-dark">Our Key Development Partners & Stakeholders</h3>
            <div class="title-shape"></div>
        </div>
        <div class="row align-items-center justify-content-center text-center">
            <?php
            $partners = array(
                array(
                    'file'  => 'eib-logo.svg',
                    'name'  => 'European Investment Bank (EIB)',
                    'class' => '',
                ),
                array(
                    'file'  => 'world-bank-group-logo.svg',
                    'name'  => 'World Bank Group',
                    'class' => '',
                ),
                array(
                    'file'  => 'federal-ministry-of-environment-logo.png',
                    'name'  => 'Federal Ministry of Environment',
                    'class' => '',
                ),
                array(
                    'file'  => 'edo-state-government-seal.png',
                    'name'  => 'Edo State Government',
                    'class' => 'partner-logo-seal',
                ),
            );
            foreach ( $partners as $partner ) :
                $partner_logo_url = get_template_directory_uri() . '/assets/images/partners/' . $partner['file'];
            ?>
            <div class="col-lg-3 col-md-6 col-6 mb-4">
                <div class="partner-card bg-white rounded shadow-sm" title="<?php echo esc_attr( $partner['name'] ); ?>">
                    <img src="<?php echo esc_url( $partner_logo_url ); ?>" alt="<?php echo esc_attr( $partner['name'] ); ?>"<?php echo ! empty( $partner['class'] ) ? ' class="' . esc_attr( $partner['class'] ) . '"' : ''; ?> loading="lazy">
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
        
<?php get_footer(); ?>