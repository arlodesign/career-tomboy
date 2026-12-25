<?php
// =============================================================================
// Brand page
//
// An admin-only reference for band members: logo downloads, colors, fonts and
// social graphics. Every logged-in user can open it. It has no front-end route.
// The files live in brand/; after changing a logo, rebuild careertomboy-logos.zip.
// =============================================================================

add_action( 'admin_menu', function () {
    add_menu_page(
        'Brand',
        'Brand',
        'read',
        'ct-brand',
        'ct_render_brand_page',
        'dashicons-art',
        3
    );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( $hook !== 'toplevel_page_ct-brand' ) return;

    wp_enqueue_style(
        'ct-brand-fonts',
        'https://fastly-cloud.typenetwork.com/projects/8874/fontface.css?6956d921',
        [],
        null
    );
} );

function ct_render_brand_page() {
    $base = get_stylesheet_directory_uri() . '/brand';

    $variants = [ 'black' => 'Black', 'strawberry' => 'Strawberry', 'papaya' => 'Papaya', 'pumpkin' => 'Pumpkin', 'plum' => 'Plum', 'lime' => 'Lime', 'grayscale' => 'Grayscale' ];
    $logos    = [ 'logo' => 'Main logo', 'alt' => 'Alternate logo (ct monogram)' ];

    $palette = [
        'Core'       => [ 'CT Black' => '#1f0760', 'White' => '#fef1db', 'Blue (accent)' => '#3f3bda' ],
        'Papaya'     => [ 'Papaya' => '#fe9f90', 'Tint' => '#ffd6c6', 'Overprint' => '#1f0540' ],
        'Pumpkin'    => [ 'Pumpkin' => '#e1af62', 'Tint' => '#f5ddb7', 'Overprint' => '#1b052b' ],
        'Lime'       => [ 'Lime' => '#9fd96f', 'Tint' => '#e2e9bb', 'Overprint' => '#140531' ],
        'Plum'       => [ 'Plum' => '#da89c8', 'Tint' => '#f4d1d5', 'Overprint' => '#1b0458' ],
        'Strawberry' => [ 'Strawberry' => '#ff4959', 'Tint' => '#ffbeb4', 'Overprint' => '#1e0228' ],
        'Grayscale'  => [ 'GS Black' => '#231f20', 'GS Gray' => '#414042', 'GS Gray Tint' => '#dcddde', 'GS White' => '#f1f2f2' ],
    ];

    $fonts = [
        'Headings' => [ 'Input Serif Compressed Black Italic', "InputSerifCompressed-BlackItalic, 'Input Serif Comp Bla It'" ],
        'Bold'     => [ 'Input Serif Bold', "InputSerif-Bold, 'Input Serif Bd'" ],
        'Body'     => [ 'Input Serif Regular', "InputSerif, 'Input Serif Reg'" ],
    ];

    $social = [
        'facebook'       => 'Facebook',
        'social-heading' => 'Social heading',
        'open-graph'     => 'Link preview',
    ];
    ?>
    <style>
        .ct-brand h2 { margin-top: 2em; }
        .ct-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
        .ct-card { margin: 0; background: #fff; border: 1px solid #c3c4c7; }
        .ct-preview { height: 160px; padding: 16px; display: flex; align-items: center; justify-content: center; background: #fef1db; }
        .ct-preview img { max-width: 100%; max-height: 100%; }
        .ct-card figcaption { padding: 8px 12px; display: flex; justify-content: space-between; gap: 8px; flex-wrap: wrap; }
        .ct-swatches { display: flex; flex-wrap: wrap; gap: 12px; }
        .ct-swatch { width: 140px; background: #fff; border: 1px solid #c3c4c7; }
        .ct-chip { height: 80px; }
        .ct-swatch div:last-child { padding: 8px; }
        .ct-swatch code { user-select: all; }
        .ct-type { font-size: 32px; line-height: 1.2; color: #1f0760; }
    </style>
    <div class="wrap ct-brand">
        <h1>Brand</h1>
        <p>Logos, colors and fonts for merch, flyers and anything else with our name on it.</p>

        <h2>Logos</h2>
        <p><strong>Ordering stickers or merch?</strong> Send the printer the <strong>SVG</strong>. It stays sharp at any size. The PNGs are small and meant for screens.</p>
        <p><a class="button button-primary" href="<?php echo esc_url( "$base/careertomboy-logos.zip" ); ?>" download>Download all logos (.zip)</a></p>

        <?php foreach ( $logos as $kind => $heading ) : ?>
            <h3><?php echo esc_html( $heading ); ?></h3>
            <div class="ct-grid">
                <?php foreach ( $variants as $slug => $label ) : $file = "$base/logos/careertomboy-$kind-$slug"; ?>
                    <figure class="ct-card">
                        <div class="ct-preview"><img src="<?php echo esc_url( "$file.svg" ); ?>" alt="<?php echo esc_attr( "$heading, $label" ); ?>"></div>
                        <figcaption>
                            <strong><?php echo esc_html( $label ); ?></strong>
                            <span>
                                <a href="<?php echo esc_url( "$file.svg" ); ?>" download>SVG</a> |
                                <a href="<?php echo esc_url( "$file.png" ); ?>" download>PNG</a>
                            </span>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <h2>Colors</h2>
        <p>Click a hex code to select it. Designs should still be mostly the darkest color.</p>
        <p><strong>About the Overprint colors:</strong> our look is a screenprint with its layers misregistered, so the CT Black layer sits slightly off from the color layer. Each Overprint color is specifically for where CT Black is overprinted on that color.</p>
        <p><a class="button" href="<?php echo esc_url( "$base/careertomboy-palette.ase" ); ?>" download>Download Adobe swatches (.ase)</a></p>
        <?php foreach ( $palette as $group => $colors ) : ?>
            <h3><?php echo esc_html( $group ); ?></h3>
            <div class="ct-swatches">
                <?php foreach ( $colors as $name => $hex ) : ?>
                    <div class="ct-swatch">
                        <div class="ct-chip" style="background: <?php echo esc_attr( $hex ); ?>"></div>
                        <div>
                            <strong><?php echo esc_html( $name ); ?></strong><br>
                            <code><?php echo esc_html( $hex ); ?></code><br>
                            RGB <?php echo esc_html( implode( ', ', sscanf( $hex, '#%2x%2x%2x' ) ) ); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <h2>Fonts</h2>
        <p>We use <strong>Input Serif</strong>, served on the website by Type Network.</p>
        <?php foreach ( $fonts as $use => [ $name, $family ] ) : ?>
            <p><strong><?php echo esc_html( $use ); ?>:</strong> <?php echo esc_html( $name ); ?></p>
            <p class="ct-type" style="font-family: <?php echo esc_attr( $family ); ?>, Georgia, serif">Alternative classics and deep cuts</p>
        <?php endforeach; ?>

        <h2>Social graphics</h2>
        <div class="ct-grid">
            <?php foreach ( $social as $slug => $label ) : $url = "$base/social/careertomboy-$slug.png"; ?>
                <figure class="ct-card">
                    <div class="ct-preview"><img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $label ); ?>"></div>
                    <figcaption>
                        <strong><?php echo esc_html( $label ); ?></strong>
                        <a href="<?php echo esc_url( $url ); ?>" download>PNG</a>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}
