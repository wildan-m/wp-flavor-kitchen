<?php
/**
 * Flavor Kitchen Theme Functions
 *
 * Core theme setup, enqueue scripts/styles, register menus and widget areas,
 * custom post types, contact form handler, REST API endpoints, and schema markup.
 *
 * @package FlavorKitchen
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'FK_VERSION', '1.0.0' );
define( 'FK_DIR', get_template_directory() );
define( 'FK_URI', get_template_directory_uri() );

/* --------------------------------------------------------------------------
 * 1. Theme Setup
 * ----------------------------------------------------------------------- */

add_action( 'after_setup_theme', 'fk_theme_setup' );

function fk_theme_setup() {
    // Enable translation support
    load_theme_textdomain( 'flavor-kitchen', FK_DIR . '/languages' );

    // Let WordPress manage the <title> tag
    add_theme_support( 'title-tag' );

    // Featured images on posts and pages
    add_theme_support( 'post-thumbnails' );
    add_image_size( 'fk-menu-thumb', 400, 400, true );
    add_image_size( 'fk-hero', 1920, 1080, true );

    // Custom logo support
    add_theme_support( 'custom-logo', array(
        'height'      => 96,
        'width'       => 250,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // HTML5 markup for core components
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'flavor-kitchen' ),
        'footer'  => esc_html__( 'Footer Menu', 'flavor-kitchen' ),
    ) );
}

/* --------------------------------------------------------------------------
 * 2. Enqueue Styles & Scripts
 * ----------------------------------------------------------------------- */

add_action( 'wp_enqueue_scripts', 'fk_enqueue_assets' );

function fk_enqueue_assets() {
    // Google Fonts — Playfair Display + Inter
    wp_enqueue_style(
        'fk-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap',
        array(),
        null
    );

    // Main theme stylesheet
    wp_enqueue_style(
        'fk-style',
        get_stylesheet_uri(),
        array( 'fk-google-fonts' ),
        FK_VERSION
    );

    // Front-end JavaScript (navigation toggle, form handling, menu filtering)
    wp_enqueue_script(
        'fk-main',
        FK_URI . '/assets/js/main.js',
        array(),
        FK_VERSION,
        true
    );

    // Pass data to the front-end script
    wp_localize_script( 'fk-main', 'fkData', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'restUrl' => rest_url( 'flavor-kitchen/v1/' ),
        'nonce'   => wp_create_nonce( 'fk_nonce' ),
    ) );
}

/* --------------------------------------------------------------------------
 * 3. Widget Areas
 * ----------------------------------------------------------------------- */

add_action( 'widgets_init', 'fk_register_sidebars' );

function fk_register_sidebars() {
    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 1', 'flavor-kitchen' ),
        'id'            => 'footer-1',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 2', 'flavor-kitchen' ),
        'id'            => 'footer-2',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );
}

/* --------------------------------------------------------------------------
 * 4. Custom Post Type: Menu Items
 * ----------------------------------------------------------------------- */

add_action( 'init', 'fk_register_menu_item_cpt' );

function fk_register_menu_item_cpt() {
    $labels = array(
        'name'               => esc_html__( 'Menu Items', 'flavor-kitchen' ),
        'singular_name'      => esc_html__( 'Menu Item', 'flavor-kitchen' ),
        'add_new'            => esc_html__( 'Add Menu Item', 'flavor-kitchen' ),
        'add_new_item'       => esc_html__( 'Add New Menu Item', 'flavor-kitchen' ),
        'edit_item'          => esc_html__( 'Edit Menu Item', 'flavor-kitchen' ),
        'view_item'          => esc_html__( 'View Menu Item', 'flavor-kitchen' ),
        'all_items'          => esc_html__( 'All Menu Items', 'flavor-kitchen' ),
        'search_items'       => esc_html__( 'Search Menu Items', 'flavor-kitchen' ),
        'not_found'          => esc_html__( 'No menu items found.', 'flavor-kitchen' ),
        'not_found_in_trash' => esc_html__( 'No menu items found in Trash.', 'flavor-kitchen' ),
    );

    register_post_type( 'fk_menu_item', array(
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => false,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-food',
        'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
        'rewrite'      => array( 'slug' => 'menu-item' ),
    ) );

    // Menu category taxonomy
    register_taxonomy( 'fk_menu_category', 'fk_menu_item', array(
        'labels'       => array(
            'name'          => esc_html__( 'Menu Categories', 'flavor-kitchen' ),
            'singular_name' => esc_html__( 'Menu Category', 'flavor-kitchen' ),
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => array( 'slug' => 'menu-category' ),
    ) );
}

/* --------------------------------------------------------------------------
 * 5. Menu Item Meta Box (Price, Tags)
 * ----------------------------------------------------------------------- */

add_action( 'add_meta_boxes', 'fk_add_menu_item_meta_boxes' );

function fk_add_menu_item_meta_boxes() {
    add_meta_box(
        'fk_menu_item_details',
        esc_html__( 'Menu Item Details', 'flavor-kitchen' ),
        'fk_menu_item_meta_box_callback',
        'fk_menu_item',
        'side',
        'high'
    );
}

function fk_menu_item_meta_box_callback( $post ) {
    wp_nonce_field( 'fk_menu_item_meta', 'fk_menu_item_nonce' );

    $price = get_post_meta( $post->ID, '_fk_price', true );
    $tags  = get_post_meta( $post->ID, '_fk_tags', true );
    ?>
    <p>
        <label for="fk_price"><strong><?php esc_html_e( 'Price ($)', 'flavor-kitchen' ); ?></strong></label><br>
        <input type="text" id="fk_price" name="fk_price" value="<?php echo esc_attr( $price ); ?>" style="width:100%;" placeholder="12.99">
    </p>
    <p>
        <label for="fk_tags"><strong><?php esc_html_e( 'Tags (comma-separated)', 'flavor-kitchen' ); ?></strong></label><br>
        <input type="text" id="fk_tags" name="fk_tags" value="<?php echo esc_attr( $tags ); ?>" style="width:100%;" placeholder="Gluten-Free, Vegan">
    </p>
    <?php
}

add_action( 'save_post_fk_menu_item', 'fk_save_menu_item_meta' );

function fk_save_menu_item_meta( $post_id ) {
    if ( ! isset( $_POST['fk_menu_item_nonce'] ) ) {
        return;
    }

    if ( ! wp_verify_nonce( $_POST['fk_menu_item_nonce'], 'fk_menu_item_meta' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['fk_price'] ) ) {
        update_post_meta( $post_id, '_fk_price', sanitize_text_field( $_POST['fk_price'] ) );
    }

    if ( isset( $_POST['fk_tags'] ) ) {
        update_post_meta( $post_id, '_fk_tags', sanitize_text_field( $_POST['fk_tags'] ) );
    }
}

/* --------------------------------------------------------------------------
 * 6. Contact Form Handler (AJAX)
 * ----------------------------------------------------------------------- */

add_action( 'wp_ajax_fk_contact_form', 'fk_handle_contact_form' );
add_action( 'wp_ajax_nopriv_fk_contact_form', 'fk_handle_contact_form' );

function fk_handle_contact_form() {
    // Verify nonce for security
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'fk_nonce' ) ) {
        wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh the page.', 'flavor-kitchen' ) ) );
    }

    // Validate required fields
    $name    = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
    $email   = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
    $phone   = isset( $_POST['phone'] ) ? sanitize_text_field( $_POST['phone'] ) : '';
    $subject = isset( $_POST['subject'] ) ? sanitize_text_field( $_POST['subject'] ) : '';
    $message = isset( $_POST['message'] ) ? sanitize_textarea_field( $_POST['message'] ) : '';

    if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
        wp_send_json_error( array( 'message' => __( 'Please fill in all required fields.', 'flavor-kitchen' ) ) );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'flavor-kitchen' ) ) );
    }

    // Store submission in the database as a custom post type
    $submission_id = wp_insert_post( array(
        'post_type'   => 'fk_contact',
        'post_title'  => sprintf( '%s — %s', $name, $subject ),
        'post_status' => 'private',
        'meta_input'  => array(
            '_fk_contact_name'    => $name,
            '_fk_contact_email'   => $email,
            '_fk_contact_phone'   => $phone,
            '_fk_contact_subject' => $subject,
            '_fk_contact_message' => $message,
            '_fk_contact_date'    => current_time( 'mysql' ),
            '_fk_contact_ip'      => $_SERVER['REMOTE_ADDR'] ?? '',
        ),
    ) );

    // Send email notification to the site admin
    $admin_email = get_option( 'admin_email' );
    $site_name   = get_bloginfo( 'name' );

    $email_subject = sprintf( '[%s] New Contact: %s', $site_name, $subject );
    $email_body    = sprintf(
        "New contact form submission:\n\n" .
        "Name: %s\nEmail: %s\nPhone: %s\nSubject: %s\n\nMessage:\n%s",
        $name, $email, $phone, $subject, $message
    );

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        sprintf( 'Reply-To: %s <%s>', $name, $email ),
    );

    $mail_sent = wp_mail( $admin_email, $email_subject, $email_body, $headers );

    if ( $submission_id && $mail_sent ) {
        wp_send_json_success( array( 'message' => __( 'Your message has been sent. We will get back to you shortly.', 'flavor-kitchen' ) ) );
    } elseif ( $submission_id ) {
        wp_send_json_success( array( 'message' => __( 'Your message has been received. We will get back to you shortly.', 'flavor-kitchen' ) ) );
    } else {
        wp_send_json_error( array( 'message' => __( 'Something went wrong. Please try again later.', 'flavor-kitchen' ) ) );
    }
}

/* Register the contact submissions CPT (hidden from admin menu navigation) */
add_action( 'init', 'fk_register_contact_cpt' );

function fk_register_contact_cpt() {
    register_post_type( 'fk_contact', array(
        'labels'       => array(
            'name'          => esc_html__( 'Contact Submissions', 'flavor-kitchen' ),
            'singular_name' => esc_html__( 'Contact Submission', 'flavor-kitchen' ),
        ),
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-email',
        'supports'     => array( 'title' ),
        'capabilities' => array(
            'create_posts' => 'do_not_allow',
        ),
        'map_meta_cap' => true,
    ) );
}

/* --------------------------------------------------------------------------
 * 7. Reservation Form Handler (AJAX)
 * ----------------------------------------------------------------------- */

add_action( 'wp_ajax_fk_reservation_form', 'fk_handle_reservation_form' );
add_action( 'wp_ajax_nopriv_fk_reservation_form', 'fk_handle_reservation_form' );

function fk_handle_reservation_form() {
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'fk_nonce' ) ) {
        wp_send_json_error( array( 'message' => __( 'Security check failed.', 'flavor-kitchen' ) ) );
    }

    $name   = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
    $email  = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
    $phone  = isset( $_POST['phone'] ) ? sanitize_text_field( $_POST['phone'] ) : '';
    $date   = isset( $_POST['date'] ) ? sanitize_text_field( $_POST['date'] ) : '';
    $time   = isset( $_POST['time'] ) ? sanitize_text_field( $_POST['time'] ) : '';
    $guests = isset( $_POST['guests'] ) ? absint( $_POST['guests'] ) : 0;
    $notes  = isset( $_POST['notes'] ) ? sanitize_textarea_field( $_POST['notes'] ) : '';

    if ( empty( $name ) || empty( $email ) || empty( $date ) || empty( $time ) || $guests < 1 ) {
        wp_send_json_error( array( 'message' => __( 'Please fill in all required fields.', 'flavor-kitchen' ) ) );
    }

    // Store in the database
    $reservation_id = wp_insert_post( array(
        'post_type'   => 'fk_reservation',
        'post_title'  => sprintf( '%s — %s %s (%d guests)', $name, $date, $time, $guests ),
        'post_status' => 'private',
        'meta_input'  => array(
            '_fk_res_name'   => $name,
            '_fk_res_email'  => $email,
            '_fk_res_phone'  => $phone,
            '_fk_res_date'   => $date,
            '_fk_res_time'   => $time,
            '_fk_res_guests' => $guests,
            '_fk_res_notes'  => $notes,
        ),
    ) );

    // Email notification
    $admin_email = get_option( 'admin_email' );
    $site_name   = get_bloginfo( 'name' );

    wp_mail(
        $admin_email,
        sprintf( '[%s] New Reservation: %s', $site_name, $name ),
        sprintf(
            "New reservation request:\n\nName: %s\nEmail: %s\nPhone: %s\nDate: %s\nTime: %s\nGuests: %d\nNotes: %s",
            $name, $email, $phone, $date, $time, $guests, $notes
        ),
        array( 'Content-Type: text/plain; charset=UTF-8', sprintf( 'Reply-To: %s <%s>', $name, $email ) )
    );

    if ( $reservation_id ) {
        wp_send_json_success( array( 'message' => __( 'Your reservation request has been submitted. We will confirm by email shortly.', 'flavor-kitchen' ) ) );
    } else {
        wp_send_json_error( array( 'message' => __( 'Something went wrong. Please try again.', 'flavor-kitchen' ) ) );
    }
}

/* Register the reservations CPT */
add_action( 'init', 'fk_register_reservation_cpt' );

function fk_register_reservation_cpt() {
    register_post_type( 'fk_reservation', array(
        'labels'       => array(
            'name'          => esc_html__( 'Reservations', 'flavor-kitchen' ),
            'singular_name' => esc_html__( 'Reservation', 'flavor-kitchen' ),
        ),
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-calendar-alt',
        'supports'     => array( 'title' ),
        'capabilities' => array(
            'create_posts' => 'do_not_allow',
        ),
        'map_meta_cap' => true,
    ) );
}

/* --------------------------------------------------------------------------
 * 8. REST API Endpoint: Menu Items
 * ----------------------------------------------------------------------- */

add_action( 'rest_api_init', 'fk_register_rest_routes' );

function fk_register_rest_routes() {
    // GET /wp-json/flavor-kitchen/v1/menu — returns all menu items
    register_rest_route( 'flavor-kitchen/v1', '/menu', array(
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => 'fk_rest_get_menu_items',
        'permission_callback' => '__return_true',
        'args'                => array(
            'category' => array(
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'description'       => 'Filter by menu category slug.',
            ),
        ),
    ) );

    // GET /wp-json/flavor-kitchen/v1/menu/{id} — returns a single menu item
    register_rest_route( 'flavor-kitchen/v1', '/menu/(?P<id>\d+)', array(
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => 'fk_rest_get_single_menu_item',
        'permission_callback' => '__return_true',
        'args'                => array(
            'id' => array(
                'validate_callback' => function( $param ) {
                    return is_numeric( $param );
                },
            ),
        ),
    ) );
}

/**
 * Returns a formatted array for a single menu item post.
 */
function fk_format_menu_item_for_rest( $post ) {
    $categories = wp_get_post_terms( $post->ID, 'fk_menu_category', array( 'fields' => 'names' ) );
    $tags_raw   = get_post_meta( $post->ID, '_fk_tags', true );
    $tags       = $tags_raw ? array_map( 'trim', explode( ',', $tags_raw ) ) : array();
    $thumbnail  = get_the_post_thumbnail_url( $post->ID, 'fk-menu-thumb' );

    return array(
        'id'          => $post->ID,
        'title'       => get_the_title( $post ),
        'description' => apply_filters( 'the_content', $post->post_content ),
        'excerpt'     => get_the_excerpt( $post ),
        'price'       => get_post_meta( $post->ID, '_fk_price', true ),
        'categories'  => $categories,
        'tags'        => $tags,
        'image'       => $thumbnail ? $thumbnail : null,
        'link'        => get_permalink( $post ),
    );
}

function fk_rest_get_menu_items( WP_REST_Request $request ) {
    $args = array(
        'post_type'      => 'fk_menu_item',
        'posts_per_page' => 100,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    );

    // Optional category filter
    $category = $request->get_param( 'category' );
    if ( $category ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'fk_menu_category',
                'field'    => 'slug',
                'terms'    => $category,
            ),
        );
    }

    $query = new WP_Query( $args );
    $items = array();

    foreach ( $query->posts as $post ) {
        $items[] = fk_format_menu_item_for_rest( $post );
    }

    return rest_ensure_response( $items );
}

function fk_rest_get_single_menu_item( WP_REST_Request $request ) {
    $post = get_post( $request->get_param( 'id' ) );

    if ( ! $post || 'fk_menu_item' !== $post->post_type || 'publish' !== $post->post_status ) {
        return new WP_Error( 'not_found', __( 'Menu item not found.', 'flavor-kitchen' ), array( 'status' => 404 ) );
    }

    return rest_ensure_response( fk_format_menu_item_for_rest( $post ) );
}

/* --------------------------------------------------------------------------
 * 9. Schema.org Structured Data (JSON-LD)
 * ----------------------------------------------------------------------- */

add_action( 'wp_head', 'fk_output_schema_markup' );

function fk_output_schema_markup() {
    $site_name   = get_bloginfo( 'name' );
    $site_url    = home_url( '/' );
    $description = get_bloginfo( 'description' );
    $logo_url    = '';

    if ( has_custom_logo() ) {
        $logo_id  = get_theme_mod( 'custom_logo' );
        $logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
    }

    // Base Restaurant schema on every page
    $restaurant_schema = array(
        '@context'    => 'https://schema.org',
        '@type'       => array( 'Restaurant', 'LocalBusiness' ),
        'name'        => $site_name,
        'description' => $description,
        'url'         => $site_url,
        'telephone'   => get_theme_mod( 'fk_phone', '+1 (555) 123-4567' ),
        'email'       => get_theme_mod( 'fk_email', get_option( 'admin_email' ) ),
        'address'     => array(
            '@type'           => 'PostalAddress',
            'streetAddress'   => get_theme_mod( 'fk_street', '742 Evergreen Terrace' ),
            'addressLocality' => get_theme_mod( 'fk_city', 'Springfield' ),
            'addressRegion'   => get_theme_mod( 'fk_state', 'IL' ),
            'postalCode'      => get_theme_mod( 'fk_zip', '62704' ),
            'addressCountry'  => get_theme_mod( 'fk_country', 'US' ),
        ),
        'servesCuisine' => get_theme_mod( 'fk_cuisine', 'Contemporary American' ),
        'priceRange'    => get_theme_mod( 'fk_price_range', '$$' ),
        'openingHoursSpecification' => array(
            array(
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
                'opens'     => '11:00',
                'closes'    => '22:00',
            ),
            array(
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => array( 'Saturday', 'Sunday' ),
                'opens'     => '10:00',
                'closes'    => '23:00',
            ),
        ),
    );

    if ( $logo_url ) {
        $restaurant_schema['image'] = $logo_url;
        $restaurant_schema['logo']  = $logo_url;
    }

    echo '<script type="application/ld+json">' . wp_json_encode( $restaurant_schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";

    // Menu schema on the menu page template
    if ( is_page_template( 'page-menu.php' ) ) {
        $menu_items = get_posts( array(
            'post_type'      => 'fk_menu_item',
            'posts_per_page' => 100,
            'post_status'    => 'publish',
        ) );

        $menu_sections = array();
        foreach ( $menu_items as $item ) {
            $categories = wp_get_post_terms( $item->ID, 'fk_menu_category', array( 'fields' => 'all' ) );
            $category_name = ! empty( $categories ) ? $categories[0]->name : 'Uncategorized';

            if ( ! isset( $menu_sections[ $category_name ] ) ) {
                $menu_sections[ $category_name ] = array(
                    '@type'           => 'MenuSection',
                    'name'            => $category_name,
                    'hasMenuItem'     => array(),
                );
            }

            $menu_sections[ $category_name ]['hasMenuItem'][] = array(
                '@type'       => 'MenuItem',
                'name'        => get_the_title( $item ),
                'description' => wp_strip_all_tags( $item->post_content ),
                'offers'      => array(
                    '@type'         => 'Offer',
                    'price'         => get_post_meta( $item->ID, '_fk_price', true ),
                    'priceCurrency' => 'USD',
                ),
            );
        }

        $menu_schema = array(
            '@context'       => 'https://schema.org',
            '@type'          => 'Menu',
            'name'           => sprintf( '%s Menu', $site_name ),
            'hasMenuSection' => array_values( $menu_sections ),
        );

        echo '<script type="application/ld+json">' . wp_json_encode( $menu_schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
    }
}

/* --------------------------------------------------------------------------
 * 10. Theme Customizer Settings
 * ----------------------------------------------------------------------- */

add_action( 'customize_register', 'fk_customizer_settings' );

function fk_customizer_settings( $wp_customize ) {
    // Restaurant Info Section
    $wp_customize->add_section( 'fk_restaurant_info', array(
        'title'    => esc_html__( 'Restaurant Information', 'flavor-kitchen' ),
        'priority' => 30,
    ) );

    $fields = array(
        'fk_phone'       => array( 'label' => 'Phone Number',    'default' => '+1 (555) 123-4567' ),
        'fk_email'       => array( 'label' => 'Email Address',   'default' => '' ),
        'fk_street'      => array( 'label' => 'Street Address',  'default' => '742 Evergreen Terrace' ),
        'fk_city'        => array( 'label' => 'City',            'default' => 'Springfield' ),
        'fk_state'       => array( 'label' => 'State/Region',    'default' => 'IL' ),
        'fk_zip'         => array( 'label' => 'Postal Code',     'default' => '62704' ),
        'fk_country'     => array( 'label' => 'Country Code',    'default' => 'US' ),
        'fk_cuisine'     => array( 'label' => 'Cuisine Type',    'default' => 'Contemporary American' ),
        'fk_price_range' => array( 'label' => 'Price Range',     'default' => '$$' ),
    );

    foreach ( $fields as $id => $field ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $field['default'],
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( $id, array(
            'label'   => esc_html( $field['label'] ),
            'section' => 'fk_restaurant_info',
            'type'    => 'text',
        ) );
    }

    // Social Media Section
    $wp_customize->add_section( 'fk_social_media', array(
        'title'    => esc_html__( 'Social Media Links', 'flavor-kitchen' ),
        'priority' => 35,
    ) );

    $social = array( 'facebook', 'instagram', 'twitter', 'yelp' );
    foreach ( $social as $platform ) {
        $wp_customize->add_setting( 'fk_' . $platform, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( 'fk_' . $platform, array(
            'label'   => ucfirst( $platform ) . ' URL',
            'section' => 'fk_social_media',
            'type'    => 'url',
        ) );
    }
}

/* --------------------------------------------------------------------------
 * 11. Helper Functions
 * ----------------------------------------------------------------------- */

/**
 * Outputs a breadcrumb trail for inner pages.
 */
function fk_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }

    echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
    echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'flavor-kitchen' ) . '</a>';
    echo '<span>/</span>';

    if ( is_page() ) {
        echo '<span class="current">' . get_the_title() . '</span>';
    } elseif ( is_singular( 'fk_menu_item' ) ) {
        echo '<a href="' . esc_url( get_post_type_archive_link( 'fk_menu_item' ) ) . '">' . esc_html__( 'Menu', 'flavor-kitchen' ) . '</a>';
        echo '<span>/</span>';
        echo '<span class="current">' . get_the_title() . '</span>';
    } else {
        echo '<span class="current">' . get_the_title() . '</span>';
    }

    echo '</nav>';
}

/**
 * Returns an SVG icon string for use in templates.
 */
function fk_icon( $name ) {
    $icons = array(
        'phone'    => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        'mail'     => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
        'location' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'clock'    => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'utensils' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>',
        'chef'     => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 13.87A4 4 0 0 1 7.41 6a5.11 5.11 0 0 1 1.05-1.54 5 5 0 0 1 7.08 0A5.11 5.11 0 0 1 16.59 6 4 4 0 0 1 18 13.87V21H6Z"/><line x1="6" y1="17" x2="18" y2="17"/></svg>',
        'leaf'     => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.9C15.5 4.9 17 3.5 19 2c1 2 2 4.5 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>',
    );

    return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}
