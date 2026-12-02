<?php // Template Name: Parceiros ?> 
<?php get_header()?>
<section class="hero-interno">
    <?php include 'menu.php';?>
    <div class="container">
        <h2>Fornecedores e parceiros</h2>
    </div>
</section>
<section class="parceiros-interno">
    <p><strong>Nosso compromisso construído a várias mãos</strong></p>
    <p>Na Quality Empreendimentos, acreditamos que grandes obras só se sustentam sobre bases éticas sólidas. Nossa Diretoria convida todos os nossos parceiros e fornecedores a aderirem ao nosso Programa de Integridade, alinhando-se às nossas diretrizes de conformidade e transparência. Estamos de portas abertas para esclarecer dúvidas e orientar sua equipe, garantindo uma relação comercial justa, segura e duradoura. Juntos, elevamos o padrão da engenharia.</p>
    <!-- <p>Na <strong>Quality Empreendimentos</strong>, acreditamos que grandes resultados são construídos em conjunto. Nossos fornecedores são parceiros estratégicos e devem atuar alinhados aos nossos princípios de ética, integridade e conformidade.</p>
   
    <p>Incentivamos a adesão ao nosso Programa de Integridade e nos colocamos à disposição para orientações sempre que necessário.</p>
    <p>Como parte da integração, disponibilizamos um conteúdo de compliance. Após assistir, solicitamos o preenchimento de uma breve avaliação para garantir o alinhamento às nossas diretrizes.</p> -->
    <p><strong>COM A PALAVRA, A DIRETORIA</strong>
        Prezados Parceiros e Fornecedores.
        Estamos felizes em compartilhar com vocês nosso
        CÓDIGO DE CONDUTA DE FORNECEDORES, onde
        detalhamos a conduta que esperamos de vocês no
        andamento e consolidação de nossas atividades
        operacionais firmes nos nossos propósitos de
        integridade.
        Paulo Cunha</p>
    <div class="videos-colaboradores">
        <div class="video-item">
            <span>Vídeo de Integração para Fornecedores</span>
            <div class="video-embed">
                <iframe src="https://drive.google.com/file/d/1nMEPyo3oICfv3Y87g8BggEIkv6WzOfRB/preview" allow="autoplay" allowfullscreen loading="lazy"></iframe>
            </div>
        </div>
    </div>

    <div class="btn-parceiros">
        <!-- <a href="<?php echo get_stylesheet_directory_uri(); ?>/assets/download/MENSAGEM -PARA-FORNECEDORES-NO-CODIGO.pdf" download>Mensagem da diretoria</a> -->
        <a href="<?php echo get_stylesheet_directory_uri(); ?>/assets/download/Codigo_de_Conduta_de_Fornecedores_Quality.pdf" download>Código de Conduta para Fornecedores</a>
        <a href=" https://docs.google.com/forms/d/e/1FAIpQLSetFOL2y2O_T9IzbIO_KNbA6-uDPByPiGMbpf9eujXrAkQ9dQ/viewform?usp=header" target="_blank">Avaliação para Fornecedores</a>
    </div>
    <h3>Fornecedores</h3>
    <div class="content-parceiros">
        <?php while( have_rows('fornecedores') ): the_row(); ?>
            <article class="item"> <img src="<?php the_sub_field('logo'); ?>" alt=""></article>
        <?php endwhile; ?>
    </div>
    
     <h3>Parceiros</h3>
    <div class="content-parceiros">
        <?php while( have_rows('parceiros') ): the_row(); ?>
            <article class="item"> <img src="<?php the_sub_field('logo'); ?>" alt=""></article>
        <?php endwhile; ?>
    </div>
</section>

<?php get_footer()?>