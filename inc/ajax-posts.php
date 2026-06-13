<?php
/**
 * AJAX posts filter functionality.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function theon_enqueue_ajax_posts_script() {
    wp_enqueue_script(
        'theon-ajax-posts',
        get_template_directory_uri() . '/assets/js/ajax-posts.js',
        array(),
        '1.0',
        true
    );

    wp_localize_script(
        'theon-ajax-posts',
        'theon_ajax',
        array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
        )
    );
}
add_action( 'wp_enqueue_scripts', 'theon_enqueue_ajax_posts_script' );


function theon_filter_posts_by_category() {
    $category_id = isset( $_POST['category_id'] ) ? absint( $_POST['category_id'] ) : 0;

    if ( ! $category_id ) {
        echo '<p>No category selected.</p>';
        wp_die();
    }

    $posts_query = new WP_Query( array(
        'post_type'      => 'post',
        'posts_per_page' => 10,
        'cat'            => $category_id,
    ) );

    if ( $posts_query->have_posts() ) {
        while ( $posts_query->have_posts() ) {
            $posts_query->the_post();
            ?>

            <article class="post-card">
                <h2>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h2>

                <p><?php echo esc_html( get_the_excerpt() ); ?></p>
            </article>

            <?php
        }

        wp_reset_postdata();
    } else {
        echo '<p>No posts found in this category.</p>';
    }

    wp_die();
}
add_action( 'wp_ajax_theon_filter_posts', 'theon_filter_posts_by_category' );
add_action( 'wp_ajax_nopriv_theon_filter_posts', 'theon_filter_posts_by_category' );