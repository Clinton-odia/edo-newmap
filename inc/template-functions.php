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
