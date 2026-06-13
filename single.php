<?php get_header(); ?>

<main class="container">

    <?php
    while ( have_posts() ) :
        the_post();
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>

            <h1><?php the_title(); ?></h1>

            <div class="post-meta">
                Posted on <?php echo esc_html( get_the_date() ); ?>
                by <?php the_author(); ?>
            </div>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="post-thumbnail">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="post-content">
                <?php the_content(); ?>
            </div>

        </article>

        <?php
        the_post_navigation();

    endwhile;
    ?>

</main>

<?php get_footer(); ?>