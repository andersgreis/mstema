<?php
/**
 * Template for pages
 */
get_header();
?>

<main>
    <?php while (have_posts()) : the_post(); ?>
        <div class="page-header">
            <div class="container">
                <h1><?php the_title(); ?></h1>
            </div>
        </div>
        
        <div class="section">
            <div class="container">
                <div class="page-content">
                    <?php
                    the_content();
                    wp_link_pages(array(
                        'before' => '<div class="page-links">',
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</main>

<?php
get_footer();
