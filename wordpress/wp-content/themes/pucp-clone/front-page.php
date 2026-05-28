<?php get_header(); ?>

    <main id="contenido-principal" class="main-section first">
        <div class="container-bootstrap noticias">
            <!-- Noticia destacada -->
            <div class="w-dyn-list">
                <div role="list" class="collection-list-2 w-dyn-items">
                    <?php
                    $featured = new WP_Query(array('posts_per_page' => 1, 'meta_key' => '_is_featured', 'meta_value' => '1'));
                    if ($featured->have_posts()) :
                        while ($featured->have_posts()) : $featured->the_post();
                    ?>
                    <div role="listitem" class="collection-item w-dyn-item"
                        style='background-image:url("<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full') ?: 'https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2026/05/25100447/web-1920x1080-Interfacultades-2026-grafica-home.jpg'; ?>")'> 
                        <a aria-label="<?php the_title(); ?>" href="<?php the_permalink(); ?>" class="enlace-noticia-destacada w-inline-block">
                            <div class="sombra light-contrast"></div>
                            <div class="wrap-texto-destacado">
                                <div class="etiqueta"><?php
                                    $cats = get_the_category();
                                    echo $cats ? esc_html($cats[0]->name) : 'Campus y comunidad';
                                ?></div>
                                <h2 class="heading"><?php the_title(); ?></h2>
                            </div>
                        </a>
                    </div>
                    <?php endwhile; wp_reset_postdata(); else : ?>
                    <!-- Fallback estático -->
                    <div role="listitem" class="collection-item w-dyn-item"
                        style='background-image:url("https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2026/05/25100447/web-1920x1080-Interfacultades-2026-grafica-home.jpg")'>
                        <a aria-label="" href="#" class="enlace-noticia-destacada w-inline-block">
                            <div class="sombra light-contrast"></div>
                            <div class="wrap-texto-destacado">
                                <div class="etiqueta">Campus y comunidad</div>
                                <h2 class="heading">Juegos Interfacultades 2026: deporte, tradición y un sentimiento que nos une</h2>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <!-- Noticias secundarias -->
            <div class="w-dyn-list">
                <div role="list" class="collection-list w-dyn-items">
                    <?php
                    $news = new WP_Query(array('posts_per_page' => 2, 'offset' => 1));
                    if ($news->have_posts()) :
                        while ($news->have_posts()) : $news->the_post();
                    ?>
                    <div role="listitem" class="collection-item-2 w-dyn-item">
                        <a aria-label="<?php the_title(); ?>" href="<?php the_permalink(); ?>" class="enlace-noticias w-inline-block">
                            <img alt="<?php the_title(); ?>" loading="lazy" src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'medium_large') ?: 'https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2026/05/25131950/firma-enciclica-home.jpg'); ?>" class="image-4 noticias">
                            <div class="div-block">
                                <div class="etiqueta2"><?php
                                    $cats = get_the_category();
                                    echo $cats ? esc_html($cats[0]->name) : 'Actualidad';
                                ?></div>
                                <h3 class="heading-2"><?php the_title(); ?></h3>
                            </div>
                        </a>
                    </div>
                    <?php endwhile; wp_reset_postdata(); else : ?>
                    <!-- Fallback estático -->
                    <div role="listitem" class="collection-item-2 w-dyn-item">
                        <a aria-label="" href="#" class="enlace-noticias w-inline-block">
                            <img alt="Noticia" loading="lazy" src="https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2026/05/25131950/firma-enciclica-home.jpg" class="image-4 noticias">
                            <div class="div-block">
                                <div class="etiqueta2">Actualidad</div>
                                <h3 class="heading-2">Magnifica humanitas: el llamado del Papa León XIV</h3>
                            </div>
                        </a>
                    </div>
                    <div role="listitem" class="collection-item-2 w-dyn-item">
                        <a aria-label="" href="#" class="enlace-noticias w-inline-block">
                            <img alt="Noticia" loading="lazy" src="https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2026/05/21154310/web-1920x1080-reunion-autoridades-y-estudiantes.jpg-scaled-1.jpeg" class="image-4 noticias">
                            <div class="div-block">
                                <div class="etiqueta2">Institucional</div>
                                <h3 class="heading-2">Estudiantes y autoridades consiguen un acuerdo basado en el diálogo</h3>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="div-block-12 var-1">
            <div class="div-block-9 var-1">
                <a aria-label="Ir a puntoedu" href="https://puntoedu.pucp.edu.pe/" rel="noopener noreferrer" target="_blank" class="cta puntoedu w-button">IR a PuntoEdu</a>
            </div>
        </div>
    </main>

    <!-- Accesos directos -->
    <section>
        <div class="w-layout-grid container-bootstrap grid grid-3-home">
            <a href="https://www.pucp.edu.pe/la-universidad/directorio-de-unidades/?tipo%5B%5D=Facultades&amp;tipo%5B%5D=Departamentos" class="enlace-destacado _1 w-inline-block">
                <h3 class="h2-accesos-directos">Facultades y departamentos</h3>
                <img src="https://www.pucp.edu.pe/wp-content/themes/home-theme/parts/images/arrow.svg" loading="lazy" alt="Facultades y departamentos" class="arrow">
            </a>
            <a href="https://www.pucp.edu.pe/la-universidad/directorio-de-unidades/?tipo%5B%5D=Centros+e+Institutos" class="enlace-destacado _2 w-inline-block">
                <h3 class="h2-accesos-directos">Centros e institutos</h3>
                <img src="https://www.pucp.edu.pe/wp-content/themes/home-theme/parts/images/arrow.svg" loading="lazy" alt="Centros e institutos" class="arrow">
            </a>
            <a href="https://pucp.medicalcloud.pro/" rel="noopener noreferrer" target="_blank" class="enlace-destacado _3 hide-full w-inline-block">
                <h3 class="h2-accesos-directos">Medical Cloud PUCP</h3>
                <img src="https://www.pucp.edu.pe/wp-content/themes/home-theme/parts/images/arrow.svg" loading="lazy" alt="Medical Cloud PUCP" class="arrow">
            </a>
            <a href="https://www.pucp.edu.pe/consulta-devoluciones/" class="enlace-destacado _4 w-inline-block">
                <h3 class="h2-accesos-directos">Consulta de devoluciones</h3>
                <img src="https://www.pucp.edu.pe/wp-content/themes/home-theme/parts/images/arrow.svg" loading="lazy" alt="Consulta de devoluciones" class="arrow">
            </a>
        </div>
    </section>

    <!-- Servicios agregados por el plugin PUCP Campus Tools -->
    <section class="main-section">
        <div class="container-bootstrap w-container">
            <h2>Servicios PUCP</h2>
            <?php echo do_shortcode('[pucp_servicios limit="3"]'); ?>
        </div>
    </section>

    <!-- Agenda PUCP -->
    <section class="main-section">
        <div class="container-bootstrap w-container">
            <h2>Agenda PUCP</h2>
            <div class="container-agenda">
                <div class="div-block-3">
                    <div class="collection-list-wrapper-2 w-dyn-list">
                        <div role="list" class="collection-list-3 w-dyn-items">
                            <?php
                            $agenda = new WP_Query(array('posts_per_page' => 4, 'category_name' => 'agenda'));
                            if ($agenda->have_posts()) :
                                while ($agenda->have_posts()) : $agenda->the_post();
                            ?>
                            <div role="listitem" class="collection-item-3 w-dyn-item">
                                <a aria-label="<?php the_title(); ?>" href="<?php the_permalink(); ?>" class="enlace-noticias agenda w-inline-block">
                                    <img loading="lazy" src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: 'https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2026/05/21114806/Peru_Democratico_Agenda591x400_c46830c6d3.jpeg'); ?>" alt="<?php the_title(); ?>" class="image-4 eventos">
                                    <div class="div-block">
                                        <div class="etiqueta2"><?php
                                            $cats = get_the_category();
                                            echo $cats ? esc_html($cats[0]->name) : 'Evento';
                                        ?></div>
                                        <h3 class="heading-2"><?php the_title(); ?></h3>
                                        <div class="fecha"><?php echo get_the_date('d/m/Y'); ?></div>
                                    </div>
                                </a>
                            </div>
                            <?php endwhile; wp_reset_postdata(); else : ?>
                            <!-- Fallback estático con eventos de ejemplo -->
                            <div role="listitem" class="collection-item-3 w-dyn-item">
                                <a aria-label="Perú democrático" href="#" class="enlace-noticias agenda w-inline-block">
                                    <img loading="lazy" src="https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2026/05/21114806/Peru_Democratico_Agenda591x400_c46830c6d3.jpeg" alt="Perú democrático" class="image-4 eventos">
                                    <div class="div-block">
                                        <div class="etiqueta2">Acto institucional</div>
                                        <h3 class="heading-2">Perú democrático: responsabilidad común</h3>
                                        <div class="fecha">26/05/2026</div>
                                    </div>
                                </a>
                            </div>
                            <div role="listitem" class="collection-item-3 w-dyn-item">
                                <a aria-label="Coro Femenino PUCP" href="#" class="enlace-noticias agenda w-inline-block">
                                    <img loading="lazy" src="https://s3.amazonaws.com/files.pucp.edu.pe/homepucp/uploads/2026/05/21114330/AGENDA_PUCP_GRAFICA_DACU_93ff73d614.jpeg" alt="Coro Femenino PUCP" class="image-4 eventos">
                                    <div class="div-block">
                                        <div class="etiqueta2">Presentación</div>
                                        <h3 class="heading-2">Coro Femenino PUCP | Temporada de conciertos "Vox Laudis"</h3>
                                        <div class="fecha">28/05/2026</div>
                                    </div>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <a href="https://agenda.pucp.edu.pe/home/" rel="noopener noreferrer" target="_blank" class="cta w-button">ver Agenda PUCP</a>
                </div>
                <div class="w-layout-grid grid-3">
                    <a href="https://puntoedu.pucp.edu.pe/pucp-en-prensa/" rel="noopener noreferrer" target="_blank" class="enlaces-externos _1 w-inline-block">
                        <img src="https://cdn.prod.website-files.com/60b56cdf18d38e15ce088579/60b96fef0fe97dbc464d6f2e_Group%20475.png" loading="lazy" alt="PUCP en prensa" class="image-6">
                    </a>
                    <a href="https://api.whatsapp.com/send?phone=51964300122" rel="noopener noreferrer" target="_blank" class="enlaces-externos _2 w-inline-block">
                        <img src="https://cdn.prod.website-files.com/60b56cdf18d38e15ce088579/645d466e6cc2e469fbd4cc43_kto-opt.jpg" loading="lazy" alt="Chatbot K-TO" class="image-6 var-1">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- PUCP en Cifras (editable desde Customizer) -->
    <section class="seccion-cifras">
        <div class="container-bootstrap w-container">
            <h2 class="heading-4">PUCP en Cifras</h2>
            <div class="collection-list-wrapper w-dyn-list">
                <div role="list" class="collection-list-4 w-dyn-items">
                    <div role="listitem" class="fondo-cifra w-dyn-item">
                        <div class="texto-cifra w-richtext">
                            <p>Fundada en</p>
                            <h3><?php echo esc_html(get_theme_mod('pucp_fundada', '1917')); ?></h3>
                        </div>
                    </div>
                    <div role="listitem" class="fondo-cifra w-dyn-item">
                        <div class="texto-cifra w-richtext">
                            <p>La universidad</p>
                            <h3><?php echo esc_html(get_theme_mod('pucp_ranking_peru', '#1')); ?></h3>
                            <p>en Perú<br />
                                <em><?php echo esc_html(get_theme_mod('pucp_ranking_peru_desc', 'según el ranking QS Mundial 2026')); ?></em>
                            </p>
                        </div>
                    </div>
                    <div role="listitem" class="fondo-cifra w-dyn-item">
                        <div class="texto-cifra w-richtext">
                            <p>La universidad</p>
                            <h3><?php echo esc_html(get_theme_mod('pucp_ranking_latam', '#11')); ?></h3>
                            <p><em>en Latinoamérica<br />
                                <?php echo esc_html(get_theme_mod('pucp_ranking_latam_desc', 'según el ranking QS Mundial 2026')); ?></em></p>
                        </div>
                    </div>
                    <div role="listitem" class="fondo-cifra w-dyn-item">
                        <div class="texto-cifra w-richtext">
                            <h3><strong><?php echo esc_html(get_theme_mod('pucp_estudiantes', '31,516')); ?></strong></h3>
                            <p>estudiantes de pregrado y posgrado</p>
                            <p><em><?php echo esc_html(get_theme_mod('pucp_estudiantes_periodo', 'al 2025-2')); ?></em></p>
                        </div>
                    </div>
                    <div role="listitem" class="fondo-cifra w-dyn-item">
                        <div class="texto-cifra w-richtext">
                            <h3><?php echo esc_html(get_theme_mod('pucp_carreras', '66')); ?></h3>
                            <p>carreras de admisión</p>
                            <h3><?php echo esc_html(get_theme_mod('pucp_posgrado', '175')); ?></h3>
                            <p>programas de posgrado</p>
                        </div>
                    </div>
                    <div role="listitem" class="fondo-cifra w-dyn-item">
                        <div class="texto-cifra w-richtext">
                            <h3><?php echo esc_html(get_theme_mod('pucp_investigadores', '535')); ?></h3>
                            <p>Investigadores inscritos en RENACYT</p>
                        </div>
                    </div>
                </div>
            </div>
            <a href="https://www.pucp.edu.pe/la-universidad/nuestra-universidad/pucp-cifras/datos-academicos/" class="cta w-button">Ver todas las cifras</a>
        </div>
    </section>

    <!-- Más información -->
    <section class="main-section">
        <div class="container-bootstrap w-container">
            <h2 class="more-informtaion"><strong>Más información:</strong></h2>
            <div class="w-dyn-list">
                <div role="list" class="collection-list-5 w-dyn-items">
                    <div role="listitem" class="w-dyn-item">
                        <a style="background-image:url('https://cdn.prod.website-files.com/60b59233140f023b2d9768b5/60f1dd68fadff30a88c5b129_estudiantes.jpg')"
                            href="https://estudiante.pucp.edu.pe/" rel="noopener noreferrer" target="_blank" class="enlaces w-inline-block">
                            <div class="text-block-4">Estudiantes</div>
                        </a>
                    </div>
                    <div role="listitem" class="w-dyn-item">
                        <a style="background-image:url('https://cdn.prod.website-files.com/60b59233140f023b2d9768b5/60f1dd3dc79d863815c12ef4_postulantes.jpg')"
                            href="https://admision.pucp.edu.pe/guia-del-postulante" rel="noopener noreferrer" target="_blank" class="enlaces w-inline-block">
                            <div class="text-block-4">Postulantes</div>
                        </a>
                    </div>
                    <div role="listitem" class="w-dyn-item">
                        <a style="background-image:url('https://cdn.prod.website-files.com/60b59233140f023b2d9768b5/645d4abb63dfb01f7093de5b_imagen_docentes_opt.jpg')"
                            href="http://profesorado.pucp.edu.pe/" rel="noopener noreferrer" target="_blank" class="enlaces w-inline-block">
                            <div class="text-block-4">Profesores</div>
                        </a>
                    </div>
                    <div role="listitem" class="w-dyn-item">
                        <a style="background-image:url('https://cdn.prod.website-files.com/60b59233140f023b2d9768b5/60ee08e19a7d9a3f11063451_ADMINISTRATIVOS.jpg')"
                            href="https://administrativo.pucp.edu.pe/" rel="noopener noreferrer" target="_blank" class="enlaces w-inline-block">
                            <div class="text-block-4">Administrativos</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
