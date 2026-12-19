<?php

add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
} );

add_action( 'wp_enqueue_scripts', function () {
    $theme_version  = wp_get_theme()->get( 'Version' );
    $home_css_path  = get_theme_file_path( 'assets/home.css' );
    $home_js_path   = get_theme_file_path( 'assets/home.js' );
    $service_path   = get_theme_file_path( 'assets/services.css' );
    $home_css_ver   = file_exists( $home_css_path ) ? filemtime( $home_css_path ) : $theme_version;
    $home_js_ver    = file_exists( $home_js_path ) ? filemtime( $home_js_path ) : $theme_version;
    $service_css_ver = file_exists( $service_path ) ? filemtime( $service_path ) : $theme_version;

    wp_enqueue_style( 'dsm-home', get_theme_file_uri( 'assets/home.css' ), array(), $home_css_ver );
    wp_enqueue_script( 'dsm-home', get_theme_file_uri( 'assets/home.js' ), array(), $home_js_ver, true );

    if ( dsm_is_service_request() ) {
        wp_enqueue_style( 'dsm-services', get_theme_file_uri( 'assets/services.css' ), array( 'dsm-home' ), $service_css_ver );
    }
} );

add_filter( 'pre_get_document_title', function ( $title ) {
    if ( is_front_page() ) {
        return 'London Bathroom Fitter | DSM London Bathroom Fitter';
    }

    return dsm_is_service_request() ? get_the_title() . ' | DSM London Bathroom Fitter' : $title;
} );

add_action( 'wp_head', function () {
    if ( is_front_page() ) {
        echo '<meta name="description" content="Looking for a London bathroom fitter? DSM London Bathroom Fitter provides complete bathroom installation, renovation and refurbishment services across London.">' . "\n";
    } elseif ( dsm_is_service_request() ) {
        echo '<meta name="description" content="Professional bathroom installation, renovation, tiling, shower, wet room, plumbing and finishing services from DSM London Bathroom Fitter across Greater London.">' . "\n";
    }
} );

function dsm_section_url( $section ) {
    return is_front_page() ? $section : home_url( '/' ) . $section;
}

function dsm_is_service_request() {
    return (bool) dsm_requested_service_slug();
}

function dsm_requested_service_slug() {
    $slugs = array( 'bathroom-installation', 'bathroom-renovation', 'bathroom-tiling', 'showers-wet-rooms', 'bathroom-plumbing' );

    if ( is_page( $slugs ) ) {
        return get_post_field( 'post_name', get_queried_object_id() );
    }

    $request_path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
    if ( ! is_string( $request_path ) ) {
        return '';
    }

    foreach ( $slugs as $slug ) {
        if ( preg_match( '#/' . preg_quote( $slug, '#' ) . '/?$#', $request_path ) ) {
            return $slug;
        }
    }

    return '';
}

function dsm_service_url( $slug ) {
    return trailingslashit( home_url( '/' . trim( $slug, '/' ) . '/' ) );
}

// Compatibility for any cached footer markup while links migrate to slugs.
function dsm_services_url( $section = '' ) {
    $map = array( '#installation' => 'bathroom-installation', '#renovation' => 'bathroom-renovation', '#tiling' => 'bathroom-tiling', '#showers' => 'showers-wet-rooms', '#plumbing' => 'bathroom-plumbing' );
    return dsm_service_url( isset( $map[ $section ] ) ? $map[ $section ] : 'bathroom-installation' );
}

add_filter( 'template_include', function ( $template ) {
    $slug = dsm_requested_service_slug();
    if ( $slug ) {
        status_header( 200 );
        return get_theme_file_path( 'page-' . $slug . '.php' );
    }

    return $template;
} );

// Resolve bundled images at render time so imported content works on any domain.
add_filter( 'render_block_core/html', function ( $markup ) {
    $html = new WP_HTML_Tag_Processor( $markup );
    $prefix = 'dsm-theme-assets/';

    while ( $html->next_tag( 'IMG' ) ) {
        $src = $html->get_attribute( 'src' );
        if ( is_string( $src ) && 0 === strpos( $src, $prefix ) ) {
            $file = substr( $src, strlen( $prefix ) );
            if ( preg_match( '/\A[a-z0-9-]+\.(?:jpg|png)(?:\?v=[0-9]+)?\z/i', $file ) ) {
                $html->set_attribute( 'src', get_theme_file_uri( 'assets/' . $file ) );
            }
        }
    }

    return $html->get_updated_html();
} );
add_action( 'after_setup_theme', function () { add_theme_support( 'post-thumbnails' ); } );
add_action( 'wp_head', function () { if ( dsm_is_service_request() ) { echo '<style>.site-header .nav-home{color:inherit;text-decoration:none}.site-header .nav-home::after{display:none}.site-header .services-menu summary{color:#bd3a00;position:relative}.site-header .services-menu summary::before{content:"";position:absolute;inset:auto 0 -9px;height:3px;background:#ff5100;border-radius:2px}</style>'; } elseif ( ! is_front_page() ) { echo '<style>.site-header .nav-home{color:inherit;text-decoration:none}.site-header .nav-home::after{display:none}</style>'; } } );
function dsm_is_blog_request() { $request_path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : ''; return is_string( $request_path ) && (bool) preg_match( '#/blog(?:/page/[0-9]+)?/?$#', $request_path ); }
add_filter( 'template_include', function ( $template ) { if ( dsm_is_blog_request() ) { status_header( 200 ); return get_theme_file_path( 'home.php' ); } return $template; }, 99 );
add_action( 'template_redirect', function () { if ( dsm_is_blog_request() ) { global $wp_query; if ( isset( $wp_query ) && $wp_query instanceof WP_Query ) { $wp_query->is_404 = false; } status_header( 200 ); } }, 0 );
add_filter( 'pre_get_document_title', function ( $title ) { return dsm_is_blog_request() ? 'Blog | DSM London Bathroom Fitter' : $title; }, 99 );
add_filter( 'pre_get_document_title', function ( $title ) { $slug = dsm_requested_service_slug(); if ( $slug ) return ucwords( str_replace( '-', ' ', $slug ) ) . ' | DSM London Bathroom Fitter'; return $title; }, 100 );
add_action( 'wp_enqueue_scripts', function () { if ( dsm_is_service_request() ) { wp_dequeue_script( 'dsm-home' ); wp_enqueue_script( 'dsm-service-navigation', get_theme_file_uri( 'assets/service-navigation.js' ), array(), wp_get_theme()->get( 'Version' ), true ); } }, 20 );
add_action( 'wp_enqueue_scripts', function () {
    if ( is_front_page() ) {
        wp_localize_script( 'dsm-home', 'dsmQuote', array(
            'url'   => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce( 'dsm_quote' ),
        ) );
    }
}, 25 );

function dsm_send_quote() {
    check_ajax_referer( 'dsm_quote', 'nonce' );
    $fields = array();
    foreach ( array( 'name', 'email', 'postcode', 'service', 'details' ) as $key ) {
        $value = isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
        $fields[ $key ] = sanitize_textarea_field( $value );
        if ( strlen( $value ) > ( 'details' === $key ? 8000 : 254 ) ) {
            wp_send_json_error( 'Please shorten your entry and try again.', 422 );
        }
    }
    if ( ! $fields['name'] || ! is_email( $fields['email'] ) || ! $fields['postcode'] || ! $fields['service'] ) {
        wp_send_json_error( 'Please enter your name, email, postcode and service.', 422 );
    }
    $limit = 'dsm_quote_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
    if ( get_transient( $limit ) ) {
        wp_send_json_error( 'Please wait a minute before submitting another request.', 429 );
    }
    set_transient( $limit, 1, MINUTE_IN_SECONDS );
    $lines = array();
    foreach ( $fields as $key => $value ) {
        $lines[] = ucfirst( $key ) . ': ' . $value;
    }
    $headers = array(
        'From: DSM London Bathroom Fitter <info@dsmlondonbathroomfitter.co.uk>',
        'Reply-To: ' . $fields['email'],
    );

    if ( ! wp_mail( 'mukesh143ever@gmail.com', 'Bathroom quote request', implode( "\n", $lines ), $headers ) ) {
        wp_send_json_error( 'The mail server could not accept your request. Please try again later or call us.', 503 );
    }
    wp_send_json_success( 'Thank you. Your quote request was accepted for sending.' );
}
add_action( 'wp_ajax_dsm_send_quote', 'dsm_send_quote' );
add_action( 'wp_ajax_nopriv_dsm_send_quote', 'dsm_send_quote' );
