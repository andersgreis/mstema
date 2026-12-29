<?php
/**
 * Template for single posts
 */
get_header();
?>

<main>
    <?php while (have_posts()) : the_post(); ?>
        <article>
            <div class="page-header">
                <div class="container">
                    <div class="post-card-meta" style="margin-bottom: var(--space-2);">
                        <?php echo get_the_date(); ?> · <?php the_category(', '); ?>
                    </div>
                    <h1><?php the_title(); ?></h1>
                </div>
            </div>
            
            <div class="section">
                <div class="container" style="max-width: 800px;">
                    <?php if (has_post_thumbnail()) : ?>
                        <div style="margin-bottom: var(--space-8); border-radius: var(--radius-lg); overflow: hidden;">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>
                    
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
        </article>
    <?php endwhile; ?>
</main>

<?php
get_footer();
