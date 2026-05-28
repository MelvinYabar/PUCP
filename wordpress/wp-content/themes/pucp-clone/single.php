<?php get_header(); ?>

<main id="contenido-principal" class="main-section">
    <div class="container-bootstrap w-container">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article <?php post_class('pucp-single-entry'); ?>>
                <div class="etiqueta2">
                    <?php
                    $cats = get_the_category();
                    echo $cats ? esc_html($cats[0]->name) : 'PUCP';
                    ?>
                </div>
                <h1 class="heading"><?php the_title(); ?></h1>
                <p class="fecha"><?php echo esc_html(get_the_date('d/m/Y')); ?></p>

                <?php $pucp_image_url = pucp_get_post_image_url(get_the_ID(), 'large'); ?>
                <?php if ($pucp_image_url) : ?>
                    <div class="pucp-single-image">
                        <img src="<?php echo esc_url($pucp_image_url); ?>" alt="<?php the_title_attribute(); ?>">
                    </div>
                <?php endif; ?>

                <div class="pucp-single-content">
                    <?php the_content(); ?>
                </div>

                <div class="pucp-single-actions">
                    <a class="cta w-button" href="<?php echo esc_url(home_url('/')); ?>">Volver a la portada</a>
                    <a class="cta w-button" href="<?php echo esc_url(home_url('/category/agenda/')); ?>">Ver agenda</a>
                </div>
            </article>
        <?php endwhile; endif; ?>
    </div>
</main>

<?php get_footer(); ?>
