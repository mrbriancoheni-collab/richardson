<?php
/**
 * Richardson Fire Protection — functions.php
 * Theme setup, asset enqueueing, nav menus, and helpers.
 */

// ─── Location Data ───────────────────────────────────────────────────────────
require get_template_directory() . '/inc/location-data.php';

// ─── SEO Module ─────────────────────────────────────────────────────────────
require get_template_directory() . '/inc/seo.php';

// ─── Sitemap ─────────────────────────────────────────────────────────────────
require get_template_directory() . '/inc/sitemap.php';

// ─── Slug → template map (single source of truth) ────────────────────────────
function rfp_get_slug_map() {
    return [
        'services'                               => 'page-services.php',
        'commercial'                             => 'page-commercial.php',
        'industrial'                             => 'page-industrial.php',
        'residential'                            => 'page-residential.php',
        'fire-pump'                              => 'page-fire-pump.php',
        'emergency-repair'                       => 'page-emergency-repair.php',
        'inspection-testing'                     => 'page-inspection-testing.php',
        'nfpa-13-fire-sprinkler-guide'           => 'nfpa13-guide.php',
        'how-fire-sprinklers-work'               => 'how-fire-sprinklers-work.php',
        'fire-pump-installation-guide'           => 'fire-pump-guide.php',
        'fire-sprinkler-installation-timeline'   => 'fire-sprinkler-installation-timeline.php',
        'nfpa-25-inspection-guide'               => 'nfpa25.php',
        'nfpa-13r-vs-13-apartment-sprinklers'    => '13r-vs-13.php',
        'high-piled-storage-fire-code'           => 'high-piled.php',
        'ca-fire-code-2025'                      => 'ca-fire-code-2025.php',
        'wui-sprinklers'                         => 'wui-sprinklers.php',
        'permit-guide-sacramento'                => 'permit-guide-sacramento.php',
        'esfr-vs-in-rack'                        => 'esfr-vs-in-rack.php',
        'commercial-sprinkler-system'            => 'commercial-sprinkler-system.php',
        'multifamily-fire-sprinkler-system'      => 'multifamily-fire-sprinkler-system.php',
        'fire-sprinkler-repair'                  => 'fire-sprinkler-repair.php',
        'fire-protection-services'               => 'fire-protection-services.php',
        'industrial-sprinkler-system'            => 'industrial-sprinkler-system.php',
        'warehouse-fire-sprinkler-system'        => 'warehouse-fire-sprinkler-system.php',
        'fire-sprinkler-retrofit'                => 'fire-sprinkler-retrofit.php',
        'fire-sprinkler-installation'            => 'fire-sprinkler-installation.php',
        'fire-sprinkler-system-design'           => 'fire-sprinkler-design.php',
        'tenant-improvement-fire-sprinklers'     => 'ti-fire-sprinklers.php',
        'wet-pipe-vs-dry-pipe-sprinklers'        => 'wet-dry-pipe-guide.php',
        'restaurant-fire-sprinkler-requirements' => 'restaurant-fire-sprinklers.php',
        'mixed-use-fire-protection'              => 'mixed-use-fire-protection.php',
        'nfpa-13d-residential-fire-sprinklers'   => 'nfpa13d-guide.php',
        'fire-sprinkler-inspection-cost'         => 'inspection-cost-guide.php',
        'fire-sprinkler-coordination-guide'      => 'construction-coordination-guide.php',
        'pre-action-fire-sprinkler-systems'      => 'pre-action-sprinklers.php',
        'fire-sprinkler-backflow-preventer'      => 'backflow-preventer-guide.php',
        'fire-sprinkler-shop-drawings'           => 'shop-drawings-guide.php',
        'about'                                  => 'page-about.php',
        'contact'                                => 'page-contact.php',
        'ahj-comparison'                         => 'page-ahj-comparison.php',
        'blog'                                   => 'page-blog-index.php',
        'resources'                              => 'page-blog-index.php',
        'fire-protection-resources'              => 'page-blog-index.php',
        'cost-guide'                             => 'page-cost-guide.php',
        'fire-sprinkler-cost-guide'              => 'page-cost-guide.php',
        'licenses'                               => 'page-licenses.php',
        'about-licenses'                         => 'page-licenses.php',
        'accessibility'                          => 'page-accessibility.php',
        'terms-of-service'                       => 'page-terms.php',
        'locations'                              => 'page-locations.php',
        'portfolio'                              => 'page-portfolio.php',
        // Alias: old URL that circulates in links/sitemaps
        'estimate-fire-sprinkler-fire-pump-installation-timeline' => 'fire-sprinkler-installation-timeline.php',
    ];
}

// ─── Auto-route pages to custom templates by slug (real WP pages) ────────────
add_filter( 'template_include', function( $template ) {
    if ( ! is_singular( 'page' ) ) return $template;
    $post = get_queried_object();

    if ( ! empty( $post->post_parent ) ) {
        $parent      = get_post( $post->post_parent );
        $parent_slug = $parent ? $parent->post_name : '';

        $city_slugs    = array_keys( rfp_all_locations() );
        $service_slugs = [
            'commercial', 'industrial', 'residential',
            'fire-pump-design', 'fire-pump-installation', 'fire-pump-repair', 'fire-pump-testing',
        ];
        if ( in_array( $parent_slug, $city_slugs, true ) && in_array( $post->post_name, $service_slugs, true ) ) {
            $tpl = get_template_directory() . '/page-city-service.php';
            if ( file_exists( $tpl ) ) return $tpl;
        }

        if ( 'locations' === $parent_slug ) {
            $city_tpl = get_template_directory() . '/page-location.php';
            if ( file_exists( $city_tpl ) ) return $city_tpl;
        }
    }

    $slug_map = rfp_get_slug_map();
    if ( isset( $slug_map[ $post->post_name ] ) ) {
        $tpl = get_template_directory() . '/' . $slug_map[ $post->post_name ];
        if ( file_exists( $tpl ) ) return $tpl;
    }

    // Top-level city slug page (no parent in WP hierarchy)
    if ( in_array( $post->post_name, array_keys( rfp_all_locations() ), true ) ) {
        $tpl = get_template_directory() . '/page-location.php';
        if ( file_exists( $tpl ) ) return $tpl;
    }

    return $template;
} );

// ─── Virtual page routing: serve templates for slugs without WP pages ────────
// Fires on 404, intercepts requests matching known slugs, serves them as 200.
// 301 redirects for WP-auto-suffixed duplicate pages (e.g. slug-2)
add_action( 'template_redirect', function () {
    if ( ! is_page() ) return;
    $post = get_queried_object();
    if ( ! $post ) return;
    $dupes = [
        'fire-sprinkler-installation-2'      => '/fire-sprinkler-installation/',
        'industrial-sprinkler-system-2'      => '/industrial-sprinkler-system/',
        'warehouse-fire-sprinkler-system-2'  => '/warehouse-fire-sprinkler-system/',
    ];
    if ( isset( $dupes[ $post->post_name ] ) ) {
        wp_redirect( home_url( $dupes[ $post->post_name ] ), 301 );
        exit;
    }
}, 1 );

add_action( 'template_redirect', 'rfp_virtual_page_routing', 1 );
function rfp_virtual_page_routing() {
    if ( ! is_404() ) return;

    $uri     = trim( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' );
    $parts   = array_values( array_filter( explode( '/', $uri ) ) );
    if ( empty( $parts ) ) return;

    $tpl_dir     = get_template_directory();
    $tpl_path    = null;
    $post_slug   = $parts[ count( $parts ) - 1 ];

    $city_slugs    = array_keys( rfp_all_locations() );
    $service_slugs = [ 'commercial', 'industrial', 'residential', 'fire-pump-design', 'fire-pump-installation', 'fire-pump-repair', 'fire-pump-testing' ];

    if ( count( $parts ) === 1 ) {
        // Top-level slug: /pre-action-fire-sprinkler-systems/ etc.
        $map = rfp_get_slug_map();
        if ( isset( $map[ $parts[0] ] ) ) {
            $tpl_path = $tpl_dir . '/' . $map[ $parts[0] ];
        } elseif ( in_array( $parts[0], $city_slugs, true ) ) {
            // Top-level city slug: /napa/, /san-jose/, /concord/ etc.
            $tpl_path = $tpl_dir . '/page-location.php';
        }
    } elseif ( count( $parts ) === 2 && 'locations' === $parts[0] && in_array( $parts[1], $city_slugs, true ) ) {
        // /locations/sacramento/
        $tpl_path = $tpl_dir . '/page-location.php';
    } elseif ( count( $parts ) === 3 && 'locations' === $parts[0] && in_array( $parts[1], $city_slugs, true ) && in_array( $parts[2], $service_slugs, true ) ) {
        // /locations/sacramento/commercial/
        $tpl_path = $tpl_dir . '/page-city-service.php';
    } elseif ( count( $parts ) === 2 && in_array( $parts[0], $city_slugs, true ) && in_array( $parts[1], $service_slugs, true ) ) {
        // /sacramento/commercial/ (direct city+service URL)
        $tpl_path = $tpl_dir . '/page-city-service.php';
    }

    if ( ! $tpl_path || ! file_exists( $tpl_path ) ) return;

    // Inject a minimal WP_Post so get_queried_object() / $post->post_name work
    global $post, $wp_query;
    $post = new WP_Post( (object) [
        'ID'           => 0,
        'post_title'   => '',
        'post_name'    => $post_slug,
        'post_status'  => 'publish',
        'post_type'    => 'page',
        'post_parent'  => 0,
        'post_content' => '',
        'post_excerpt' => '',
        'filter'       => 'raw',
    ] );
    $wp_query->is_404            = false;
    $wp_query->is_page           = true;
    $wp_query->is_singular       = true;
    $wp_query->queried_object    = $post;
    $wp_query->queried_object_id = 0;

    status_header( 200 );
    nocache_headers();
    include $tpl_path;
    exit;
}

// ─── Admin Trigger: Bulk-create city+service pages via browser ───────────────
// Visit /?rfp_create_pages=1 as a logged-in admin to create all 21 pages.

add_action( 'init', 'rfp_maybe_create_city_service_pages' );

function rfp_maybe_create_city_service_pages() {
    if ( ! isset( $_GET['rfp_create_pages'] ) || '1' !== $_GET['rfp_create_pages'] ) return;
    if ( ! current_user_can( 'manage_options' ) ) return;

    $service_titles = [
        'commercial'             => 'Commercial Fire Protection in %s',
        'industrial'             => 'Industrial Fire Protection in %s',
        'residential'            => 'Multifamily Fire Protection in %s',
        'fire-pump-design'       => 'Fire Pump Design in %s',
        'fire-pump-installation' => 'Fire Pump Installation in %s',
        'fire-pump-repair'       => 'Fire Pump Repair in %s',
        'fire-pump-testing'      => 'Fire Pump Testing in %s',
    ];

    $created = 0;
    $skipped = 0;
    $errors  = [];

    foreach ( rfp_all_locations() as $city_slug => $loc ) {
        $city_name = $loc['name'];
        $city_page = get_page_by_path( $city_slug );
        if ( ! $city_page ) {
            $errors[] = "City page not found for slug: {$city_slug}";
            continue;
        }
        foreach ( $service_titles as $svc_slug => $title_pattern ) {
            $existing = get_page_by_path( $city_slug . '/' . $svc_slug );
            if ( $existing && $existing->post_parent === $city_page->ID ) {
                $skipped++;
                continue;
            }
            $page_id = wp_insert_post( [
                'post_title'  => sprintf( $title_pattern, $city_name ),
                'post_name'   => $svc_slug,
                'post_status' => 'publish',
                'post_type'   => 'page',
                'post_parent' => $city_page->ID,
                'post_content'=> '',
                'post_author' => 1,
            ], true );
            if ( is_wp_error( $page_id ) ) {
                $errors[] = "Error creating {$city_slug}/{$svc_slug}: " . $page_id->get_error_message();
            } else {
                $created++;
            }
        }
    }

    $msg = "rfp_pages_created={$created}&rfp_skipped={$skipped}&rfp_errors=" . count( $errors );
    wp_safe_redirect( admin_url( 'edit.php?post_type=page&' . $msg ) );
    exit;
}

// ─── Blog Categories (seed on after_switch_theme) ────────────────────────────
// These categories target the GC / developer ICP reading the blog.
add_action( 'after_switch_theme', 'rfp_seed_categories' );
function rfp_seed_categories() {
    $categories = [
        [
            'name'        => 'Code & Compliance',
            'slug'        => 'code-compliance',
            'description' => 'NFPA code updates, California Title 19 changes, AHJ bulletins, and what they mean for your next project.',
        ],
        [
            'name'        => 'New Construction',
            'slug'        => 'new-construction',
            'description' => 'Fire sprinkler design and installation tips for ground-up commercial, industrial, and multifamily construction projects.',
        ],
        [
            'name'        => 'Multifamily & Developers',
            'slug'        => 'multifamily-developers',
            'description' => 'NFPA 13R/13D guidance, development checklists, and fire protection considerations for apartment and condo developers.',
        ],
        [
            'name'        => 'General Contractor Resources',
            'slug'        => 'general-contractor-resources',
            'description' => 'Scheduling guides, scope-of-work tips, pre-construction checklists, and sub coordination advice for GCs.',
        ],
        [
            'name'        => 'Inspections & Maintenance',
            'slug'        => 'inspections-maintenance',
            'description' => 'Annual inspection requirements, NFPA 25 guidance, and maintenance best practices for building owners and property managers.',
        ],
        [
            'name'        => 'Project Spotlights',
            'slug'        => 'project-spotlights',
            'description' => 'Behind-the-scenes look at completed commercial, industrial, and multifamily fire protection projects across Sacramento.',
        ],
    ];

    foreach ( $categories as $cat ) {
        if ( ! term_exists( $cat['slug'], 'category' ) ) {
            wp_insert_term( $cat['name'], 'category', [
                'slug'        => $cat['slug'],
                'description' => $cat['description'],
            ] );
        }
    }
}

// ─── Theme Setup ────────────────────────────────────────────────────────────

function rfp_setup() {
    // Let WordPress manage the <title> tag
    add_theme_support( 'title-tag' );

    // Featured images on posts/pages
    add_theme_support( 'post-thumbnails' );

    // HTML5 markup for core elements
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list',
        'gallery', 'caption', 'style', 'script',
    ] );

    // Custom logo support
    add_theme_support( 'custom-logo', [
        'height'      => 110,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    // Selective refresh for widgets in Customizer
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Register navigation menu locations
    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'richardson-fp' ),
        'footer'  => __( 'Footer Navigation',  'richardson-fp' ),
    ] );
}
add_action( 'after_setup_theme', 'rfp_setup' );

// ─── Enqueue Styles & Scripts ────────────────────────────────────────────────

function rfp_enqueue_assets() {
    // filemtime() versions — any file save immediately busts browser/CDN cache.
    $css_ver = filemtime( get_template_directory() . '/css/style.css' );
    $js_ver  = filemtime( get_template_directory() . '/js/main.js' );

    // Google Fonts
    wp_enqueue_style(
        'rfp-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Oswald:wght@400;500;600;700&display=swap',
        [],
        null
    );

    // Font Awesome — solid + regular subsets only (omit brands/duotone/light/thin)
    wp_enqueue_style(
        'rfp-font-awesome-base',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/fontawesome.min.css',
        [],
        '6.5.0'
    );
    wp_enqueue_style(
        'rfp-font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/solid.min.css',
        [ 'rfp-font-awesome-base' ],
        '6.5.0'
    );
    wp_enqueue_style(
        'rfp-font-awesome-regular',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/regular.min.css',
        [ 'rfp-font-awesome-base' ],
        '6.5.0'
    );

    // Main stylesheet
    wp_enqueue_style(
        'rfp-style',
        get_template_directory_uri() . '/css/style.css',
        [ 'rfp-google-fonts', 'rfp-font-awesome-base', 'rfp-font-awesome', 'rfp-font-awesome-regular' ],
        $css_ver
    );

    // Main JavaScript (footer)
    wp_enqueue_script(
        'rfp-main',
        get_template_directory_uri() . '/js/main.js',
        [],
        $js_ver,
        true
    );

    // Pass site URL to JS for any dynamic links
    wp_localize_script( 'rfp-main', 'rfpData', [
        'homeUrl' => esc_url( home_url( '/' ) ),
        'ajaxUrl' => esc_url( admin_url( 'admin-ajax.php' ) ),
        'nonce'   => wp_create_nonce( 'rfp_contact' ),
    ] );
}
add_action( 'wp_enqueue_scripts', 'rfp_enqueue_assets' );

// ─── Remove unused WordPress default render-blocking assets ─────────────────
add_action( 'wp_enqueue_scripts', function () {
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'global-styles' );
    wp_dequeue_style( 'classic-theme-styles' );
}, 100 );
remove_action( 'wp_head',             'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles',     'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles',  'print_emoji_styles' );

// ─── Non-blocking external CSS (Google Fonts + Font Awesome) ────────────────
add_filter( 'style_loader_tag', function ( $html, $handle ) {
    if ( ! in_array( $handle, [ 'rfp-google-fonts', 'rfp-font-awesome-base', 'rfp-font-awesome', 'rfp-font-awesome-regular' ], true ) ) {
        return $html;
    }
    $async = str_replace( "media='all'", "media='print' onload=\"this.media='all'\"", $html );
    return $async . '<noscript>' . $html . '</noscript>' . "\n";
}, 10, 2 );

// ─── Site Image URLs ─────────────────────────────────────────────────────────

/**
 * Logo — white version for dark backgrounds (nav, footer).
 * Change the path here if the upload location ever changes.
 */
function rfp_logo_url() {
    return site_url( '/wp-content/uploads/2026/02/cropped-richardson-fire-protection-logo-w-small.png' );
}

/** Hero / parallax background — full-width section backdrop. */
function rfp_bg_img_url() {
    return site_url( '/wp-content/uploads/2026/02/richardson-fire-protection-paralax.jpg' );
}

/** Truck / team photo — About sections and blog post fallback. */
function rfp_truck_img_url() {
    return site_url( '/wp-content/uploads/2026/02/richardson-truck.jpg' );
}

// ─── Navigation ──────────────────────────────────────────────────────────────

/**
 * Add nav-link class to all primary menu anchor tags.
 */
function rfp_nav_link_attributes( $atts, $item, $args ) {
    if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
        $classes         = isset( $atts['class'] ) ? $atts['class'] . ' nav-link' : 'nav-link';
        $atts['class']   = $classes;
    }
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'rfp_nav_link_attributes', 10, 3 );

/**
 * Fallback nav rendered when no primary menu has been assigned in WP admin.
 */
function rfp_fallback_nav() {
    $home = home_url( '/' );
    ?>
    <ul id="navLinks" class="nav-links">
        <li><a href="<?php echo esc_url( home_url( '/services/' ) );    ?>" class="nav-link">Services</a></li>
        <li><a href="<?php echo esc_url( home_url( '/commercial/' ) );  ?>" class="nav-link">Commercial</a></li>
        <li><a href="<?php echo esc_url( home_url( '/industrial/' ) );  ?>" class="nav-link">Industrial</a></li>
        <li><a href="<?php echo esc_url( home_url( '/residential/' ) ); ?>" class="nav-link">Residential</a></li>
        <li><a href="<?php echo esc_url( home_url( '/locations/' ) );   ?>" class="nav-link">Locations</a></li>
        <li><a href="<?php echo esc_url( home_url( '/contact/' ) );     ?>" class="nav-link">Contact</a></li>
    </ul>
    <?php
}

// ─── Content Helpers ─────────────────────────────────────────────────────────

/** Trim excerpt length. */
function rfp_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'rfp_excerpt_length' );

/** Remove the default "[…]" more string. */
function rfp_excerpt_more( $more ) {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'rfp_excerpt_more' );

// ─── Widget Areas ────────────────────────────────────────────────────────────

function rfp_widgets_init() {
    register_sidebar( [
        'name'          => __( 'Blog Sidebar', 'richardson-fp' ),
        'id'            => 'sidebar-blog',
        'description'   => __( 'Widgets shown on blog post pages.', 'richardson-fp' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ] );
}
add_action( 'widgets_init', 'rfp_widgets_init' );

// ─── Comment Callback ────────────────────────────────────────────────────────

/**
 * Custom comment template used by comments.php.
 * Renders each comment with branded avatar and styling.
 *
 * @param WP_Comment $comment
 * @param array      $args
 * @param int        $depth
 */
function rfp_comment( $comment, $args, $depth ) {
    $initials = strtoupper( substr( $comment->comment_author, 0, 2 ) );
    ?>
    <li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'rfp-comment' ); ?>>
      <article style="display: flex; gap: 1.25rem; padding: 1.5rem 0; border-bottom: 1px solid #f0f0f0;">
        <div style="width: 48px; height: 48px; border-radius: 50%; background: #1a1a1a; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1rem; flex-shrink: 0;">
          <?php echo esc_html( $initials ); ?>
        </div>
        <div style="flex: 1;">
          <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem; flex-wrap: wrap;">
            <strong style="font-size: 0.95rem;"><?php echo esc_html( $comment->comment_author ); ?></strong>
            <time style="font-size: 0.8rem; color: #9ca3af;" datetime="<?php comment_date( 'c' ); ?>">
              <?php comment_date( 'F j, Y' ); ?>
            </time>
            <?php comment_reply_link( array_merge( $args, [
                'reply_text' => '<i class="fa-solid fa-reply"></i> Reply',
                'depth'      => $depth,
                'max_depth'  => $args['max_depth'],
            ] ) ); ?>
          </div>
          <?php if ( '0' === $comment->comment_approved ) : ?>
            <p style="font-size: 0.8rem; color: #f59e0b; background: #fef3c7; padding: 0.35rem 0.75rem; border-radius: 4px; display: inline-block; margin-bottom: 0.5rem;">
              <i class="fa-solid fa-clock"></i> Your comment is awaiting moderation.
            </p>
          <?php endif; ?>
          <div style="font-size: 0.95rem; color: #374151; line-height: 1.65;">
            <?php comment_text(); ?>
          </div>
        </div>
      </article>
    </li>
    <?php
}

// ─── AJAX: Contact Form Handler ──────────────────────────────────────────────

function rfp_handle_contact() {
    check_ajax_referer( 'rfp_contact', 'rfp_nonce' );

    $first_name   = sanitize_text_field(    $_POST['firstName']     ?? '' );
    $last_name    = sanitize_text_field(    $_POST['lastName']      ?? '' );
    $email        = sanitize_email(         $_POST['email']         ?? '' );
    $phone        = sanitize_text_field(    $_POST['phone']         ?? '' );
    $service_type = sanitize_text_field(    $_POST['serviceType']   ?? '' );
    $message      = sanitize_textarea_field($_POST['message']       ?? '' );
    $city         = sanitize_text_field(    $_POST['location_city'] ?? '' );

    if ( empty( $first_name ) || empty( $last_name ) || empty( $email ) || empty( $service_type ) ) {
        wp_send_json_error( [ 'message' => 'Please fill in all required fields.' ] );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => 'Please enter a valid email address.' ] );
    }

    $to      = 'Chris@Richardsonfirepro.com';
    $subject = 'New Quote Request — Richardson Fire Protection';
    $city_line = $city ? "City: {$city}\n" : '';
    $body    = sprintf(
        "Name: %s %s\nEmail: %s\nPhone: %s\nService: %s\n%s\nMessage:\n%s",
        $first_name, $last_name, $email, $phone, $service_type, $city_line, $message
    );
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $email,
    ];

    $sent = wp_mail( $to, $subject, $body, $headers );

    if ( $sent ) {
        wp_send_json_success( [ 'message' => 'Message received!' ] );
    } else {
        wp_send_json_error( [ 'message' => 'Unable to send. Please call us directly.' ] );
    }
}
add_action( 'wp_ajax_nopriv_rfp_contact', 'rfp_handle_contact' );
add_action( 'wp_ajax_rfp_contact',        'rfp_handle_contact' );
