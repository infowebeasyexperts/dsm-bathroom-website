<?php
defined( 'ABSPATH' ) || exit;

function dsm_content_services() {
    return array( 'bathroom-installation', 'bathroom-renovation', 'bathroom-tiling', 'showers-wet-rooms', 'bathroom-plumbing' );
}

function dsm_content_pages() {
    return array_merge( array( 'home', 'header', 'footer' ), dsm_content_services() );
}

function dsm_content_source( $page ) {
    if ( ! in_array( $page, dsm_content_pages(), true ) ) {
        return '';
    }
    ob_start();
    if ( in_array( $page, dsm_content_services(), true ) ) {
        $dsm_preview_slug = $page;
        include get_theme_file_path( 'page-' . $page . '.php' );
    } else {
        include get_theme_file_path( 'content-' . $page . '.php' );
    }
    return ob_get_clean();
}

function dsm_render_shared( $page ) {
    echo dsm_page_content( dsm_content_source( $page ), $page );
}

// Use the same token walk for editor fields and server-side rendering.
// Section-local keys keep unrelated sections independent of markup changes.
function dsm_page_content( $source, $page, &$fields = null ) {
    $saved = get_option( 'dsm_content_' . $page, array() );
    $service = in_array( $page, dsm_content_services(), true );
    $home = $service ? get_option( 'dsm_content_home', array() ) : $saved;
    if ( null === $fields && ! $saved && ! $home ) {
        return $source;
    }
    if ( ! method_exists( 'WP_HTML_Tag_Processor', 'set_modifiable_text' ) ) {
        return $source;
    }

    $html = new WP_HTML_Tag_Processor( $source );
    $group = $page;
    $number = 0;
    $counts = array();
    $tag = '';
    $labels = array( 'H1'=>'Page heading', 'H2'=>'Heading', 'H3'=>'Subheading', 'A'=>'Link text',
        'SUMMARY'=>'Summary', 'BUTTON'=>'Button', 'OPTION'=>'Service option', 'LABEL'=>'Form label',
        'STRONG'=>'Title', 'LI'=>'List item', 'P'=>'Paragraph', 'EM'=>'Accent', 'SMALL'=>'Small print' );

    $field = static function ( $kind, $label, $default ) use ( &$group, &$counts, &$fields, $saved, $home, $service ) {
        $prefix = $group . ':' . $kind;
        $counts[ $prefix ] = ( $counts[ $prefix ] ?? 0 ) + 1;
        $key = $prefix . ':' . $counts[ $prefix ];
        $portfolio = 'projects' === $group;
        $values = $portfolio ? $home : $saved;
        $value = $values[ $key ] ?? $default;
        if ( in_array( $kind, array( 'href', 'src', 'credit-url' ), true ) ) {
            $value = dsm_content_url( $value );
        }
        if ( is_array( $fields ) && ! ( $service && $portfolio ) ) {
            $fields[ $key ] = compact( 'group', 'kind', 'label', 'default', 'value' );
        }
        return $value;
    };

    while ( $html->next_token() ) {
        if ( '#text' === $html->get_token_type() ) {
            $raw = $html->get_modifiable_text();
            $text = trim( $raw );
            if ( '' === $text || 'SVG' === $tag ) {
                continue;
            }
            $value = $field( 'text', $labels[ $tag ] ?? 'Text', $text );
            if ( $value !== $text ) {
                $html->set_modifiable_text( substr_replace( $raw, $value, strpos( $raw, $text ), strlen( $text ) ) );
            }
            continue;
        }
        if ( '#tag' !== $html->get_token_type() ) {
            continue;
        }
        $tag = $html->get_tag();
        if ( $html->is_tag_closer() ) {
            if ( 'SECTION' === $tag ) {
                $group = $page;
            }
            $tag = '';
            continue;
        }
        if ( 'SECTION' === $tag ) {
            ++$number;
            $group = $html->get_attribute( 'id' ) ?: ( 1 === $number ? 'hero' : 'section-' . $number );
            if ( 'service-portfolio' === $group ) {
                $group = 'projects';
            }
        }
        $attrs = array( 'aria-label'=>'Accessible label', 'placeholder'=>'Placeholder', 'title'=>'Tooltip' );
        if ( 'IMG' === $tag ) {
            $attrs = array( 'src'=>'Image', 'alt'=>'Image description' ) + $attrs;
        } elseif ( 'A' === $tag ) {
            $attrs['href'] = 'Link destination';
        }
        foreach ( $attrs as $attr => $label ) {
            $original = $html->get_attribute( $attr );
            if ( ! is_string( $original ) ) {
                continue;
            }
            // Keep the existing footer link keys stable when adding the credit.
            if ( 'href' === $attr && $html->has_class( 'footer-credit' ) ) {
                $value = $field( 'credit-url', 'Managed by — website URL', $original );
            } else {
                $value = $field( $attr, $label, $original );
            }
            if ( $value !== $original ) {
                $html->set_attribute( $attr, $value );
            }
        }
    }
    return $html->get_updated_html();
}

add_action( 'admin_menu', function () {
    $hook = add_menu_page( 'DSM Content', 'DSM Content', 'edit_theme_options', 'dsm-content', 'dsm_content_admin', 'dashicons-edit-page', 26 );
    add_action( 'load-' . $hook, function () {
        wp_enqueue_media();
        wp_enqueue_script( 'dsm-editor', get_theme_file_uri( 'assets/content-editor.js' ), array( 'media-editor' ), filemtime( __DIR__ . '/assets/content-editor.js' ), true );
    } );
} );

function dsm_content_admin() {
    if ( ! current_user_can( 'edit_theme_options' ) ) {
        wp_die( 'Access denied.' );
    }
    $page = sanitize_key( $_GET['screen_id'] ?? 'home' );
    if ( ! in_array( $page, dsm_content_pages(), true ) ) {
        wp_die( 'Unknown page.' );
    }
    if ( ! method_exists( 'WP_HTML_Tag_Processor', 'set_modifiable_text' ) ) {
        wp_die( 'Update WordPress to enable HTML text editing.' );
    }
    $fields = array();
    dsm_page_content( dsm_content_source( $page ), $page, $fields );
    $option = 'dsm_content_' . $page;
    if ( isset( $_POST['dsm_complete'] ) ) {
        check_admin_referer( $option );
        $input = wp_unslash( $_POST['content_fields'] ?? array() );
        $changes = array();
        $error = false;
        foreach ( $fields as $key => &$item ) {
            if ( ! isset( $input[ $key ] ) || ! is_string( $input[ $key ] ) ) {
                $error = true;
                break;
            }
            $value = trim( $input[ $key ] );
            if ( $value === $item['default'] ) {
                $item['value'] = $value;
                continue;
            }
            if ( in_array( $item['kind'], array( 'href', 'src', 'credit-url' ), true ) ) {
                $protocols = 'src' === $item['kind'] ? array( 'https', 'http' ) : array( 'http', 'https', 'tel', 'mailto' );
                $value = esc_url_raw( $value, $protocols );
                if ( ! $value || ( 'src' === $item['kind'] && ! preg_match( '~^https?://~i', $value ) ) ) {
                    $error = true;
                    break;
                }
            } else {
                $value = sanitize_textarea_field( $value );
            }
            $item['value'] = $changes[ $key ] = $value;
        }
        unset( $item );
        if ( ! $error && ! update_option( $option, $changes, false ) && get_option( $option ) !== $changes ) {
            $error = true;
        }
        echo $error ? '<div class="notice notice-error"><p>Not saved. Check links, image URLs and missing fields.</p></div>' : '<div class="notice notice-success"><p>Changes saved.</p></div>';
    }
    $url = admin_url( 'admin.php?page=dsm-content' );
    $view = in_array( $page, dsm_content_services(), true ) ? dsm_service_url( $page ) : home_url( '/' );
    ?>
    <div class="wrap" id="dsm-editor">
    <h1>DSM Content <a class="page-title-action" target="_blank" rel="noopener" href="<?php echo esc_url( $view ); ?>">View page ↗</a></h1>
    <nav class="nav-tab-wrapper">
    <?php foreach ( dsm_content_pages() as $slug ) : ?>
        <a class="nav-tab <?php echo $slug === $page ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'screen_id', $slug, $url ) ); ?>"><?php echo esc_html( ucwords( str_replace( '-', ' ', $slug ) ) ); ?></a>
    <?php endforeach; ?>
    </nav>
    <p>Header and footer apply site-wide. Edit the shared portfolio under Home → Projects. Change link text and destination separately.</p>
    <form method="post">
    <?php wp_nonce_field( $option ); ?>
    <div style="position:sticky;top:32px;background:#f0f0f1;padding:12px 0;z-index:2">
        <button class="button button-primary">Save changes</button>
        <input type="search" placeholder="Find text or sections" aria-label="Find text or sections">
    </div>
    <?php
    $groups = array();
    foreach ( $fields as $key => $item ) {
        $groups[ $item['group'] ][ $key ] = $item;
    }
    foreach ( $groups as $group => $items ) :
        $heading = ucwords( str_replace( '-', ' ', $group ) );
        foreach ( $items as $item ) {
            if ( 'Heading' === $item['label'] ) {
                $heading .= ' — ' . wp_trim_words( $item['value'], 9 );
                break;
            }
        }
        ?>
        <details style="background:white;border:1px solid #ccd0d4;margin:8px 0;padding:16px;max-width:960px">
        <summary style="cursor:pointer;font-size:16px;font-weight:600"><?php echo esc_html( $heading ); ?></summary>
        <?php foreach ( $items as $key => $item ) : ?>
            <div class="dsm-row" style="padding:12px 0;border-top:1px solid #eee;margin-top:12px">
                <label for="<?php echo esc_attr( $key ); ?>"><strong><?php echo esc_html( $item['label'] ); ?></strong></label>
                <button type="button" class="button-link dsm-reset" style="float:right">Restore default</button>
                <?php if ( 'src' === $item['kind'] ) : ?>
                    <img style="display:block;max-width:220px;max-height:140px;margin:10px 0" src="<?php echo esc_url( $item['value'] ); ?>" alt="">
                    <button type="button" class="button dsm-image">Choose image</button>
                <?php endif; ?>
                <textarea style="display:block;width:100%;margin-top:6px" rows="<?php echo min( 8, max( 1, ceil( strlen( $item['value'] ) / 90 ) ) ); ?>" id="<?php echo esc_attr( $key ); ?>" name="content_fields[<?php echo esc_attr( $key ); ?>]" data-default="<?php echo esc_attr( $item['default'] ); ?>"><?php echo esc_textarea( $item['value'] ); ?></textarea>
            </div>
        <?php endforeach; ?>
        </details>
    <?php endforeach; ?>
    <input type="hidden" name="dsm_complete" value="1">
    </form></div>
    <?php
}
