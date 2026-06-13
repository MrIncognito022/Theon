<?php get_header(); ?>

<main class="container">

    <h1><?php the_archive_title(); ?></h1>

    <?php if ( have_posts() ) : ?>

        <?php
        while ( have_posts() ) :
            the_post();

            get_template_part( 'template-parts/content' );

        endwhile;
        ?>

    <?php else : ?>

        <p>No posts found in this archive.</p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>