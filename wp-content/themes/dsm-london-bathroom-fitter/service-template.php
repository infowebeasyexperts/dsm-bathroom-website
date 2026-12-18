<?php
$is_installation = 'bathroom-installation' === dsm_requested_service_slug();
$call = 'bathroom-tiling' === dsm_requested_service_slug();
$accent = $is_installation ? 'Built to Last' : 'in London';
$paragraphs = static function ( $lines ) {
    foreach ( $lines as $line ) {
        echo '<p>' . esc_html( $line ) . '</p>';
    }
};
$icons = [
    'bath' => 'M2 12h20l-2 6H5z M5 12V5a2 2 0 0 1 4 0 M6 18v2m12-2v2',
    'shower' => 'M3 21V6a5 5 0 0 1 10 0 M8 11a5 5 0 0 1 10 0z M9 15v2m4-2v4m4-4v2',
    'tap' => 'M3 11h6V8h7v3h2a4 4 0 0 1 4 4v2h-5v-2H3z M12 8V4M8 4h8M19 20v1',
    'pipe' => 'M4 4v9a7 7 0 0 0 7 7h9v-6h-8a2 2 0 0 1-2-2V4z M2 4h10m8 8v10',
    'drop' => 'M12 2C9 7 5 10 5 14a7 7 0 0 0 14 0c0-4-4-7-7-12z M9 14q0 3 3 3',
    'tile' => 'M12 2l10 10-10 10L2 12z M7 7l10 10M7 17L17 7',
    'grid' => 'M3 3h18v18H3z M9 3v18m6-18v18M3 9h18M3 15h18',
    'stone' => 'M3 3h18v18H3z M3 15l6-4 3-5 6-3M9 21l3-5 9-4',
    'floor' => 'M2 19L7 5h10l5 14z M12 5v14M5 11h14',
    'door' => 'M4 21V3h16v18z M14 3v18m-3-10v3',
    'home' => 'M2 11L12 3l10 8M5 9v12h14V9M10 21v-7h4v7',
    'ruler' => 'M2 16L16 2l6 6L8 22z M6 12l3 3m1-7 2 2m2-6 3 3',
    'chat' => 'M4 4h16a2 2 0 0 1 2 2v10H9l-6 5V6z M7 8h10M7 12h6',
    'plan' => 'M8 5H4v17h16V5h-4M8 2h8v5H8z M8 12h8m-8 5h5',
    'check' => 'M12 2l9 4q0 12-9 16Q3 18 3 6z M8 12l3 3 5-6',
    'tools' => 'M21 5l-5 5-3-3 5-5a6 6 0 0 0-8 8l-8 8 4 4 8-8a6 6 0 0 0 7-9z',
    'people' => 'M12 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0M2 21a6 6 0 0 1 12 0M16 5a4 4 0 0 1 0 8m1 3q5 0 5 5',
];
$quote_url = dsm_section_url( '#quote' );
$portfolio_url = 'https://www.dsmcityconstructionltd.co.uk/gallery/';
get_header();
?>
<main id="main" class="dsm-service">
<section class="ds-hero wrap ds-split">
    <div>
        <h1><?php echo esc_html( substr( $service['title'], 0, -strlen( $accent ) ) ); ?><span class="ds-hero-accent"><?php echo esc_html( $accent ); ?></span></h1>
        <p><?php echo esc_html( $service['intro'] ); ?></p>
        <div class="actions">
            <a class="button" href="<?php echo esc_url( $quote_url ); ?>"><?php echo esc_html( $service['primary'] ); ?> ?</a>
            <?php if ( $service['secondary'] ) : ?>
                <a class="button outline" href="<?php echo $call ? 'tel:+447307544544' : '#service-portfolio'; ?>"><?php echo esc_html( $service['secondary'] ); ?></a>
            <?php endif; ?>
        </div>
    </div>
    <img class="<?php echo $is_installation ? 'ds-art' : 'ds-photo'; ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/' . $service['image'] ) ); ?>" alt="<?php echo esc_attr( $service['image_alt'] ); ?>">
    <ul class="ds-trust">
        <?php foreach ( $service['trust'] as $label ) : ?><li><?php echo esc_html( $label ); ?></li><?php endforeach; ?>
    </ul>
</section>
<section class="ds-band"><div class="wrap ds-split">
    <div>
        <h2><?php echo esc_html( $service['overview'][0] ); ?></h2>
        <?php $paragraphs( array_slice( $service['overview'], 1 ) ); ?>
    </div>
    <img loading="lazy" class="<?php echo $is_installation ? 'ds-art' : 'ds-photo'; ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/' . $service['secondary_image'] ) ); ?>" alt="<?php echo esc_attr( $service['secondary_alt'] ); ?>">
</div></section>
<?php foreach ( $service['sections'] as $index => $section ) : ?>
<section class="<?php echo $index % 2 ? 'ds-band' : ''; ?>">
    <div class="wrap">
        <h2><?php echo esc_html( $section['title'] ); ?></h2>
        <?php $paragraphs( $section['intro'] ); ?>
        <?php if ( $section['cards'] ) : ?>
            <div class="ds-grid ds-features ds-items">
                <?php foreach ( $section['cards'] as $i => $card ) : ?>
                    <article>
                        <span class="ds-feature-icon" aria-hidden="true">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="<?php echo esc_attr( $icons[ $card['icon'] ] ); ?>"/>
                            </svg>
                        </span>
                        <div>
                            <?php if ( ! empty( $section['steps'] ) ) : ?><small>Step <?php echo (int) $i + 1; ?></small><?php endif; ?>
                            <h3><?php echo esc_html( $card['title'] ); ?></h3>
                            <?php $paragraphs( $card['body'] ); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php $paragraphs( $section['after'] ); ?>
    </div>
</section>
<?php endforeach; ?>
<section class="ds-band"><div class="wrap ds-split">
    <div>
        <h2><?php echo esc_html( $service['area'][0] ); ?></h2>
        <?php $paragraphs( array_slice( $service['area'], 1 ) ); ?>
        <a class="button" href="<?php echo esc_url( $quote_url ); ?>"><?php echo esc_html( $service['area_button'] ); ?> ?</a>
    </div>
    <img class="ds-art" loading="lazy" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/London Skyline with Orange Arches.png' ) ); ?>"></div></section>
<section id="service-portfolio" class="ds-portfolio"><div class="wrap"><p class="ds-eyebrow">Our Project Experience</p><h2>Recent Bathroom <em>Installation and Renovation</em> Projects</h2><p class="ds-portfolio-intro">Explore examples of bathroom installation, renovation and refurbishment, from contemporary shower enclosures to refined wall finishes and practical fittings.</p><div class="ds-portfolio-grid">
<figure><img loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/client-portfolio-shower.jpg' ) ); ?>" alt="Curved glass shower enclosure beside a floating vanity"><figcaption><strong>Modern Shower Enclosure</strong><span>Sleek fixtures and contemporary wall finishes</span></figcaption></figure>
<figure><img loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/client-portfolio-renovation.jpg' ) ); ?>" alt="Freestanding bath and oak vanity in a light stone bathroom"><figcaption><strong>Bathroom Renovation</strong><span>Freestanding bath and warm limestone finishes</span></figcaption></figure>
<figure><img loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/client-portfolio-ensuite.jpg' ) ); ?>" alt="Compact ensuite with a green and gold vanity and glass shower"><figcaption><strong>Contemporary Ensuite</strong><span>Stylish, practical and space-efficient</span></figcaption></figure>
</div><div class="ds-portfolio-cta"><p>See more of our bathroom installation and renovation projects in our portfolio.</p><a class="button" href="<?php echo esc_url( $portfolio_url ); ?>" target="_blank" rel="noopener">View Our Portfolio →</a></div></div></section>
<section class="wrap ds-faq"><h2>Frequently Asked <em>Questions</em></h2><?php foreach ( $service['faqs'] as $faq ) : ?><details><summary><?php echo esc_html( $faq[0] ); ?></summary><p><?php echo esc_html( $faq[1] ); ?></p></details><?php endforeach; ?></section>
<section class="ds-band"><div class="wrap ds-split"><div><h2><?php echo esc_html( $service['cta'][0] ); ?></h2><?php $paragraphs( array_slice( $service['cta'], 1 ) ); ?><a class="button" href="<?php echo esc_url( $quote_url ); ?>"><?php echo esc_html( $service['button'] ); ?></a> <a href="tel:+447307544544">07307 544 544</a></div><img class="ds-photo" loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/' . ( $is_installation ? 'Modern Navy Vanity Bathroom.png' : $service['image'] ) ) ); ?>" alt=""></div></section>
</main>
<?php get_footer();
