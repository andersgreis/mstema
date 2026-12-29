<?php
/**
 * Main template file
 */
get_header();
?>

<main class="section">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="grid grid-3">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="post-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-card-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('card-thumb'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        <div class="post-card-content">
                            <div class="post-card-meta">
                                <?php echo get_the_date(); ?>
                            </div>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <?php the_excerpt(); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            
            <div style="margin-top: var(--space-8); text-align: center;">
                <?php the_posts_pagination(); ?>
            </div>
        <?php else : ?>
            <p>Ingen indlæg fundet.</p>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
