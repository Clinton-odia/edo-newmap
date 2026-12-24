<?php
/**
 * Single template for Notices & Announcements CPT (`notice`).
 *
 * @package edonewman-theme
 */

get_header();

while ( have_posts() ) :
    the_post();
    $notices_archive_url = get_post_type_archive_link( 'notice' );
    if ( empty( $notices_archive_url ) ) {
        $notices_archive_url = site_url( '/notices' );
    }
    ?>

    <section class="page-title" style="background-image: url(<?php echo esc_url( get_template_directory_uri() . '/assets/images/background/bgnd-1.jpg' ); ?>);">
        <div class="auto-container">
            <div class="content-box">
                <div class="title centred">
                    <h1 class="text-white"><?php esc_html_e( 'Notices & Announcements', '_s' ); ?></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="notices-section nm-notices-section sec-pad">
        <div class="auto-container">
            <div class="nm-notices-stack nm-notices-stack--single">
                <?php edonewmap_render_notice_card( get_post(), array( 'is_single' => true ) ); ?>
                <div class="mt-2">
                    <a href="<?php echo esc_url( $notices_archive_url ); ?>" class="btn btn-outline-success">
                        <i class="fas fa-arrow-left mr-2" aria-hidden="true"></i><?php esc_html_e( 'Back to All Notices', '_s' ); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php
endwhile;

get_footer();
