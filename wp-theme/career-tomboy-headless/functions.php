<?php
// =============================================================================
// Theme Setup
// =============================================================================

add_action( 'after_setup_theme', function () {
    add_theme_support( 'post-thumbnails' );
} );

// =============================================================================
// Redirect all front-end traffic to the live site.
//
// template_redirect fires before any template is loaded for public-facing
// requests. It does NOT fire for /wp-admin/, /wp-login.php, or /wp-json/,
// so the admin UI and REST API continue to work normally.
// =============================================================================

add_action( 'template_redirect', function () {
    wp_redirect( 'https://careertomboy.com', 301 );
    exit;
} );

// =============================================================================
// Admin UI
// =============================================================================

add_action( 'admin_menu', function () {
    if ( ! current_user_can( 'manage_options' ) ) {
        remove_menu_page( 'edit.php' );
    }
} );

require_once __DIR__ . '/brand.php';

// =============================================================================
// Custom Post Types
// =============================================================================

add_action( 'init', function () {

    // Gigs
    register_post_type( 'gig', [
        'labels'       => [
            'name'               => 'Gigs',
            'singular_name'      => 'Gig',
            'add_new'            => 'Add New Gig',
            'add_new_item'       => 'Add New Gig',
            'edit_item'          => 'Edit Gig',
            'new_item'           => 'New Gig',
            'view_item'          => 'View Gig',
            'search_items'       => 'Search Gigs',
            'not_found'          => 'No gigs found',
            'not_found_in_trash' => 'No gigs found in Trash',
        ],
        'public'       => true,
        'show_in_rest' => true,
        'rest_base'    => 'gigs',
        'supports'     => [ 'title' ],
        'menu_icon'    => 'dashicons-calendar-alt',
    ] );

    foreach ( [ 'gig_date', 'gig_address', 'gig_ticket_url', 'gig_supporting', 'gig_notes' ] as $key ) {
        register_post_meta( 'gig', $key, [
            'show_in_rest' => true,
            'single'       => true,
            'type'         => 'string',
        ] );
    }

    register_post_meta( 'gig', 'gig_is_private', [
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'boolean',
    ] );

    // Songs
    register_post_type( 'song', [
        'labels'       => [
            'name'               => 'Songs',
            'singular_name'      => 'Song',
            'add_new'            => 'Add New Song',
            'add_new_item'       => 'Add New Song',
            'edit_item'          => 'Edit Song',
            'new_item'           => 'New Song',
            'view_item'          => 'View Song',
            'search_items'       => 'Search Songs',
            'not_found'          => 'No songs found',
            'not_found_in_trash' => 'No songs found in Trash',
        ],
        'public'       => true,
        'show_in_rest' => true,
        'rest_base'    => 'songs',
        'supports'     => [ 'title' ],
        'menu_icon'    => 'dashicons-format-audio',
    ] );

    register_post_meta( 'song', 'song_artist', [
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'string',
    ] );

    // Videos
    register_post_type( 'video', [
        'labels'       => [
            'name'               => 'Videos',
            'singular_name'      => 'Video',
            'add_new'            => 'Add New Video',
            'add_new_item'       => 'Add New Video',
            'edit_item'          => 'Edit Video',
            'new_item'           => 'New Video',
            'view_item'          => 'View Video',
            'search_items'       => 'Search Videos',
            'not_found'          => 'No videos found',
            'not_found_in_trash' => 'No videos found in Trash',
        ],
        'public'       => true,
        'show_in_rest' => true,
        'rest_base'    => 'videos',
        'supports'     => [ 'title' ],
        'menu_icon'    => 'dashicons-video-alt3',
    ] );

    foreach ( [ 'video_youtube_id', 'video_description' ] as $key ) {
        register_post_meta( 'video', $key, [
            'show_in_rest' => true,
            'single'       => true,
            'type'         => 'string',
        ] );
    }

    register_post_meta( 'video', 'video_is_featured', [
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'boolean',
    ] );

    // Band Members
    register_post_type( 'band_member', [
        'labels'       => [
            'name'               => 'Members',
            'singular_name'      => 'Member',
            'add_new'            => 'Add New Member',
            'add_new_item'       => 'Add New Member',
            'edit_item'          => 'Edit Member',
            'new_item'           => 'New Member',
            'view_item'          => 'View Member',
            'search_items'       => 'Search Members',
            'not_found'          => 'No members found',
            'not_found_in_trash' => 'No members found in Trash',
        ],
        'public'       => true,
        'show_in_rest' => true,
        'rest_base'    => 'band_members',
        'supports'     => [ 'title', 'thumbnail' ],
        'menu_icon'    => 'dashicons-groups',
    ] );

    foreach ( [ 'member_role', 'member_bio' ] as $key ) {
        register_post_meta( 'band_member', $key, [
            'show_in_rest' => true,
            'single'       => true,
            'type'         => 'string',
        ] );
    }

    // Booking page — Google Form URL stored as meta so it can be updated
    // without touching the page body. The page content (headings, paragraphs)
    // is edited directly in the WordPress block editor.
    register_post_meta( 'page', 'booking_form_url', [
        'show_in_rest' => true,
        'single'       => true,
        'type'         => 'string',
    ] );

} );

// =============================================================================
// Admin List Columns
// =============================================================================

add_filter( 'manage_gig_posts_columns', function ( $columns ) {
    $columns['gig_date'] = 'Gig Date';
    return $columns;
} );

add_action( 'manage_gig_posts_custom_column', function ( $column, $post_id ) {
    if ( $column === 'gig_date' ) {
        $date = get_post_meta( $post_id, 'gig_date', true );
        echo $date ? esc_html( date( 'M j, Y g:i a', strtotime( $date ) ) ) : '—';
    }
}, 10, 2 );

add_filter( 'manage_edit-gig_sortable_columns', function ( $columns ) {
    $columns['gig_date'] = 'gig_date';
    return $columns;
} );

// Handle sorting by gig_date; also default the list to reverse chronological.
add_action( 'pre_get_posts', function ( $query ) {
    if ( ! is_admin() || ! $query->is_main_query() ) return;
    if ( $query->get( 'post_type' ) !== 'gig' ) return;

    $orderby = $query->get( 'orderby' );

    if ( $orderby === 'gig_date' || ! $orderby ) {
        $query->set( 'meta_key', 'gig_date' );
        $query->set( 'orderby', 'meta_value' );
        // Preserve explicit ASC click; default to DESC.
        if ( ! $orderby ) {
            $query->set( 'order', 'DESC' );
        }
    }
} );

add_filter( 'manage_song_posts_columns', function ( $columns ) {
    $columns['song_artist'] = 'Artist';
    return $columns;
} );

add_action( 'manage_song_posts_custom_column', function ( $column, $post_id ) {
    if ( $column === 'song_artist' ) {
        $artist = get_post_meta( $post_id, 'song_artist', true );
        echo $artist ? esc_html( $artist ) : '—';
    }
}, 10, 2 );

// =============================================================================
// Custom Meta Boxes
//
// Each CPT gets its own meta box with only its relevant fields.
// Removing 'custom-fields' from supports hides the generic meta box.
// =============================================================================

add_action( 'add_meta_boxes', function () {

    add_meta_box( 'ct_gig_details', 'Gig Details', function ( $post ) {
        wp_nonce_field( 'ct_gig_save', 'ct_gig_nonce' );
        $date       = get_post_meta( $post->ID, 'gig_date', true );
        $address    = get_post_meta( $post->ID, 'gig_address', true );
        $ticket_url = get_post_meta( $post->ID, 'gig_ticket_url', true );
        $supporting = get_post_meta( $post->ID, 'gig_supporting', true );
        $notes      = get_post_meta( $post->ID, 'gig_notes', true );
        $is_private = get_post_meta( $post->ID, 'gig_is_private', true );
        ?>
        <table class="form-table"><tbody>
        <tr><th><label for="gig_date">Date</label></th>
            <td><input type="datetime-local" id="gig_date" name="gig_date" value="<?php echo esc_attr( $date ); ?>" class="regular-text"></td></tr>
        <tr><th><label for="gig_address">Address</label></th>
            <td><input type="text" id="gig_address" name="gig_address" value="<?php echo esc_attr( $address ); ?>" class="regular-text">
                <p class="description">Leave blank for private gigs.</p></td></tr>
        <tr><th><label for="gig_ticket_url">Ticket URL</label></th>
            <td><input type="url" id="gig_ticket_url" name="gig_ticket_url" value="<?php echo esc_attr( $ticket_url ); ?>" class="regular-text"></td></tr>
        <tr><th><label for="gig_supporting">Supporting Act</label></th>
            <td><input type="text" id="gig_supporting" name="gig_supporting" value="<?php echo esc_attr( $supporting ); ?>" class="regular-text"></td></tr>
        <tr><th><label for="gig_notes">Notes</label></th>
            <td><input type="text" id="gig_notes" name="gig_notes" value="<?php echo esc_attr( $notes ); ?>" class="regular-text"></td></tr>
        <tr><th><label for="gig_is_private">Private</label></th>
            <td><input type="checkbox" id="gig_is_private" name="gig_is_private" value="1" <?php checked( $is_private, '1' ); ?>>
                <label for="gig_is_private">Hide address and details on the site</label></td></tr>
        </tbody></table>
        <?php
    }, 'gig', 'normal', 'high' );

    add_meta_box( 'ct_song_details', 'Song Details', function ( $post ) {
        wp_nonce_field( 'ct_song_save', 'ct_song_nonce' );
        $artist = get_post_meta( $post->ID, 'song_artist', true );
        ?>
        <table class="form-table"><tbody>
        <tr><th><label for="song_artist">Artist</label></th>
            <td><input type="text" id="song_artist" name="song_artist" value="<?php echo esc_attr( $artist ); ?>" class="regular-text"></td></tr>
        </tbody></table>
        <?php
    }, 'song', 'normal', 'high' );

    add_meta_box( 'ct_video_details', 'Video Details', function ( $post ) {
        wp_nonce_field( 'ct_video_save', 'ct_video_nonce' );
        $youtube_id  = get_post_meta( $post->ID, 'video_youtube_id', true );
        $description = get_post_meta( $post->ID, 'video_description', true );
        $is_featured = get_post_meta( $post->ID, 'video_is_featured', true );
        ?>
        <table class="form-table"><tbody>
        <tr><th><label for="video_youtube_id">YouTube ID</label></th>
            <td><input type="text" id="video_youtube_id" name="video_youtube_id" value="<?php echo esc_attr( $youtube_id ); ?>" class="regular-text">
                <p class="description">The ID from the YouTube URL, e.g. <code>dQw4w9WgXcQ</code>.</p></td></tr>
        <tr><th><label for="video_description">Description</label></th>
            <td><input type="text" id="video_description" name="video_description" value="<?php echo esc_attr( $description ); ?>" class="regular-text"></td></tr>
        <tr><th><label for="video_is_featured">Featured</label></th>
            <td><input type="checkbox" id="video_is_featured" name="video_is_featured" value="1" <?php checked( $is_featured, '1' ); ?>>
                <label for="video_is_featured">Show as the featured video on the site</label></td></tr>
        </tbody></table>
        <?php
    }, 'video', 'normal', 'high' );

    add_meta_box( 'ct_member_details', 'Member Details', function ( $post ) {
        wp_nonce_field( 'ct_member_save', 'ct_member_nonce' );
        $role = get_post_meta( $post->ID, 'member_role', true );
        $bio  = get_post_meta( $post->ID, 'member_bio', true );
        ?>
        <table class="form-table"><tbody>
        <tr><th><label for="member_role">Role</label></th>
            <td><input type="text" id="member_role" name="member_role" value="<?php echo esc_attr( $role ); ?>" class="regular-text">
                <p class="description">e.g. Guitar, Bass, Vocals</p></td></tr>
        <tr><th><label for="member_bio">Bio</label></th>
            <td><textarea id="member_bio" name="member_bio" rows="4" class="large-text"><?php echo esc_textarea( $bio ); ?></textarea></td></tr>
        </tbody></table>
        <?php
    }, 'band_member', 'normal', 'high' );

} );

add_action( 'save_post', function ( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( wp_is_post_revision( $post_id ) ) return;

    $post_type = get_post_type( $post_id );

    if ( $post_type === 'gig' && isset( $_POST['ct_gig_nonce'] ) && wp_verify_nonce( $_POST['ct_gig_nonce'], 'ct_gig_save' ) ) {
        update_post_meta( $post_id, 'gig_date',       sanitize_text_field( $_POST['gig_date'] ?? '' ) );
        update_post_meta( $post_id, 'gig_address',    sanitize_text_field( $_POST['gig_address'] ?? '' ) );
        update_post_meta( $post_id, 'gig_ticket_url', esc_url_raw( $_POST['gig_ticket_url'] ?? '' ) );
        update_post_meta( $post_id, 'gig_supporting', sanitize_text_field( $_POST['gig_supporting'] ?? '' ) );
        update_post_meta( $post_id, 'gig_notes',      sanitize_text_field( $_POST['gig_notes'] ?? '' ) );
        update_post_meta( $post_id, 'gig_is_private', isset( $_POST['gig_is_private'] ) ? '1' : '' );
    }

    if ( $post_type === 'song' && isset( $_POST['ct_song_nonce'] ) && wp_verify_nonce( $_POST['ct_song_nonce'], 'ct_song_save' ) ) {
        update_post_meta( $post_id, 'song_artist', sanitize_text_field( $_POST['song_artist'] ?? '' ) );
    }

    if ( $post_type === 'video' && isset( $_POST['ct_video_nonce'] ) && wp_verify_nonce( $_POST['ct_video_nonce'], 'ct_video_save' ) ) {
        update_post_meta( $post_id, 'video_youtube_id',  sanitize_text_field( $_POST['video_youtube_id'] ?? '' ) );
        update_post_meta( $post_id, 'video_description', sanitize_text_field( $_POST['video_description'] ?? '' ) );
        update_post_meta( $post_id, 'video_is_featured', isset( $_POST['video_is_featured'] ) ? '1' : '' );
    }

    if ( $post_type === 'band_member' && isset( $_POST['ct_member_nonce'] ) && wp_verify_nonce( $_POST['ct_member_nonce'], 'ct_member_save' ) ) {
        update_post_meta( $post_id, 'member_role', sanitize_text_field( $_POST['member_role'] ?? '' ) );
        update_post_meta( $post_id, 'member_bio',  sanitize_textarea_field( $_POST['member_bio'] ?? '' ) );
    }
} );

// =============================================================================
// Song Bulk Import
//
// Adds a "Bulk Import" page under Songs so a setlist can be pasted in as
// "Title, Artist" per line instead of creating songs one at a time.
// =============================================================================

add_action( 'admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=song',
        'Bulk Import Songs',
        'Bulk Import',
        'publish_posts',
        'ct-song-bulk-import',
        'ct_render_song_bulk_import_page'
    );
} );

add_action( 'admin_init', function () {
    if (
        ! isset( $_POST['ct_song_bulk_import'] ) ||
        ! check_admin_referer( 'ct_song_bulk_import' ) ||
        ! current_user_can( 'publish_posts' )
    ) {
        return;
    }

    $lines = preg_split( '/\r\n|\r|\n/', wp_unslash( $_POST['ct_song_bulk_import_text'] ?? '' ) );

    // Key existing songs by "title|artist" (case-insensitive) so re-running an
    // import (or one with overlapping lines) doesn't create duplicate posts.
    $existing = [];
    foreach ( get_posts( [ 'post_type' => 'song', 'post_status' => 'any', 'numberposts' => -1 ] ) as $song ) {
        $existing_key = strtolower( trim( $song->post_title ) ) . '|' . strtolower( trim( get_post_meta( $song->ID, 'song_artist', true ) ) );
        $existing[ $existing_key ] = true;
    }

    $added   = 0;
    $skipped = 0;

    foreach ( $lines as $line ) {
        $line = trim( $line );
        if ( $line === '' ) continue;

        $parts  = explode( ',', $line, 2 );
        $title  = trim( $parts[0] );
        $artist = trim( $parts[1] ?? '' );

        if ( $title === '' ) continue;

        $key = strtolower( $title ) . '|' . strtolower( $artist );
        if ( isset( $existing[ $key ] ) ) {
            $skipped++;
            continue;
        }

        $post_id = wp_insert_post( [
            'post_type'   => 'song',
            'post_title'  => sanitize_text_field( $title ),
            'post_status' => 'publish',
        ] );

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            update_post_meta( $post_id, 'song_artist', sanitize_text_field( $artist ) );
            $existing[ $key ] = true;
            $added++;
        }
    }

    wp_redirect( add_query_arg(
        [ 'post_type' => 'song', 'page' => 'ct-song-bulk-import', 'ct_added' => $added, 'ct_skipped' => $skipped ],
        admin_url( 'edit.php' )
    ) );
    exit;
} );

function ct_render_song_bulk_import_page() {
    ?>
    <div class="wrap">
        <h1>Bulk Import Songs</h1>
        <?php if ( isset( $_GET['ct_added'] ) ) : ?>
            <div class="notice notice-success is-dismissible">
                <p>
                    <?php echo (int) $_GET['ct_added']; ?> song(s) added.
                    <?php if ( ! empty( $_GET['ct_skipped'] ) ) : ?>
                        <?php echo (int) $_GET['ct_skipped']; ?> duplicate(s) skipped.
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>
        <p>Paste one song per line, as <code>Title, Artist</code>. Songs are published immediately; lines matching an existing title + artist are skipped.</p>
        <form method="post">
            <?php wp_nonce_field( 'ct_song_bulk_import' ); ?>
            <input type="hidden" name="ct_song_bulk_import" value="1">
            <textarea name="ct_song_bulk_import_text" rows="15" class="large-text code" placeholder="Livin' on a Prayer, Bon Jovi&#10;Mr. Brightside, The Killers"></textarea>
            <?php submit_button( 'Import Songs' ); ?>
        </form>
    </div>
    <?php
}

// =============================================================================
// Song List block — PHP registration
//
// Registering the block server-side gives it a render_callback, so WordPress
// includes the marker in content.rendered (the REST API field). Without this,
// do_blocks() would silently drop the block comment from rendered output.
// =============================================================================

add_action( 'init', function () {
    register_block_type( 'career-tomboy/song-list', [
        'render_callback' => function () {
            return '<div data-ct-block="song-list"></div>';
        },
    ] );
} );

// =============================================================================
// Block Editor Assets
// =============================================================================

add_action( 'enqueue_block_editor_assets', function () {
    wp_enqueue_script(
        'ct-blocks',
        get_stylesheet_directory_uri() . '/blocks.js',
        [ 'wp-blocks', 'wp-element' ],
        '1.0.0'
    );
} );

// =============================================================================
// REST API — inject meta into responses
//
// Older WordPress versions have a bug in WP_REST_Meta_Fields::get_registered_fields()
// where calling get_registered_meta_keys('post') without a subtype returns a
// nested array that the iterator can't process, so all subtype-specific meta
// (registered via register_post_meta) is silently omitted from REST responses.
// These filters inject the meta directly so the Astro build can read it.
// =============================================================================

add_filter( 'rest_prepare_gig', function ( $response, $post ) {
    $data           = $response->get_data();
    $data['meta']   = [
        'gig_date'       => get_post_meta( $post->ID, 'gig_date', true ),
        'gig_address'    => get_post_meta( $post->ID, 'gig_address', true ),
        'gig_ticket_url' => get_post_meta( $post->ID, 'gig_ticket_url', true ),
        'gig_supporting' => get_post_meta( $post->ID, 'gig_supporting', true ),
        'gig_notes'      => get_post_meta( $post->ID, 'gig_notes', true ),
        'gig_is_private' => (bool) get_post_meta( $post->ID, 'gig_is_private', true ),
    ];
    $response->set_data( $data );
    return $response;
}, 10, 2 );

add_filter( 'rest_prepare_song', function ( $response, $post ) {
    $data           = $response->get_data();
    $data['meta']   = [
        'song_artist' => get_post_meta( $post->ID, 'song_artist', true ),
    ];
    $response->set_data( $data );
    return $response;
}, 10, 2 );

add_filter( 'rest_prepare_video', function ( $response, $post ) {
    $data           = $response->get_data();
    $data['meta']   = [
        'video_youtube_id'  => get_post_meta( $post->ID, 'video_youtube_id', true ),
        'video_description' => get_post_meta( $post->ID, 'video_description', true ),
        'video_is_featured' => (bool) get_post_meta( $post->ID, 'video_is_featured', true ),
    ];
    $response->set_data( $data );
    return $response;
}, 10, 2 );

add_filter( 'rest_prepare_band_member', function ( $response, $post ) {
    $data           = $response->get_data();
    $data['meta']   = [
        'member_role' => get_post_meta( $post->ID, 'member_role', true ),
        'member_bio'  => get_post_meta( $post->ID, 'member_bio', true ),
    ];
    $response->set_data( $data );
    return $response;
}, 10, 2 );

// =============================================================================
// Vercel Deploy Hook
//
// Add to wp-config.php:
//   define( 'CT_VERCEL_DEPLOY_HOOK', 'https://api.vercel.com/v1/integrations/deploy/YOUR_HOOK_URL' );
// =============================================================================

// Hard limit: max deploys in a rolling 24-hour window. Vercel Hobby allows
// 100/day; we cap at 90 to leave headroom for manual deploys.
define( 'CT_DEPLOY_DAILY_LIMIT', 90 );

// Minimum spacing between deploys derived from the daily limit, ensuring burst
// edits can never exhaust the quota. 90 deploys/day → ~16 min cooldown.
define( 'CT_DEPLOY_COOLDOWN', (int) ( DAY_IN_SECONDS / CT_DEPLOY_DAILY_LIMIT ) );

function ct_trigger_vercel_deploy() {
    if ( ! defined( 'CT_VERCEL_DEPLOY_HOOK' ) || empty( CT_VERCEL_DEPLOY_HOOK ) ) {
        return;
    }
    $count = (int) get_transient( 'ct_deploy_count' );
    if ( $count >= CT_DEPLOY_DAILY_LIMIT ) {
        return;
    }
    set_transient( 'ct_deploy_count', $count + 1, DAY_IN_SECONDS );
    update_option( 'ct_last_deploy_time', time(), false );
    wp_remote_post( CT_VERCEL_DEPLOY_HOOK, [ 'blocking' => false ] );
}

// Fires immediately if outside the cooldown window (covers the common case of
// one save at a time). If a recent deploy happened, schedules one deploy for
// the end of the cooldown window so rapid saves still collapse into one build.
function ct_schedule_vercel_deploy() {
    $last        = (int) get_option( 'ct_last_deploy_time', 0 );
    $in_cooldown = $last && ( time() - $last ) < CT_DEPLOY_COOLDOWN;

    if ( ! $in_cooldown ) {
        ct_trigger_vercel_deploy();
    } elseif ( ! wp_next_scheduled( 'ct_vercel_deploy' ) ) {
        wp_schedule_single_event( $last + CT_DEPLOY_COOLDOWN, 'ct_vercel_deploy' );
    }
}

add_action( 'ct_vercel_deploy', 'ct_trigger_vercel_deploy' );

// =============================================================================
// Deploy Status Dashboard Widget
// =============================================================================

add_action( 'wp_dashboard_setup', function () {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    wp_add_dashboard_widget(
        'ct_deploy_status',
        'Vercel Deploy Status',
        'ct_render_deploy_widget'
    );
} );

// Handle "Deploy Now" form submission before any output.
add_action( 'admin_init', function () {
    if (
        ! isset( $_POST['ct_deploy_now'] ) ||
        ! check_admin_referer( 'ct_deploy_now' ) ||
        ! current_user_can( 'manage_options' )
    ) {
        return;
    }
    // Bypass cooldown and fire immediately.
    delete_option( 'ct_last_deploy_time' );
    ct_trigger_vercel_deploy();
    wp_redirect( add_query_arg( 'ct_deployed', '1', admin_url() ) );
    exit;
} );

function ct_render_deploy_widget() {
    $hook_configured = defined( 'CT_VERCEL_DEPLOY_HOOK' ) && ! empty( CT_VERCEL_DEPLOY_HOOK );
    $last            = (int) get_option( 'ct_last_deploy_time', 0 );
    $count           = (int) get_transient( 'ct_deploy_count' );
    $scheduled_at    = wp_next_scheduled( 'ct_vercel_deploy' );
    $now             = time();

    if ( isset( $_GET['ct_deployed'] ) ) {
        echo '<div class="notice notice-success inline"><p>Deploy triggered.</p></div>';
    }

    echo '<table class="widefat striped" style="margin-bottom:12px"><tbody>';

    // Hook configured?
    $hook_label = $hook_configured ? '<span style="color:#00a32a">&#10003; Configured</span>' : '<span style="color:#d63638">&#10007; Not configured</span>';
    echo '<tr><td>Deploy hook</td><td>' . $hook_label . '</td></tr>';

    // Last deploy
    if ( $last ) {
        $ago = human_time_diff( $last, $now ) . ' ago';
        echo '<tr><td>Last deploy</td><td>' . esc_html( $ago ) . '</td></tr>';
    } else {
        echo '<tr><td>Last deploy</td><td>Never recorded</td></tr>';
    }

    // Deploys today
    $remaining = max( 0, CT_DEPLOY_DAILY_LIMIT - $count );
    echo '<tr><td>Deploys today</td><td>' . esc_html( $count ) . ' / ' . CT_DEPLOY_DAILY_LIMIT . ' (' . esc_html( $remaining ) . ' remaining)</td></tr>';

    // Next deploy / cooldown status
    if ( $scheduled_at ) {
        $secs_until = $scheduled_at - $now;
        if ( $secs_until > 0 ) {
            $mins = ceil( $secs_until / 60 );
            $label = 'Pending &mdash; fires in ~' . $mins . ' min';
        } else {
            $label = 'Pending &mdash; waiting for next page load to fire';
        }
        echo '<tr><td>Status</td><td>' . $label . '</td></tr>';
    } elseif ( $last && ( $now - $last ) < CT_DEPLOY_COOLDOWN ) {
        $secs_left = ( $last + CT_DEPLOY_COOLDOWN ) - $now;
        $mins      = ceil( $secs_left / 60 );
        echo '<tr><td>Status</td><td>Cooldown &mdash; ready in ~' . $mins . ' min</td></tr>';
    } else {
        echo '<tr><td>Status</td><td><span style="color:#00a32a">Ready &mdash; next save deploys immediately</span></td></tr>';
    }

    echo '</tbody></table>';

    if ( $hook_configured && $remaining > 0 ) {
        echo '<form method="post">';
        wp_nonce_field( 'ct_deploy_now' );
        echo '<input type="hidden" name="ct_deploy_now" value="1">';
        submit_button( 'Deploy Now', 'secondary', 'submit', false );
        echo '</form>';
    } elseif ( ! $hook_configured ) {
        echo '<p style="color:#d63638">Add <code>CT_VERCEL_DEPLOY_HOOK</code> to wp-config.php to enable deploys.</p>';
    } else {
        echo '<p style="color:#d63638">Daily deploy limit reached.</p>';
    }
}

$ct_managed_types = [ 'gig', 'song', 'video', 'band_member', 'page' ];

// Trigger on publish / update
add_action( 'save_post', function ( $post_id, $post ) use ( $ct_managed_types ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( wp_is_post_revision( $post_id ) ) return;
    if ( ! in_array( $post->post_type, $ct_managed_types ) ) return;
    if ( $post->post_status !== 'publish' ) return;

    ct_schedule_vercel_deploy();
}, 10, 2 );

// Trigger on trash / delete
add_action( 'trashed_post', function ( $post_id ) use ( $ct_managed_types ) {
    if ( in_array( get_post_type( $post_id ), $ct_managed_types ) ) {
        ct_schedule_vercel_deploy();
    }
} );

// =============================================================================
// Website Photos
//
// Media items opt in to the Media section via a "Show on website" checkbox in
// the media modal / attachment edit screen, so posters and logos in the same
// library stay off the site. The Astro build requests only opted-in photos
// with /media?ct_photo=1 and builds srcset from WordPress's generated sizes.
// =============================================================================

add_filter( 'attachment_fields_to_edit', function ( $fields, $post ) {
    if ( ! wp_attachment_is_image( $post ) ) return $fields;

    $name    = "attachments[{$post->ID}][ct_show_on_site]";
    $checked = checked( (bool) get_post_meta( $post->ID, 'ct_show_on_site', true ), true, false );

    $fields['ct_show_on_site'] = [
        'label' => 'Show on website',
        'input' => 'html',
        'html'  => '<input type="checkbox" id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '" value="1"' . $checked . '>',
        'helps' => 'Adds this photo to the Media section. Alt text and caption are shown too.',
    ];
    return $fields;
}, 10, 2 );

// An unchecked checkbox is simply absent from the submitted fields, so absence
// means "off". Un-flagging deploys here because edit_attachment (below) only
// sees the new, unflagged state.
add_filter( 'attachment_fields_to_save', function ( $post, $attachment ) {
    $was = (bool) get_post_meta( $post['ID'], 'ct_show_on_site', true );
    $now = ! empty( $attachment['ct_show_on_site'] );

    if ( $now ) {
        update_post_meta( $post['ID'], 'ct_show_on_site', 1 );
    } else {
        delete_post_meta( $post['ID'], 'ct_show_on_site' );
    }
    if ( $was && ! $now ) {
        ct_schedule_vercel_deploy();
    }
    return $post;
}, 10, 2 );

add_filter( 'rest_attachment_query', function ( $args, $request ) {
    if ( $request->get_param( 'ct_photo' ) ) {
        $args['meta_query'] = [ [ 'key' => 'ct_show_on_site', 'value' => '1' ] ];
    }
    return $args;
}, 10, 2 );

// Attachments don't go through save_post's publish check above, so edits to a
// flagged photo (alt text, caption, newly checked box) deploy from here.
add_action( 'edit_attachment', function ( $post_id ) {
    if ( get_post_meta( $post_id, 'ct_show_on_site', true ) ) {
        ct_schedule_vercel_deploy();
    }
} );

// Attachments skip the trash by default, so this is the only removal signal.
add_action( 'delete_attachment', function ( $post_id ) {
    if ( get_post_meta( $post_id, 'ct_show_on_site', true ) ) {
        ct_schedule_vercel_deploy();
    }
} );
