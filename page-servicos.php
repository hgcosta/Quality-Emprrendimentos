<?php // Template Name: Serviços ?> 
<?php get_header()?>
<section class="hero-interno">
    <?php include 'menu.php';?>
    <div class="container">
        <h2>Serviços</h2>
    </div>
</section>
<section class="servicos-interno">
    <div class="content-servicos-interno">
        <?php while( have_rows('servico') ): the_row(); ?>
            <article>
                <div class="content-img">
                    <img src="<?php the_sub_field('imagem'); ?>" alt="Construção e expansão industrial">
                </div>
                <div class="content-info">
                    <h3><?php the_sub_field('nome'); ?></h3>
                    <?php the_sub_field('informacao'); ?>
                    <ul class="list-unstyled">
                        <?php while( have_rows('lista') ): the_row(); ?>
                            <li><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/ok.png" alt=""><?php the_sub_field('item'); ?></li>
                        <?php endwhile; ?>
                    </ul>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>

<?php get_footer()?>