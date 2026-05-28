<?php get_header(); ?>
<main class="section">
    <div class="container">
        <h2><?php single_post_title(); ?></h2>
        <div class="grid">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article class="card">
                    <div class="card-content">
                        <small><?php echo esc_html(get_the_date('d/m/Y')); ?></small>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html(get_the_excerpt()); ?></p>
                    </div>
                </article>
            <?php endwhile; endif; ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>
