<?php get_header(); ?>

<main id="contenido-principal" class="main-section">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <?php
                if (have_posts()) :
                    while (have_posts()) : the_post();
                        ?>
                        <article <?php post_class(); ?>>
                            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <div class="entry-meta">
                                <span><?php echo get_the_date(); ?></span>
                                <span><?php the_category(', '); ?></span>
                            </div>
                            <div class="entry-content">
                                <?php the_excerpt(); ?>
                            </div>
                        </article>
                        <?php
                    endwhile;
                    the_posts_pagination();
                else :
                    echo '<p>No hay publicaciones aún.</p>';
                endif;
                ?>
            </div>
            <div class="col-md-4">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>