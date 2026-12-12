<?php
/** Shared service layout based on the client's installation designs. */
$is_installation = 'bathroom-installation' === dsm_requested_service_slug();
if ( $is_installation ) {
    $service = require __DIR__ . '/installation-copy.php';
}
$benefits = array(
    array(
    'Full Bathroom Package',
    'We take charge of all key tasks associated with bathroom installation, such as preparatory stage, plumbing, fitting, tiling and finishing.',
),
    array(
    'Knowledgeable Crew',
    'Our installation team has been supported by DSM City Construction Ltd which enables them to provide the most experienced and suitable installation work.',
),
    array(
    'All Jobs Around the Size',
    'We take into account dimensions of your room and fixtures which you prefer to know the requirements to install.',
),
    array(
    'Detailed Discussion of Projects',
    'We talk through the work involved, the materials being used and all associated costs with you before any work begins on your installation.',
),
);
$quote_url = dsm_section_url( '#quote' );
get_header();
?>
<main id="main" class="dsm-service">
<section class="ds-hero wrap ds-split">
    <?php
    $hero_title = $service['title'];
    if ( $is_installation ) {
        $hero_title .= '—';
        $hero_accent = $service['accent'];
    } else {
        // Keep the final service phrase together semantically, without forcing a line break.
        $words = explode( ' ', $hero_title );
        $accent_length = 'showers-wet-rooms' === dsm_requested_service_slug() || 'bathroom-tiling' === dsm_requested_service_slug() ? 3 : 2;
        $hero_accent = implode( ' ', array_splice( $words, -$accent_length ) );
        $hero_title = implode( ' ', $words ) . ' ';
    }
    ?>
    <div><h1><?php echo esc_html( $hero_title ); ?><span class="ds-hero-accent"><?php echo esc_html( $hero_accent ); ?></span></h1>
    <?php if ( ! empty( $service['subtitle'] ) ) : ?><p><strong><?php echo esc_html( $service['subtitle'] ); ?></strong></p><?php endif; ?>
    <p><?php echo esc_html( $service['intro'] ); ?></p>
    <div class="actions"><a class="button" href="<?php echo esc_url( $quote_url ); ?>">Get Your Free Quote →</a><a class="button outline" href="<?php echo esc_url( dsm_section_url( '#projects' ) ); ?>">View Recent Projects</a></div></div>
    <img class="<?php echo $is_installation ? 'ds-art' : 'ds-photo'; ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/' . $service['image'] ) ); ?>" alt="<?php echo esc_attr( $service['image_alt'] ); ?>">
    <ul class="ds-trust"><li>Fully Insured &amp; Certified</li><li>Transparent Fixed Pricing</li><li>5-Year Workmanship Guarantee</li></ul>
</section>
<section class="ds-band"><div class="wrap ds-split"><div><h2><?php echo esc_html( $service['approach_heading'] ); ?></h2><p><?php echo esc_html( $service['approach'] ); ?></p>
<ul class="ds-points"><?php foreach ( $service['points'] as $point ) : ?><li><?php echo esc_html( $point ); ?></li><?php endforeach; ?></ul></div>
<img loading="lazy" class="<?php echo $is_installation ? 'ds-art' : 'ds-photo'; ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/' . $service['secondary_image'] ) ); ?>" alt="<?php echo esc_attr( $service['secondary_alt'] ); ?>"></div></section>
<section class="wrap"><h2><?php echo esc_html( $service['process_heading'] ); ?></h2><p><?php echo esc_html( $service['process_intro'] ); ?></p>
<?php if ( isset( $service['process_note'] ) ) : ?><p class="ds-note"><?php echo esc_html( $service['process_note'] ); ?></p><?php endif; ?>
<ol class="ds-grid ds-steps"><?php foreach ( $service['steps'] as $i => $step ) : ?><li><small>Step <?php echo (int) $i + 1; ?></small><h3><?php echo esc_html( preg_replace( '~^\d+\s*/\s*~', '', $step[0] ) ); ?></h3><p><?php echo esc_html( $step[1] ); ?></p></li><?php endforeach; ?></ol></section>
<section class="ds-band"><div class="wrap"><h2><?php echo esc_html( $service['heading'] ); ?></h2><p><?php echo esc_html( $service['summary'] ); ?></p>
<?php if ( isset( $service['card_note'] ) ) : ?><p class="ds-note"><?php echo esc_html( $service['card_note'] ); ?></p><?php endif; ?>
<?php
// Tiling cards illustrate the individual finish; other grids use their service emblem.
$service_icons = array(
    'bathroom-installation' => 'M2 12h20l-2 6H5z M5 12V5a2 2 0 0 1 4 0 M6 18v2m12-2v2',
    'bathroom-renovation' => 'M4 4h13v6H4z M17 7h3v6l-9 2v5h-3v-7l9-2',
    'showers-wet-rooms' => 'M4 21V6a3 3 0 0 1 6 0 M7 10a4 4 0 0 1 8 0z M8 14v2m4-2v2m4-2v2',
    'bathroom-plumbing' => 'M4 4h6v6h6V7h5v6a3 3 0 0 1-3 3H8a4 4 0 0 1-4-4z',
);
$tile_icons = array(
    'M3 3h18v18H3z M3 9h18M3 15h18M9 3v6m6 0v6m-6 0v6',
    $service_icons['showers-wet-rooms'],
    'm2 14 10-8 10 8-10 7z M7 10l10 8m0-8-10 8',
    'M3 4h8v8H3z M14 3l7 2-2 7-7-2z M3 15h8v6H3z M14 15h7v6h-7z',
    'm4 14 11-10 5 5L9 19l-6 2z M12 7l5 5',
    'm2 8 10-5 10 5-10 5z M3 12l9 5 9-5 M3 16l9 5 9-5',
);
$service_slug = dsm_requested_service_slug();
?>
<div class="ds-grid ds-features">
    <?php foreach ( $service['cards'] as $index => $card ) : ?>
        <article>
            <span class="ds-feature-icon" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                    <path d="<?php echo esc_attr( $service_icons[ $service_slug ] ?? $tile_icons[ $index ] ?? $tile_icons[0] ); ?>"/>
                </svg>
            </span>
            <div>
                <h3><?php echo esc_html( $card[0] ); ?></h3>
                <p><?php echo esc_html( $card[1] ); ?></p>
            </div>
        </article>
    <?php endforeach; ?>
</div></div></section>
<section class="wrap"><h2>Why choose DSM London <em>Bathroom Fitter?</em></h2><p><?php echo esc_html( 'At DSM London Bathroom Fitter, we apply a logical and structured approach to all of our jobs.' ); ?></p><div class="ds-grid"><?php foreach ( $benefits as $benefit ) : ?><article><h3><?php echo esc_html( $benefit[0] ); ?></h3><p><?php echo esc_html( $benefit[1] ); ?></p></article><?php endforeach; ?></div></section>
<section class="ds-band"><div class="wrap ds-split"><div><h2><?php echo $is_installation ? 'Bathroom Installation' : esc_html( get_the_title() ?: 'Bathroom Services' ); ?> <em>Throughout London</em></h2>
<?php foreach ( $service['coverage'] ?? array( 'Tell us your postcode and the work you have in mind. We can confirm availability for your area.' ) as $paragraph ) : ?><p><?php echo esc_html( $paragraph ); ?></p><?php endforeach; ?><a class="button" href="<?php echo esc_url( $quote_url ); ?>">Get Free Quote →</a></div><img class="ds-art" loading="lazy" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/London Skyline with Orange Arches.png' ) ); ?>"></div></section>
<section class="wrap ds-faq"><h2>Frequently Asked <em>Questions</em></h2><?php foreach ( $service['faqs'] as $faq ) : ?><details><summary><?php echo esc_html( $faq[0] ); ?></summary><p><?php echo esc_html( $faq[1] ); ?></p></details><?php endforeach; ?></section>
<section class="ds-band"><div class="wrap ds-split"><div><h2><?php echo esc_html( $service['cta_heading'] ); ?></h2><?php echo wpautop( esc_html( $service['cta_copy'] ) ); ?><a class="button" href="<?php echo esc_url( $quote_url ); ?>">Request a free quote</a> <a href="tel:+447307544544">07307 544 544</a></div><img class="ds-photo" loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/' . ( $is_installation ? 'Modern Navy Vanity Bathroom.png' : $service['image'] ) ) ); ?>" alt=""></div></section>
</main>
<?php get_footer();
