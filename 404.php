<?php get_header(); ?>

<main class="container">

    <div class="post-card">
        <h1>Page Not Found</h1>
        <p>Sorry, the page you are looking for does not exist.</p>

        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
            Go back to homepage
        </a>
    </div>

</main>

<?php get_footer(); ?>