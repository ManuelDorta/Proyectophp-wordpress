<body>
    <header>
        <div class="logo">
            <?php 
            if ( function_exists('get_site_icon_url') && has_site_icon() ) : 
                $favicon_url = get_site_icon_url();
            ?>
                <a href="<?php echo home_url(); ?>">
                    <img src="<?php echo esc_url($favicon_url); ?>" alt="<?php bloginfo('name'); ?>" class="site-icon">
                </a>
            <?php else : ?>
                <a href="<?php echo home_url(); ?>">
                    <h1><?php bloginfo('name'); ?></h1>
                </a>
            <?php endif; ?>
        </div>
        <div class="TituloHeader">
            <?php get_header(); ?>
        </div>
    </header>
    <main>
        <section class="noticias">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) : the_post(); ?>
                    <article class="noticia">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="imagen-destacada">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
                        <p class="fecha"><?php the_date(); ?></p>
                        <div class="extracto"><?php the_excerpt(); ?></div>
                    </article>
                <?php endwhile;
                the_posts_pagination();
            else :
                echo '<p>No hay noticias todavía.</p>';
            endif;
            ?>
        </section>
    </main>

    <footer>
        <div class="footer-redes">
            <h2>Redes Sociales</h2>
            <?php
            wp_nav_menu(array(
                'theme_location' => 'menu_footer_social',
                'container' => false,
                'menu_class' => 'menu-footer',
            ));
            ?>
        </div>

        <div class="footer-legal">
            <h2>Enlaces Legales</h2>
            <?php
            wp_nav_menu(array(
                'theme_location' => 'menu_footer_legal',
                'container' => false,
                'menu_class' => 'menu-footer',
            ));
            ?>
        </div>
    </footer>
</body>