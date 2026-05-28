<?php get_header(); ?>

<main id="contenido-principal" class="main-section">
    <div class="container-bootstrap w-container">
        <h1 class="heading"><?php single_cat_title(); ?></h1>
        <?php if (category_description()) : ?>
            <div class="pucp-archive-description"><?php echo category_description(); ?></div>
        <?php endif; ?>

        <div class="w-layout-grid grid grid-3-home pucp-archive-grid">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article <?php post_class('collection-item-2 w-dyn-item'); ?>>
                    <a aria-label="<?php the_title_attribute(); ?>" href="<?php the_permalink(); ?>" class="enlace-noticias w-inline-block">
                        <img alt="<?php the_title_attribute(); ?>" loading="lazy" src="<?php echo esc_url(pucp_get_post_image_url(get_the_ID(), 'medium_large')); ?>" class="image-4 noticias">
                        <div class="div-block">
                            <div class="etiqueta2"><?php echo esc_html(get_the_date('d/m/Y')); ?></div>
                            <h2 class="heading-2"><?php the_title(); ?></h2>
                            <p><?php echo esc_html(get_the_excerpt()); ?></p>
                        </div>
                    </a>
                </article>
            <?php endwhile; else : ?>
                <p>No hay contenido publicado en esta seccion.</p>
            <?php endif; ?>
        </div>

        <?php the_posts_pagination(); ?>
    </div>
</main>

<?php get_footer(); ?>
