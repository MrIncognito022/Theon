<article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>

    <?php if (has_post_thumbnail()): ?>
        <div class="post-thumbnail">
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('medium_large'); ?>
            </a>
        </div>
    <?php endif; ?>

    <h2>
        <a href="<?php the_permalink(); ?>">
            <?php the_title(); ?>
        </a>
    </h2>

    <div class="post-meta">
        Posted on <?php echo esc_html(get_the_date()); ?>
        by <?php the_author(); ?>
    </div>

    <div class="post-excerpt">
        <?php the_excerpt(); ?>
    </div>

    <a href="<?php the_permalink(); ?>">Read More</a>

</article>