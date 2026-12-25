<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package _s
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function _s_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', '_s_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function _s_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', '_s_pingback_header' );

/**
 * Returns the official office address for EDO NEWMAP-EIB.
 *
 * @return string
 */
function edonewmap_get_official_address() {
	return '5th Floor, Block D, Secretariat Complex, Sapele Road, Benin City, Edo State, Nigeria.';
}

/**
 * Returns the official contact email address for EDO NEWMAP-EIB.
 *
 * @return string
 */
function edonewmap_get_official_email() {
	return 'Info@edonewmapeib.com';
}

/**
 * Returns the official contact telephone numbers for EDO NEWMAP-EIB.
 *
 * @return array<int, string>
 */
function edonewmap_get_official_phones() {
	return array(
		'+234 803 369 7747',
		'+234 703 662 7223',
	);
}

/**
 * Returns the official telephone numbers as a comma-separated string.
 *
 * @return string
 */
function edonewmap_get_official_phones_text() {
	return implode( ', ', edonewmap_get_official_phones() );
}

/**
 * Renders clickable tel: links for the official telephone numbers.
 *
 * @param string $separator  Separator HTML between numbers (e.g. ', ' or '<br>').
 * @param string $link_class Optional CSS class applied to each anchor.
 * @return void
 */
function edonewmap_render_phone_links( $separator = ', ', $link_class = '' ) {
	$class_attr = ! empty( $link_class ) ? ' class="' . esc_attr( $link_class ) . '"' : '';
	$links      = array();

	foreach ( edonewmap_get_official_phones() as $phone ) {
		$tel     = preg_replace( '/[^0-9+]/', '', $phone );
		$links[] = '<a href="' . esc_attr( 'tel:' . $tel ) . '"' . $class_attr . '>' . esc_html( $phone ) . '</a>';
	}

	echo implode( $separator, $links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Returns the official WhatsApp Live Support URL.
 *
 * @param string $message Optional prefilled greeting text.
 * @return string
 */
function edonewmap_get_whatsapp_url( $message = 'Hello EDO NEWMAP-EIB Team' ) {
	return 'https://wa.me/2347036627223?text=' . rawurlencode( $message );
}

/**
 * Returns the official EDO NEWMAP-EIB social media profiles.
 *
 * @return array<int, array<string, string>>
 */
function edonewmap_get_social_links() {
	return array(
		array(
			'slug'  => 'facebook',
			'label' => 'Facebook',
			'url'   => 'https://www.facebook.com/profile.php?id=61575561875870',
			'icon'  => 'fab fa-facebook-f',
		),
		array(
			'slug'  => 'instagram',
			'label' => 'Instagram',
			'url'   => 'https://www.instagram.com/edonewmap_eib',
			'icon'  => 'fab fa-instagram',
		),
		array(
			'slug'  => 'x',
			'label' => 'X (Twitter)',
			'url'   => 'https://x.com/edonewmap_eib',
			'icon'  => 'x-svg',
		),
	);
}

/**
 * Renders the icon markup for a social media platform.
 *
 * @param string $icon Icon identifier or Font Awesome class list.
 * @return void
 */
function edonewmap_render_social_icon( $icon ) {
	if ( 'x-svg' === $icon ) {
		echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="1em" height="1em" fill="currentColor" aria-hidden="true" style="display:inline-block;vertical-align:-0.125em;"><path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/></svg>';
		return;
	}

	echo '<i class="' . esc_attr( $icon ) . '" aria-hidden="true"></i>';
}

/**
 * Renders official social media links consistently across header, sidebar, mobile menu, contact page, and footer.
 *
 * @param array<string, string> $args Optional rendering arguments (`wrapper`, `link_class`, `facebook_icon`).
 * @return void
 */
function edonewmap_render_social_links( $args = array() ) {
	$defaults = array(
		'wrapper'       => 'li',
		'link_class'    => '',
		'facebook_icon' => 'fab fa-facebook-f',
	);
	$args     = wp_parse_args( $args, $defaults );

	foreach ( edonewmap_get_social_links() as $item ) {
		$icon       = ( 'facebook' === $item['slug'] ) ? $args['facebook_icon'] : $item['icon'];
		$class_attr = ! empty( $args['link_class'] ) ? ' class="' . esc_attr( $args['link_class'] ) . '"' : '';

		if ( 'li' === $args['wrapper'] ) {
			echo '<li class="' . esc_attr( $item['slug'] ) . '">';
		}

		echo '<a href="' . esc_url( $item['url'] ) . '"' . $class_attr . ' target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $item['label'] ) . '" title="' . esc_attr( $item['label'] ) . '">';
		edonewmap_render_social_icon( $icon );
		echo '</a>';

		if ( 'li' === $args['wrapper'] ) {
			echo '</li>';
		}
	}
}

/**
 * Renders a split hero carousel slide with a right-aligned masked photo and left text overlay.
 *
 * @param array<string, string> $args Slide configuration (`image`, `aria_label`, `eyebrow`, `title`, `description`, `slide_class`).
 * @return void
 */
function edonewmap_render_hero_split_slide( $args ) {
	$defaults = array(
		'image'       => '',
		'aria_label'  => '',
		'eyebrow'     => '',
		'title'       => '',
		'description' => '',
		'slide_class' => '',
	);
	$args     = wp_parse_args( $args, $defaults );
	if ( empty( $args['image'] ) ) {
		return;
	}

	$image_url   = get_template_directory_uri() . '/assets/images/banner/' . ltrim( $args['image'], '/' );
	$slide_class = trim( 'slide-item governor-slide ' . $args['slide_class'] );
	?>
	<div class="<?php echo esc_attr( $slide_class ); ?>">
		<div class="image-layer governor-image-layer" role="img" aria-label="<?php echo esc_attr( $args['aria_label'] ); ?>" style="background-image:url(<?php echo esc_url( $image_url ); ?>)"></div>
		<div class="auto-container">
			<div class="content-box">
				<?php if ( ! empty( $args['eyebrow'] ) ) : ?>
					<h6 class="text-white"><i class="flaticon-star text-white"></i><?php echo esc_html( $args['eyebrow'] ); ?></h6>
				<?php endif; ?>
				<?php if ( ! empty( $args['title'] ) ) : ?>
					<h1 class="governor-name"><?php echo esc_html( $args['title'] ); ?></h1>
				<?php endif; ?>
				<?php if ( ! empty( $args['description'] ) ) : ?>
					<p class="governor-title"><?php echo esc_html( $args['description'] ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Renders a hero carousel slide featuring the Governor of Edo State.
 *
 * @param string $image_filename Image filename under assets/images/banner/.
 * @return void
 */
function edonewmap_render_governor_hero_slide( $image_filename ) {
	edonewmap_render_hero_split_slide(
		array(
			'image'       => $image_filename,
			'aria_label'  => 'Sen. Monday Okpebholo, The Governor of Edo State',
			'title'       => 'Sen. Monday Okpebholo',
			'description' => 'The Governor of Edo State',
		)
	);
}

/**
 * Returns active (published and non-expired) Notice posts, optionally filtered by priority.
 *
 * @param int               $limit      Maximum notices to return, or -1 for all active notices.
 * @param array<int,string> $priorities Optional priority filter (e.g. array('Urgent', 'Public Notice')).
 * @return array<int, WP_Post>
 */
function edonewmap_get_active_notices( $limit = -1, $priorities = array() ) {
	$notices = get_posts(
		array(
			'post_type'      => 'notice',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		)
	);

	$today  = current_time( 'Y-m-d' );
	$active = array();

	foreach ( $notices as $notice ) {
		$expiry_date = get_post_meta( $notice->ID, '_notice_expiry_date', true );
		if ( ! empty( $expiry_date ) && $expiry_date < $today ) {
			continue;
		}

		$priority = get_post_meta( $notice->ID, '_notice_priority', true );
		if ( empty( $priority ) ) {
			$priority = 'Normal';
		}

		if ( ! empty( $priorities ) && ! in_array( $priority, $priorities, true ) ) {
			continue;
		}

		$active[] = $notice;
		if ( $limit > 0 && count( $active ) >= $limit ) {
			break;
		}
	}

	return $active;
}

/**
 * Formats a notice date meta value (Y-m-d) into a human-readable date string.
 *
 * @param string $raw_date Raw date string stored in post meta.
 * @return string
 */
function edonewmap_format_notice_date( $raw_date ) {
	if ( empty( $raw_date ) ) {
		return '';
	}
	$timestamp = strtotime( $raw_date );
	return $timestamp ? date_i18n( 'M j, Y', $timestamp ) : $raw_date;
}

/**
 * Renders a Notice & Announcement card for homepage, archive, or single views.
 *
 * @param WP_Post              $notice Notice post object.
 * @param array<string, mixed> $args   Optional display options (`is_single`).
 * @return void
 */
function edonewmap_render_notice_card( $notice, $args = array() ) {
	$defaults  = array(
		'is_single' => false,
	);
	$args      = wp_parse_args( $args, $defaults );
	$is_single = ! empty( $args['is_single'] );
	$notice_id = $notice->ID;

	$priority = get_post_meta( $notice_id, '_notice_priority', true );
	if ( empty( $priority ) ) {
		$priority = 'Normal';
	}

	$category = get_post_meta( $notice_id, '_notice_category', true );
	if ( empty( $category ) ) {
		$category = ( 'Public Notice' === $priority ) ? 'Public Notice' : 'Government Announcement';
	}

	$ref_number  = get_post_meta( $notice_id, '_notice_ref_number', true );
	$institution = get_post_meta( $notice_id, '_notice_institution', true );
	if ( empty( $institution ) ) {
		$institution = 'EDO NEWMAP-EIB';
	}
	$department = get_post_meta( $notice_id, '_notice_department', true );
	if ( empty( $department ) ) {
		$department = 'Nigeria Climate Adaptation - Erosion and Watershed Project';
	}

	$doc_link = get_post_meta( $notice_id, '_notice_doc_link', true );
	$cta_text = get_post_meta( $notice_id, '_notice_cta_text', true );
	if ( empty( $cta_text ) ) {
		$cta_text = 'Read Full Announcement';
	}
	$custom_cta_url = get_post_meta( $notice_id, '_notice_cta_url', true );
	$permalink      = get_permalink( $notice_id );
	$cta_url        = ! empty( $custom_cta_url ) ? $custom_cta_url : $permalink;
	$cta_external   = ! empty( $custom_cta_url );

	$card_classes = array( 'nm-notice-card' );
	$pill_classes = array( 'nm-notice-official-pill' );
	$pill_label   = 'Official Notice';
	$pill_icon    = 'fas fa-shield-alt';

	if ( 'Urgent' === $priority ) {
		$card_classes[] = 'nm-notice-card--urgent';
		$pill_classes[] = 'nm-notice-official-pill--urgent';
		$pill_label     = 'Urgent Notice';
		$pill_icon      = 'fas fa-exclamation-circle';
	} elseif ( 'Public Notice' === $priority ) {
		$card_classes[] = 'nm-notice-card--public';
		$pill_classes[] = 'nm-notice-official-pill--public';
		$pill_label     = 'Public Notice';
		$pill_icon      = 'fas fa-bullhorn';
	}

	if ( $is_single ) {
		$card_classes[] = 'nm-notice-card--single';
	}

	$meta_definitions = array(
		'_notice_employment_type' => array(
			'label' => 'Employment Type',
			'icon'  => 'fas fa-briefcase',
			'date'  => false,
		),
		'_notice_location'        => array(
			'label' => 'Location',
			'icon'  => 'fas fa-map-marker-alt',
			'date'  => false,
		),
		'_notice_opening_date'    => array(
			'label' => 'Opening Date',
			'icon'  => 'far fa-calendar-plus',
			'date'  => true,
		),
		'_notice_deadline'        => array(
			'label' => 'Application Deadline',
			'icon'  => 'far fa-calendar-times',
			'date'  => true,
		),
		'_notice_vacancies'       => array(
			'label' => 'Vacancies',
			'icon'  => 'fas fa-users',
			'date'  => false,
		),
		'_notice_eligibility'     => array(
			'label' => 'Eligibility',
			'icon'  => 'fas fa-user-check',
			'date'  => false,
		),
	);

	$meta_items = array();
	foreach ( $meta_definitions as $meta_key => $meta_cfg ) {
		$raw_val = get_post_meta( $notice_id, $meta_key, true );
		if ( empty( $raw_val ) ) {
			continue;
		}
		$meta_items[] = array(
			'label' => $meta_cfg['label'],
			'icon'  => $meta_cfg['icon'],
			'value' => $meta_cfg['date'] ? edonewmap_format_notice_date( $raw_val ) : $raw_val,
		);
	}

	$emblem_url    = get_template_directory_uri() . '/assets/images/logo-sidebar2.png';
	$pub_date      = get_the_date( 'M j, Y', $notice_id );
	$mod_date      = get_the_modified_date( 'M j, Y', $notice_id );
	$footer_date   = ( get_the_modified_date( 'Y-m-d', $notice_id ) !== get_the_date( 'Y-m-d', $notice_id ) )
		? 'Updated ' . $mod_date
		: 'Published ' . $pub_date;
	$heading_tag   = $is_single ? 'h2' : 'h3';
	$raw_excerpt   = has_excerpt( $notice_id ) ? get_the_excerpt( $notice_id ) : wp_strip_all_tags( strip_shortcodes( $notice->post_content ) );
	$excerpt       = wp_trim_words( $raw_excerpt, 50, '...' );
	?>
	<article id="notice-<?php echo esc_attr( $notice_id ); ?>" class="<?php echo esc_attr( implode( ' ', $card_classes ) ); ?>">
		<header class="nm-notice-header">
			<div class="nm-notice-brand">
				<img src="<?php echo esc_url( $emblem_url ); ?>" alt="<?php echo esc_attr( $institution ); ?>" class="nm-notice-emblem" />
				<div class="nm-notice-org">
					<div class="nm-notice-institution"><?php echo esc_html( $institution ); ?></div>
					<div class="nm-notice-department"><?php echo esc_html( $department ); ?></div>
				</div>
			</div>
			<div class="nm-notice-status-wrap">
				<span class="<?php echo esc_attr( implode( ' ', $pill_classes ) ); ?>">
					<i class="<?php echo esc_attr( $pill_icon ); ?>" aria-hidden="true"></i>
					<?php echo esc_html( $pill_label ); ?>
				</span>
				<span class="nm-notice-header-date">
					<i class="far fa-calendar-alt mr-1" aria-hidden="true"></i>
					<?php echo esc_html( $pub_date ); ?>
				</span>
			</div>
		</header>

		<div class="nm-notice-main">
			<div class="nm-notice-classification">
				<span class="nm-notice-category"><?php echo esc_html( $category ); ?></span>
				<?php if ( ! empty( $ref_number ) ) : ?>
					<span class="nm-notice-ref">Ref: <?php echo esc_html( $ref_number ); ?></span>
				<?php endif; ?>
			</div>

			<?php if ( has_post_thumbnail( $notice_id ) ) : ?>
				<figure class="nm-notice-media">
					<?php if ( ! $is_single ) : ?>
						<a href="<?php echo esc_url( $cta_url ); ?>"<?php echo $cta_external ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
							<?php echo get_the_post_thumbnail( $notice_id, 'large' ); ?>
						</a>
					<?php else : ?>
						<?php echo get_the_post_thumbnail( $notice_id, 'large' ); ?>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<<?php echo tag_escape( $heading_tag ); ?> class="nm-notice-title">
				<?php if ( ! $is_single ) : ?>
					<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( get_the_title( $notice_id ) ); ?></a>
				<?php else : ?>
					<?php echo esc_html( get_the_title( $notice_id ) ); ?>
				<?php endif; ?>
			</<?php echo tag_escape( $heading_tag ); ?>>

			<?php if ( $is_single ) : ?>
				<div class="nm-notice-content">
					<?php echo wp_kses_post( apply_filters( 'the_content', $notice->post_content ) ); ?>
				</div>
			<?php elseif ( ! empty( $excerpt ) ) : ?>
				<div class="nm-notice-excerpt">
					<p><?php echo esc_html( $excerpt ); ?></p>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $meta_items ) ) : ?>
				<div class="nm-notice-meta-grid" aria-label="Announcement details">
					<?php foreach ( $meta_items as $meta_item ) : ?>
						<div class="nm-notice-meta-item">
							<div class="nm-notice-meta-label">
								<i class="<?php echo esc_attr( $meta_item['icon'] ); ?>" aria-hidden="true"></i>
								<span><?php echo esc_html( $meta_item['label'] ); ?></span>
							</div>
							<div class="nm-notice-meta-value"><?php echo esc_html( $meta_item['value'] ); ?></div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<footer class="nm-notice-footer">
			<div class="nm-notice-footer-meta">
				<span><i class="fas fa-landmark" aria-hidden="true"></i> <?php echo esc_html( $institution ); ?></span>
				<span><i class="far fa-clock" aria-hidden="true"></i> <?php echo esc_html( $footer_date ); ?></span>
				<?php if ( ! empty( $doc_link ) ) : ?>
					<span class="nm-notice-attachment-flag"><i class="fas fa-paperclip" aria-hidden="true"></i> Document Attached</span>
				<?php endif; ?>
			</div>
			<?php if ( ! $is_single || ! empty( $custom_cta_url ) || ! empty( $doc_link ) ) : ?>
				<div class="nm-notice-actions">
					<?php if ( ! $is_single || ! empty( $custom_cta_url ) ) : ?>
						<a href="<?php echo esc_url( $cta_url ); ?>" class="nm-notice-btn nm-notice-btn--primary"<?php echo $cta_external ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
							<span><?php echo esc_html( $cta_text ); ?></span>
							<i class="fas fa-arrow-right" aria-hidden="true"></i>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $doc_link ) ) : ?>
						<a href="<?php echo esc_url( $doc_link ); ?>" target="_blank" rel="noopener noreferrer" class="nm-notice-btn nm-notice-btn--secondary">
							<i class="fas fa-download" aria-hidden="true"></i>
							<span>Download Notice</span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</footer>
	</article>
	<?php
}
