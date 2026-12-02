<?php // Template Name: Clientes ?> 
<?php get_header()?>
<section class="hero-interno">
    <?php include 'menu.php';?>
    <div class="container">
        <h2>Clientes</h2>
    </div>
</section>
<section class="clientes-interno">
    <p>A <strong>Quality Empreendimentos</strong> valoriza cada etapa dos seus projetos, do planejamento à entrega final. Acreditamos que a excelência em cada detalhe é o caminho para garantir a satisfação dos nossos clientes. Tornando nosso portfólio sólido que nos orgulha. Conheça nossos cases de sucesso e veja de perto o nosso padrão.</p>
    
    <div class="content-clientes">
        <?php while( have_rows('clientes') ): the_row(); ?>
            <article class="item"> <img src="<?php the_sub_field('logo'); ?>" alt=""></article>
        <?php endwhile; ?>
    </div>
    
</section>

<?php get_footer()?>