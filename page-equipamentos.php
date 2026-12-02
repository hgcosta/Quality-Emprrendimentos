<?php // Template Name: Equipamentos ?> 
<?php get_header()?>
<section class="hero-interno">
    <?php include 'menu.php';?>
    <div class="container">
        <h2>Equipamentos</h2>
    </div>
</section>
<section class="equipamentos-interno">
    <h3>Equipamentos disponíveis para alocação.</h3>
    
    <div class="content-equipamentos">
        <?php while( have_rows('adicionar_equipamento') ): the_row(); ?>
            <article>
                <div class="card">
                    <h4><?php the_sub_field('nome'); ?></h4>
                    <div class="content-img">
                        <img src="<?php the_sub_field('imagem'); ?>" alt="<?php the_sub_field('nome'); ?>">
                    </div>
                
                    <p id="escavadeira"><?php the_sub_field('informacao'); ?></p>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
    
</section>

<?php get_footer()?>