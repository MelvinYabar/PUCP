<?php get_header(); ?>

<main>
    <section class="hero">
        <div class="container">
            <span class="tag">Campus y comunidad</span>
            <h1>Juegos Interfacultades 2026: deporte, tradicion y un sentimiento que nos une</h1>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>Noticias PUCP</h2>
            <div class="grid">
                <?php
                $news = new WP_Query(array('posts_per_page' => 3, 'post_type' => 'post', 'category_name' => 'actualidad,campus-y-comunidad,institucional,admision'));
                if ($news->have_posts()) :
                    while ($news->have_posts()) : $news->the_post();
                ?>
                    <article class="card">
                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'medium_large') ?: 'https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2026/05/25131950/firma-enciclica-home.jpg'); ?>" alt="<?php the_title_attribute(); ?>">
                        <div class="card-content">
                            <small><?php $cats = get_the_category(); echo $cats ? esc_html($cats[0]->name) : 'Actualidad'; ?></small>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </div>
    </section>

    <section class="section alt">
        <div class="container">
            <h2>Accesos directos</h2>
            <div class="grid">
                <a class="quick" href="#">Facultades y departamentos</a>
                <a class="quick" href="#">Centros e institutos</a>
                <a class="quick" href="#">Consulta de devoluciones</a>
                <a class="quick" href="#">Medical Cloud PUCP</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>Servicios PUCP</h2>
            <?php echo do_shortcode('[pucp_servicios limit="3"]'); ?>
        </div>
    </section>

    <section class="section alt">
        <div class="container">
            <h2>Agenda PUCP</h2>
            <div class="grid">
                <?php
                $agenda = new WP_Query(array('posts_per_page' => 2, 'post_type' => 'post', 'category_name' => 'agenda'));
                if ($agenda->have_posts()) :
                    while ($agenda->have_posts()) : $agenda->the_post();
                ?>
                    <article class="card">
                        <img src="https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2026/05/21114806/Peru_Democratico_Agenda591x400_c46830c6d3.jpeg" alt="<?php the_title_attribute(); ?>">
                        <div class="card-content">
                            <small><?php echo esc_html(get_the_date('d/m/Y')); ?></small>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>PUCP en Cifras</h2>
            <div class="stats">
                <div class="stat"><strong>1917</strong><span>Fundada en</span></div>
                <div class="stat"><strong>#1</strong><span>Universidad en Peru</span></div>
                <div class="stat"><strong>31,516</strong><span>Estudiantes</span></div>
                <div class="stat"><strong>66</strong><span>Carreras de admision</span></div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
