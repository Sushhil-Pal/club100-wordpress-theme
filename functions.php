<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function club100_enqueue_assets() {

    $theme_css_path = get_stylesheet_directory() . '/style.css';

    wp_enqueue_style(
        'club100-style',
        get_stylesheet_uri(),
        array(),
        file_exists( $theme_css_path )
            ? filemtime( $theme_css_path )
            : wp_get_theme()->get( 'Version' )
    );

    $global_css_path = get_template_directory() . '/assets/css/global.css';

    wp_enqueue_style(
        'club100-global',
        get_template_directory_uri() . '/assets/css/global.css',
        array( 'club100-style' ),
        file_exists( $global_css_path )
            ? filemtime( $global_css_path )
            : wp_get_theme()->get( 'Version' )
    );
}

add_action( 'wp_enqueue_scripts', 'club100_enqueue_assets' );


function club100_register_block_styles() {

    register_block_style(
        'core/button',
        array(
            'name'  => 'secondary',
            'label' => __( 'Secondary', 'club100' ),
        )
    );

    register_block_style(
        'core/button',
        array(
            'name'  => 'light',
            'label' => __( 'Light', 'club100' ),
        )
    );

    register_block_style(
        'core/group',
        array(
            'name'  => 'club100-card',
            'label' => __( 'Club100 Card', 'club100' ),
        )
    );
}

add_action( 'init', 'club100_register_block_styles' );

/**
 * Club100 favicon.
 */
function club100_favicon() {
	$icon = get_template_directory_uri()
		. '/assets/images/club100-logo/club100-favicon-512.png';

	echo '<link rel="icon" type="image/png" sizes="512x512" href="' . esc_url( $icon ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $icon ) . '">' . "\n";
}

add_action( 'wp_head', 'club100_favicon' );
add_action( 'admin_head', 'club100_favicon' );

add_theme_support( 'title-tag' );

/**
 * Club100 SEO + Social Sharing Metadata
 */
function club100_get_page_meta() {

	$default = array(
		'title'       => 'Club100 | Fitness, Well-being & Measurable Progress',
		'description' => 'Club100 combines fitness assessment, guided training and progress tracking to help people build strength, mobility, cardiovascular fitness and overall well-being.',
		'image'       => get_template_directory_uri() . '/assets/images/social/club100-social-default.jpg',
	);

	if ( is_front_page() ) {
        return [
            'title'       => 'Club100 | Fitness & Wellness From Home',
            'description' => 'Train from home with Club100 guided fitness, live online sessions and measurable progress. Explore specialised wellness and expert services. Fitness memberships from ₹499/month with annual Self membership.',
            'image'       => get_template_directory_uri() . '/assets/images/social/club100-home.jpg',
        ];
    }

    if ( is_page() ) {
        $page = get_queried_object();
        $parent = get_page_by_path('wellness');
        if ( $parent && (int)$page->post_parent === (int)$parent->ID ) {
            $default['title'] = get_the_title($page) . ' | Club100';
            $default['description'] = (string)get_post_meta($page->ID,'c100_program_summary',true);
            return $default;
        }
        if ( is_page('wellness') || is_page('womens-care') || is_page('book-an-expert') ) {
            $default['title'] = get_the_title($page) . ' | Club100';
            $default['description'] = 'Discover upcoming online fitness and specialised wellness offerings from Club100.';
            return $default;
        }
    }

	if ( is_page( 'fitness-assessment' ) ) {
		return array(
			'title'       => 'Club100 Fitness Assessment | Know Where Your Fitness Stands',
			'description' => 'Understand your fitness across body composition, cardiovascular health, strength, mobility, balance and well-being with the Club100 Fitness Assessment.',
			'image'       => get_template_directory_uri() . '/assets/images/social/club100-assessment.jpg',
		);
	}

	if ( is_page( 'corporate' ) ) {
		return array(
			'title'       => 'Corporate Fitness & Well-being Programs | Club100',
			'description' => 'Structured employee fitness programs combining assessment, guided training, engagement and measurable progress.',
			'image'       => get_template_directory_uri() . '/assets/images/social/club100-corporate.jpg',
		);
	}

	if ( is_page( 'societies' ) ) {
		return array(
			'title'       => 'Community Fitness Programs for Societies | Club100',
			'description' => 'Bring structured, varied and measurable fitness programs to your residential community with Club100.',
			'image'       => get_template_directory_uri() . '/assets/images/social/club100-societies.jpg',
		);
	}

	if ( is_page( 'about' ) ) {
		return array(
			'title'       => 'About Club100 | Fitness That Helps You Live Better',
			'description' => 'Learn why Club100 combines measurable assessment, varied training, community participation and progress tracking into one fitness journey.',
			'image'       => get_template_directory_uri() . '/assets/images/social/club100-about.jpg',
		);
	}

	if ( is_page( 'contact' ) ) {
		return array(
			'title'       => 'Contact Club100',
			'description' => 'Talk to Club100 about fitness assessments, society fitness programs, corporate wellness programs or general enquiries.',
			'image'       => get_template_directory_uri() . '/assets/images/social/club100-contact.jpg',
		);
	}

	return $default;
}


function club100_document_title( $title ) {

	$meta = club100_get_page_meta();

	if ( ! empty( $meta['title'] ) ) {
		$title['title'] = $meta['title'];
		unset( $title['tagline'] );
		unset( $title['site'] );
	}

	return $title;
}

add_filter( 'document_title_parts', 'club100_document_title' );

function club100_social_meta() {

	if ( is_admin() ) {
		return;
	}

	$meta = club100_get_page_meta();

	$title       = $meta['title'];
	$description = $meta['description'];
	$image       = $meta['image'];
	$url         = home_url( wp_unslash( $_SERVER['REQUEST_URI'] ) );

	?>
	<meta name="description" content="<?php echo esc_attr( $description ); ?>">

	<meta property="og:type" content="website">
	<meta property="og:site_name" content="Club100">
	<meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $description ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $url ); ?>">
	<meta property="og:image" content="<?php echo esc_url( $image ); ?>">
	<meta property="og:image:secure_url" content="<?php echo esc_url( $image ); ?>">
	<meta property="og:image:type" content="image/jpeg">
	<meta property="og:image:width" content="1200">
	<meta property="og:image:height" content="630">

	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( $description ); ?>">
	<meta name="twitter:image" content="<?php echo esc_url( $image ); ?>">
	<?php
}

add_action( 'wp_head', 'club100_social_meta', 5 );

/**
 * Add canonical URL for homepage.
 *
 * WordPress outputs canonical tags for singular pages,
 * but not necessarily for the static front page.
 */
function club100_home_canonical() {

	if ( is_front_page() ) {
		echo '<link rel="canonical" href="' . esc_url( home_url( '/' ) ) . '">' . "\n";
	}
}

add_action( 'wp_head', 'club100_home_canonical', 4 );


/**
 * Club100 WebSite structured data.
 */
function club100_website_schema() {
	if ( ! is_front_page() ) {
		return;
	}

	$schema = [
		'@context'      => 'https://schema.org',
		'@type'         => 'WebSite',
		'name'          => 'Club100',
		'alternateName' => 'Club100 Fitness',
		'url'           => home_url( '/' ),
	];

	echo '<script type="application/ld+json">'
		. wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		. '</script>' . "\n";
}

add_action( 'wp_head', 'club100_website_schema', 20 );


/**
 * Club100 Organization structured data.
 */
function club100_organization_schema() {
	if ( ! is_front_page() ) {
		return;
	}

	$schema = [
		'@context' => 'https://schema.org',
		'@type'    => 'Organization',
		'name'     => 'Club100',
		'url'      => home_url( '/' ),
		'logo'     => get_template_directory_uri()
			. '/assets/images/club100-logo/club100-logo-horizontal.png',
	];

	echo '<script type="application/ld+json">'
		. wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		. '</script>' . "\n";
}

add_action( 'wp_head', 'club100_organization_schema', 21 );


/**
 * Remove author/user URLs from WordPress sitemap.
 */
function club100_disable_users_sitemap( $provider, $name ) {
	if ( 'users' === $name ) {
		return false;
	}

	return $provider;
}

add_filter( 'wp_sitemaps_add_provider', 'club100_disable_users_sitemap', 10, 2 );

/**
 * Remove blog posts from WordPress sitemap while Club100 has no blog.
 */
function club100_disable_post_sitemap( $post_types ) {
	unset( $post_types['post'] );

	return $post_types;
}

add_filter( 'wp_sitemaps_post_types', 'club100_disable_post_sitemap' );

/**
 * Prevent low-value archive pages from being indexed.
 */
function club100_archive_robots( $robots ) {

	if ( is_author() || is_category() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}

	return $robots;
}

add_filter( 'wp_robots', 'club100_archive_robots' );
/** Club100 Self trial marketing visibility — browser-side only, never an entitlement. */
function club100_enqueue_self_trial_offer() {
    if ( ! is_front_page() && ! is_page( 'ways-to-train' ) ) {
        return;
    }
    $base = get_template_directory();
    $uri  = get_template_directory_uri();
    $css  = '/assets/css/self-trial-offer.css';
    $js   = '/assets/js/self-trial-offer.js';
    wp_enqueue_style('club100-self-trial-offer', $uri . $css, array('club100-global'), filemtime($base . $css));
    wp_enqueue_script('club100-self-trial-offer', $uri . $js, array(), filemtime($base . $js), true);
    wp_add_inline_script('club100-self-trial-offer', 'window.club100TrialOfferConfig = ' . wp_json_encode(array(
        'isHome' => is_front_page(),
        'pwaUrl' => 'https://app.club100.fit/register?next=%2Ffree-assessment',
    )) . ';', 'before');
}
add_action('wp_enqueue_scripts', 'club100_enqueue_self_trial_offer');

/** Homepage platform assets. */
function club100_enqueue_home_platform() {
    if ( ! is_front_page() ) { return; }
    $base = get_template_directory();
    $uri = get_template_directory_uri();
    wp_enqueue_style( 'club100-home-platform', $uri . '/assets/css/home-platform.css', array('club100-global'), filemtime($base . '/assets/css/home-platform.css') );
    wp_enqueue_script( 'club100-home-platform', $uri . '/assets/js/home-platform.js', array(), filemtime($base . '/assets/js/home-platform.js'), true );
}
add_action( 'wp_enqueue_scripts', 'club100_enqueue_home_platform' );

require_once get_template_directory() . '/inc/program-directory.php';

/** Fitness landing page assets. */
function club100_enqueue_fitness_landing() {
    if ( ! is_page('fitness') ) { return; }
    $path = '/assets/css/fitness-landing.css';
    wp_enqueue_style('club100-fitness-landing', get_template_directory_uri() . $path, array('club100-global'), filemtime(get_template_directory() . $path));
}
add_action('wp_enqueue_scripts', 'club100_enqueue_fitness_landing');
