<?php
/*
Template Name: Sitemap
*/

get_header(); ?>

<section class="page-title" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/background/bgnd-1.jpg);">
    <div class="auto-container">
        <div class="content-box">
            <div class="title centred">
                <h1 class="text-white">Site Map</h1>
            </div>
        </div>
    </div>
</section>

<section class="sitemap-section sec-pad bg-color-1">
    <div class="auto-container">
        <div class="sec-title centred mb-5">
            <h6><i class="flaticon-star text-success"></i><span>Website Navigation</span><i class="flaticon-star text-success"></i></h6>
            <h2>HTML Sitemap</h2>
            <div class="title-shape"></div>
            <p class="text-muted mt-3 mb-0 small">Search engine feed: <a href="<?php echo esc_url( home_url( '/wp-sitemap.xml' ) ); ?>" class="text-success font-weight-bold">XML Sitemap (wp-sitemap.xml)</a></p>
        </div>

        <div class="row clearfix">
            <!-- Main Pages Column -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                <div class="card border-0 shadow-sm rounded-lg h-100 p-4 bg-white">
                    <h4 class="text-success font-weight-bold mb-3 border-bottom pb-2"><i class="fas fa-file-alt mr-2"></i> Main Pages</h4>
                    <ul class="list-unstyled leading-loose text-secondary">
                        <li><a href="<?php echo home_url('/'); ?>" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> Home</a></li>
                        <li><a href="<?php echo site_url('/overview'); ?>" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> About Us</a></li>
                        <li><a href="<?php echo site_url('/projects'); ?>" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> Projects Portfolio</a></li>
                        <li><a href="<?php echo site_url('/news'); ?>" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> Newsroom & Events</a></li>
                        <li><a href="<?php echo site_url('/notices'); ?>" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> Notices & Announcements</a></li>
                        <li><a href="<?php echo site_url('/gallery'); ?>" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> Media Gallery</a></li>
                        <li><a href="<?php echo site_url('/downloads'); ?>" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> Publications & Downloads</a></li>
                        <li><a href="<?php echo site_url('/faq'); ?>" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> FAQs</a></li>
                        <li><a href="<?php echo site_url('/contact'); ?>" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> Contact Us</a></li>
                        <li><a href="<?php echo site_url('/privacy-policy'); ?>" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> Privacy Policy</a></li>
                    </ul>
                </div>
            </div>

            <!-- Departments Column -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                <div class="card border-0 shadow-sm rounded-lg h-100 p-4 bg-white">
                    <h4 class="text-success font-weight-bold mb-3 border-bottom pb-2"><i class="fas fa-building mr-2"></i> Departments</h4>
                    <ul class="list-unstyled leading-loose text-secondary">
                        <?php
                        $departments = get_posts(array(
                            'post_type'      => 'department',
                            'posts_per_page' => -1,
                            'orderby'        => 'title',
                            'order'          => 'ASC',
                        ));

                        if (!empty($departments)) {
                            foreach ($departments as $dept) {
                                echo '<li><a href="' . get_permalink($dept->ID) . '" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> ' . esc_html(get_the_title($dept->ID)) . '</a></li>';
                            }
                        } else {
                            echo '<li><a href="' . site_url('/safeguards') . '" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> Safeguards</a></li>';
                            echo '<li><a href="' . site_url('/fiduciary') . '" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> Fiduciary Directorate</a></li>';
                            echo '<li><a href="' . site_url('/remediation') . '" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> Remediation</a></li>';
                            echo '<li><a href="' . site_url('/monitoring') . '" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> Monitoring & Evaluation</a></li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>

            <!-- Projects Column -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                <div class="card border-0 shadow-sm rounded-lg h-100 p-4 bg-white">
                    <h4 class="text-success font-weight-bold mb-3 border-bottom pb-2"><i class="fas fa-tasks mr-2"></i> Recent Projects</h4>
                    <ul class="list-unstyled leading-loose text-secondary">
                        <?php
                        $projects_list = get_posts(array(
                            'post_type'      => 'project',
                            'posts_per_page' => 10,
                            'orderby'        => 'date',
                            'order'          => 'DESC',
                        ));

                        if (!empty($projects_list)) {
                            foreach ($projects_list as $proj) {
                                echo '<li><a href="' . get_permalink($proj->ID) . '" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> ' . esc_html(get_the_title($proj->ID)) . '</a></li>';
                            }
                        } else {
                            echo '<li class="text-muted">No projects listed yet.</li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>

            <!-- News & Notices Column -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                <div class="card border-0 shadow-sm rounded-lg h-100 p-4 bg-white">
                    <h4 class="text-success font-weight-bold mb-3 border-bottom pb-2"><i class="fas fa-newspaper mr-2"></i> News & Notices</h4>
                    <ul class="list-unstyled leading-loose text-secondary">
                        <?php
                        $latest_news = get_posts(array(
                            'post_type'      => 'post',
                            'posts_per_page' => 5,
                        ));
                        foreach ($latest_news as $item) {
                            echo '<li><a href="' . get_permalink($item->ID) . '" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> ' . esc_html(get_the_title($item->ID)) . '</a></li>';
                        }

                        $latest_notices = get_posts(array(
                            'post_type'      => 'notice',
                            'posts_per_page' => 5,
                        ));
                        foreach ($latest_notices as $notice) {
                            echo '<li><a href="' . get_permalink($notice->ID) . '" class="text-secondary"><i class="fas fa-angle-right text-success mr-2"></i> ' . esc_html(get_the_title($notice->ID)) . '</a></li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
