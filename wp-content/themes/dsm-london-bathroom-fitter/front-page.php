<?php
/** WordPress front page: always render the complete homepage from home.html. */
get_header();
$home_template = get_theme_file_path( 'home.html' );
$home_markup = file_get_contents( $home_template );
if ( false !== $home_markup && preg_match( '/<main\b[^>]*>.*?<\/main>/is', $home_markup, $matches ) ) {
    $home_main = str_replace( 'dsm-assets/', trailingslashit( get_theme_file_uri( 'assets' ) ), $matches[0] );
    $home_main = str_replace(
        array(
            '<li><a href="#services">All Bathroom Services</a></li>',
            '<li><a href="#service-1">Full Installation</a></li>',
            '<li><a href="#service-2">Bathroom Renovation</a></li>',
            '<li><a href="#service-3">Tiling &amp; Flooring</a></li>',
            '<li><a href="#service-4">Showers &amp; Wet Rooms</a></li>',
            '<li><a href="#service-5">Plumbing &amp; Finishing</a></li>',
        ),
        array(
            '<li><a href="' . esc_url( dsm_service_url( 'bathroom-installation' ) ) . '">Full Installation</a></li>',
            '<li><a href="' . esc_url( dsm_service_url( 'bathroom-installation' ) ) . '">Full Installation</a></li>',
            '<li><a href="' . esc_url( dsm_service_url( 'bathroom-renovation' ) ) . '">Bathroom Renovation</a></li>',
            '<li><a href="' . esc_url( dsm_service_url( 'bathroom-tiling' ) ) . '">Tiling &amp; Flooring</a></li>',
            '<li><a href="' . esc_url( dsm_service_url( 'showers-wet-rooms' ) ) . '">Showers &amp; Wet Rooms</a></li>',
            '<li><a href="' . esc_url( dsm_service_url( 'bathroom-plumbing' ) ) . '">Plumbing &amp; Finishing</a></li>',
        ),
        $home_main
    );
    echo $home_main;
}
get_footer();
