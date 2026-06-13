<?php
/**
 * Template Name: Ajax Posts Page
 */

get_header();

$categories = get_categories();
?>

<main class="container">
    <h1>Posts by Category</h1>

    <select id="category-filter">
        <option value="">Select Category</option>

        <?php foreach ( $categories as $category ) : ?>
            <option value="<?php echo esc_attr( $category->term_id ); ?>">
                <?php echo esc_html( $category->name ); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <div id="posts-result">
        <p>Please select a category.</p>
    </div>
</main>

<?php get_footer(); ?>