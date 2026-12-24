<?php
/*
Template Name: Notices & Public Announcements
*/

get_header(); ?>

<section class="page-title" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/background/bgnd-1.jpg);">
    <div class="auto-container">
        <div class="content-box">
            <div class="title centred">
                <h1 class="text-white"><?php echo is_post_type_archive( 'notice' ) ? esc_html__( 'Notices & Announcements', '_s' ) : esc_html( get_the_title() ); ?></h1>
            </div>
        </div>
    </div>
</section>

<section class="notices-section nm-notices-section sec-pad">
    <div class="auto-container">
        <div class="sec-title centred">
            <h6><i class="flaticon-star text-success"></i><span>Public Information</span><i class="flaticon-star text-success"></i></h6>
            <h2>Notices &amp; Official Announcements</h2>
            <div class="title-shape"></div>
        </div>

        <?php
        $per_page       = 8;
        $paged          = max( 1, (int) get_query_var( 'paged' ) );
        $active_notices = edonewmap_get_active_notices();
        $total_notices  = count( $active_notices );
        $paged_notices  = array_slice( $active_notices, ( $paged - 1 ) * $per_page, $per_page );
        $stack_class    = ( count( $paged_notices ) <= 1 ) ? 'nm-notices-stack nm-notices-stack--single' : 'nm-notices-stack';
        ?>

        <div class="<?php echo esc_attr( $stack_class ); ?> mt-5">
            <?php
            if ( ! empty( $paged_notices ) ) :
                foreach ( $paged_notices as $active_notice ) {
                    edonewmap_render_notice_card( $active_notice );
                }
            else :
            ?>
                <div class="text-center py-5">
                    <div class="alert alert-info d-inline-block px-5 py-4">
                        <i class="fas fa-info-circle fa-2x mb-3 text-info"></i>
                        <h5>No Active Notices</h5>
                        <p class="mb-0">There are currently no public announcements. Please check back later.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php
        $total_pages = (int) ceil( $total_notices / $per_page );
        if ( $total_pages > 1 ) :
        ?>
            <div class="mt-4 d-flex justify-content-center">
                <?php
                echo paginate_links(
                    array(
                        'total'   => $total_pages,
                        'current' => $paged,
                    )
                );
                ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
