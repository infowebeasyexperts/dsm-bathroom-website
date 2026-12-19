<?php
$source = file_get_contents( get_theme_file_path( 'home.html' ) );
if ( preg_match( '/<main\b[^>]*>.*?<\/main>/is', $source, $matches ) ) {
    $links = array( 'dsm-assets/' => trailingslashit( get_theme_file_uri( 'assets' ) ) );
    foreach ( dsm_content_services() as $index => $slug ) {
        $links[ '<li><a href="#service-' . ( $index + 1 ) . '"' ] = '<li><a href="' . esc_url( dsm_service_url( $slug ) ) . '"';
    }
    $main = str_replace(
        '<li><a href="#services">All Bathroom Services</a></li>',
        '<li><a href="#service-1">Full Installation</a></li>',
        $matches[0]
    );
    // Keep quick-quote selection stable when the visible labels change.
    $main = preg_replace( '~<option>([^<]+)</option>~', '<option value="$1">$1</option>', $main );
    echo strtr( $main, $links );
}
