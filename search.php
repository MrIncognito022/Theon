<?php get_header(); ?>

<main class="container">

    <h1>
        Search results for: <?php echo esc_html( get_search_query() ); ?>
    </h1>

    <?php if ( have_posts() ) : ?>

        <?php
        while ( have_posts() ) :
            the_post();

            get_template_part( 'template-parts/content' );

        endwhile;
        ?>

    <?php else : ?>

        <p>No search results found.</p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>