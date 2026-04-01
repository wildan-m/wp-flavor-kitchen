<?php
/**
 * Template Name: Menu
 *
 * Displays the full restaurant menu organized by category,
 * with client-side filtering and REST API integration.
 *
 * @package FlavorKitchen
 */

get_header();
?>

<!-- Page Banner -->
<section class="page-banner" <?php if ( has_post_thumbnail() ) : ?>style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'fk-hero' ) ); ?>');"<?php endif; ?>>
    <div class="container">
        <div class="page-banner__content">
            <h1><?php the_title(); ?></h1>
            <p><?php esc_html_e( 'Seasonal dishes crafted with locally sourced ingredients', 'flavor-kitchen' ); ?></p>
        </div>
        <?php fk_breadcrumbs(); ?>
    </div>
</section>

<!-- Menu Content -->
<section class="section">
    <div class="container">
        <?php
        // Retrieve all menu categories for filtering
        $categories = get_terms( array(
            'taxonomy'   => 'fk_menu_category',
            'hide_empty' => true,
        ) );
        ?>

        <?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
            <div class="menu-categories" role="tablist">
                <button class="active" data-category="all" role="tab" aria-selected="true">
                    <?php esc_html_e( 'All', 'flavor-kitchen' ); ?>
                </button>
                <?php foreach ( $categories as $cat ) : ?>
                    <button data-category="<?php echo esc_attr( $cat->slug ); ?>" role="tab" aria-selected="false">
                        <?php echo esc_html( $cat->name ); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="grid grid--2" id="menu-grid">
            <?php
            $menu_items = new WP_Query( array(
                'post_type'      => 'fk_menu_item',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
            ) );

            if ( $menu_items->have_posts() ) :
                while ( $menu_items->have_posts() ) :
                    $menu_items->the_post();

                    $item_categories = wp_get_post_terms( get_the_ID(), 'fk_menu_category', array( 'fields' => 'slugs' ) );
                    $category_slugs  = implode( ' ', $item_categories );
                    $price           = get_post_meta( get_the_ID(), '_fk_price', true );
                    $tags_raw        = get_post_meta( get_the_ID(), '_fk_tags', true );
                    $tags            = $tags_raw ? array_map( 'trim', explode( ',', $tags_raw ) ) : array();
            ?>
                <div class="menu-item" data-categories="<?php echo esc_attr( $category_slugs ); ?>">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="menu-item__image">
                            <?php the_post_thumbnail( 'fk-menu-thumb' ); ?>
                        </div>
                    <?php endif; ?>
                    <div class="menu-item__content">
                        <div class="menu-item__header">
                            <h3><?php the_title(); ?></h3>
                            <?php if ( $price ) : ?>
                                <span class="menu-item__price">$<?php echo esc_html( $price ); ?></span>
                            <?php endif; ?>
                        </div>
                        <p class="menu-item__description"><?php echo esc_html( wp_trim_words( get_the_content(), 25 ) ); ?></p>
                        <?php if ( $tags ) : ?>
                            <div class="menu-item__tags">
                                <?php foreach ( $tags as $tag ) : ?>
                                    <span class="menu-item__tag"><?php echo esc_html( $tag ); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
            ?>
                <p style="grid-column: 1 / -1; text-align: center; color: var(--color-text-light);">
                    <?php esc_html_e( 'Menu items will be added soon. Please check back later.', 'flavor-kitchen' ); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
