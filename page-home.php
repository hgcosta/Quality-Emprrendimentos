<?php // Template Name: Home ?> 
<?php get_header()?>
<section class="hero-home">
    <?php include 'menu.php';?>
    <div class="container">
        <h2>Quality Empreendimentos:</h2>
        <h3> engenharia de alto valor.</h3>
        <p>Há três décadas construindo infraestruturas complexas e soluções no setor industrial e público do Nordeste.</p>
        <a href="<?php bloginfo('url') ?>/fale-conosco/">Solicite seu orçamento</a>
    </div>
</section>
<section class="servicos-home">
    <div class="content-servicos-home">
        <h3>Serviços</h3>
    </div>
    <div class="carousel-wrapper">
        <button class="arrow prev">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/left-a.png" alt="Proximo">
        </button>
        <div class="carousel-container">
            <div class="carousel-track">
                <div class="slide">
                    <div class="card-servico">
                        <div class="icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/icon-construcao.svg" alt=""></div>
                        <h3>Construção e Expansão industrial</h3>
                        <p>
                            Quando a expansão industrial (alimentício, siderúrgico,
                            automotivo, logística e manufatura) precisa acontecer,
                            somos sua escolha. Nossos serviços abrangem a construção
                            de galpões, infraestruturas estratégicas e bases para
                            equipamentos pesados.
                        </p>
                        <a href="<?php bloginfo('url') ?>/servicos/" class="cta">Veja mais</a>

                    </div>
                </div>
                <div class="slide">
                    <div class="card-servico">
                        <div class="icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/icon-infra.svg" alt=""></div>
                        <h3>Infraestrutura pesada, terraplenagem e saneamento</h3>
                        <p>
                        Temos vasta experiência em projetos de infraestrutura pesada
                        e mobilização de frotas para grandes escalas. Oferecemos
                        soluções em terraplenagem, pavimentação, drenagem e saneamento.
                        </p>
                        <a href="<?php bloginfo('url') ?>/servicos/" class="cta">Veja mais</a>

                    </div>
                </div>
                <div class="slide">
                    <div class="card-servico">
                        <div class="icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/icon-reforma.svg" alt=""></div>
                        <h3>Reformas, retrofit e manutenção estratégica</h3>
                        <p>
                        Nosso trabalho de reformas e retrofit visa modernizar,
                        recuperar e adaptar edificações históricas e corporativas,
                        equilibrando estética, funcionalidade e durabilidade.
                        </p>
                        <a href="<?php bloginfo('url') ?>/servicos/" class="cta">Veja mais</a>
                    </div>
                </div>
                <div class="slide">
                    <div class="card-servico">
                        <div class="icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/icon-construcao.svg" alt=""></div>
                        <h3>Locação de equipamentos e containers</h3>
                        <p>
                        A Quality oferece soluções em locação de máquinas e estruturas
                        modulares, garantindo praticidade, segurança e redução de
                        custos em obras civis, indústrias e eventos.
                        </p>
                        <a href="<?php bloginfo('url') ?>/servicos/" class="cta">Veja mais</a>

                    </div>
                </div>

            </div>
        </div>
        <button class="arrow next">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/rigth-a.png" alt="Anterior">
        </button>
    </div>
    </section>
<section class="galeria-obras-home">
    <div class="container-fluid content-galeria-home">
        <article>
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/obra.jpg" alt="">
        </article>
         <article>
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/obra2.jpg" alt="">
        </article>
         <article>
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/obra3.jpg" alt="">
        </article>
         <article>
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/obra4.jpg" alt="">
        </article>
          <article>
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/obra5.jpg" alt="">
        </article>
    </div>
</section>

<section class="carrosel-obras">
    <div class="content-info-obras">
        <h3><strong>Obras</strong> realizadas</h3>
    </div>
    <div class="carousel-single-wrapper">
        <button class="carousel-single-arrow carousel-single-prev">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/left-a.png" alt="Anterior">
        </button>
        <div class="carousel-single-container">
            <div class="carousel-single-track">
                 <?php
                    $args = array (
                        'post_type' => 'obras',
                    );
                    $the_query = new WP_Query ( $args );?>
                    <?php if ( have_posts() ) : while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
                        <div class="carousel-single-slide">
                            <div class="carousel-single-card">
                                <div class="content-imagem">
                                   <?php the_post_thumbnail();?>
                                </div>
                                <div class="content-info">
                                     <h4><?php the_title('')?></h4>
                                        <div class="local-pin">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/pin.svg" alt="">
                                            <span><?php the_field('local'); ?></span>
                                        </div>
                                    <?php
                                        $content = get_the_content();
                                        $trimmed = mb_substr(strip_tags($content, '<p>'), 0, 441);
                                        $trimmed = rtrim($trimmed) . '....';
                                        echo wpautop($trimmed);
                                        ?>
                                    <a href="<?php the_permalink(); ?>">Saiba mais</a>
                                </div>
                            </div>
                        </div>
                <?php endwhile;?> <?php endif; ?>
                <?php  wp_reset_postdata();?>
            </div>
        </div>
        <button class="carousel-single-arrow carousel-single-next">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/rigth-a.png" alt="Anterior">
        </button>
    </div>
     <div class="content-cta-geral">
        <div class="linha"></div>
        <a href="<?php bloginfo('url') ?>/obras/" class="ver-todos">Ver todas as obras</a>
    </div>
</section>

<section class="clientes">
    <div class="container content-clientes">
        <div class="owl-carousel owl-carousel-clientes owl-theme">
          <?php
            // Pega o ID da página "Clientes" pelo slug
            $pagina_clientes = get_page_by_path('clientes');
            
            if ($pagina_clientes && have_rows('clientes', $pagina_clientes->ID)):
                while( have_rows('clientes', $pagina_clientes->ID) ): the_row(); ?>
                    <article class="item">
                        <img src="<?php the_sub_field('logo'); ?>" alt="">
                    </article>
                <?php endwhile;
            endif; ?>
        </div>
    </div>
</section>

<section class="equipamentos-home">
    <div class="content-equipamentos-home">
        <h3>Equipamentos</h3>
    </div>
    
    <?php
        // Pega o ID da página "Equipamentos" pelo slug
        $pagina_equipamentos = get_page_by_path('equipamentos');
        $equipamentos_rows = $pagina_equipamentos ? get_field('adicionar_equipamento', $pagina_equipamentos->ID) : false;
        $equipamentos_validos = array();
        if (is_array($equipamentos_rows)) {
            foreach ($equipamentos_rows as $linha_equipamento) {
                if (!empty($linha_equipamento['imagem']) || !empty($linha_equipamento['nome'])) {
                    $equipamentos_validos[] = $linha_equipamento;
                }
            }
        }
        $total_equipamentos = count($equipamentos_validos);
    ?>
    <div class="owl-carousel owl-carousel-equipamentos owl-theme" data-total="<?php echo $total_equipamentos; ?>">
                <?php foreach ($equipamentos_validos as $equipamento): ?>
                 <div class="item">
                    <div class="card-equipamentos">
                        <div class="content-img">
                            <img src="<?php echo esc_url($equipamento['imagem']); ?>" alt="<?php echo esc_attr($equipamento['nome']); ?>">
                        </div>
                        <h4><?php echo esc_html($equipamento['nome']); ?></h4>
                        <p id="escavadeira"><?php echo esc_html($equipamento['informacao']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
    </div>
</section>
<div class="content-cta-geral-equipamentos">
        <div class="linha"></div>
            <a href="<?php bloginfo('url') ?>/equipamentos/" class="ver-todos">Ver todos equipamentos</a>
    </div>

<section class="compromisso-home">
    <div class="container content-compromisso">
        <div class="col-info">
            <h3>Compromisso ESG</h3>
            <p>Nossa atuação em Compliance está integrada aos nossos objetivos de ESG (Ambiental, Social e Governança). Trabalhamos para que o impacto de nossas obras seja positivo não apenas tecnicamente, mas também do ponto de vista social e ambiental, respeitando rigorosamente a legislação vigente e adotando as melhores práticas do setor de engenharia.</p>
        </div>
        <div class="col-img">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/img-compromisso.png" alt="Compromisso ESG">
        </div>
    </div>
</section>


<section class="fale-conosco-home">
    <div class="container content-fale-conosco">
        <div class="col-info">
            <h3>Fale Conosco</h3>
            <p>Para projetos complexos, o primeiro passo é uma conversa especializada. Solicite agora um estudo técnico para o seu empreendimento e descubra como a Quality Empreendimentos pode otimizar seu custo, prazo e resultado.</p>
            <span>Atendimento direto</span>
            <p class="info-secundaria">Entre em contato com nossa equipe para solicitações e informações rápidas.</p>
            <ul class="list-unstyled">
                <li><a href=""><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/call.svg" alt=""> (81) 3059.8366 </a></li>
                <li><a href=""><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/email.svg" alt=""> qualityemp@qualityemp.com.br</a></li>
                <li><a href=""><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/place.svg" alt=""> Rua Moacir Albuquerque, 299 - Recife - PE</a></li>
            </ul>
            <p>Nosso escritório está estrategicamente localizado em Pernambuco, atendendo o Nordeste há quase 30 anos. </p>
        </div>
        <div class="col-form">
          <div class="item">
              <p>Preencha o formulário e descreva a necessidade da sua obra, seja industrial ou logística. Nosso time entrará em contato para avaliar seu projeto.</p>
                <div class="input-info">
                    <input type="text" placeholder="Nome completo" name="nome">
                    <input type="email" placeholder="Email" name="email">
                    <input type="tel" placeholder="Telefone" name="telefone">
                    <input type="text" placeholder="Empresa" name="empresa">
                    <select id="servico" name="servico">
                        <option value="">Cargo</option>
                        <optgroup label="Gestão">
                            <option value="gerente_projetos">Gerente de Projetos</option>
                            <option value="coordenador">Coordenador</option>
                            <option value="diretor">Diretor</option>
                        </optgroup>
                        <optgroup label="Outros">
                            <option value="comprador">Comprador</option>
                            <option value="administrativo">Administrativo</option>
                            <option value="outro">Outro</option>
                        </optgroup>
                    </select>
                    <select id="servico" name="servico">
                        <option value="">Tipo do serviço</option>
                        <option value="locacao">Locação de equipamentos e containers</option>
                        <option value="infraestrutura">Infraestrutura pesada</option>
                        <option value="terraplenagem">Terraplenagem e saneamento</option>
                        <option value="construcao">Construção e expansão industrial</option>
                    </select>
                    <button>Solicitar cotação</button>
                </div>
          </div>
        </div>
    </div>
</section>


<script>

    const track = document.querySelector('.carousel-track');
    const slides = document.querySelectorAll('.slide');
    const next = document.querySelector('.next');
    const prev = document.querySelector('.prev');
    let index = 0;

    function updateCarousel(){
        const slideWidth = slides[0].offsetWidth;
        track.style.transform =
        `translateX(-${index * slideWidth}px)`;
    }

    next.addEventListener('click', ()=>{

    if(index < slides.length - 3){
        index++;
    }else{
        index = 0;
    }
    updateCarousel();

    });

    prev.addEventListener('click', ()=>{
        if(index > 0){
            index--;
        }else{
            index = slides.length - 3;
        }
        updateCarousel();
    });

/* AUTOPLAY */
 setInterval(()=>{

     if(index < slides.length - 3){
         index++;
     }else{
         index = 0;
     }
     updateCarousel();
 },10000);


    document.addEventListener("DOMContentLoaded", function(){

const track = document.querySelector('.carousel-single-track');
const slides = document.querySelectorAll('.carousel-single-slide');

const next = document.querySelector('.carousel-single-next');
const prev = document.querySelector('.carousel-single-prev');

let index = 0;

function updateCarousel(){

const slideWidth = slides[0].offsetWidth;

track.style.transform =
`translateX(-${index * slideWidth}px)`;

}

next.addEventListener('click', ()=>{

if(index < slides.length - 1){
index++;
}else{
index = 0;
}

updateCarousel();

});

prev.addEventListener('click', ()=>{

if(index > 0){
index--;
}else{
index = slides.length - 1;
}

updateCarousel();

});

/* AUTOPLAY */

setInterval(()=>{

if(index < slides.length - 1){
index++;
}else{
index = 0;
}

updateCarousel();

},4000);




});

const accordionItems = document.querySelectorAll(".accordion__item");

accordionItems.forEach(item => {
  const header = item.querySelector(".accordion__header");

  header.addEventListener("click", () => {

    const isActive = item.classList.contains("active");

    accordionItems.forEach(i => i.classList.remove("active"));

    if (!isActive) {
      item.classList.add("active");
    }

  });
});


$('.owl-carousel-clientes').owlCarousel({
    loop:true,
    margin:10,
    nav:true,
    dots:false,   
    autoplay:true,
    autoplayTimeout:1000,
    autoplayHoverPause:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:3
        },
        1000:{
            items:5
        }
    }
})

var totalEquipamentos = parseInt($('.owl-carousel-equipamentos').data('total'), 10) || 0;
$('.owl-carousel-equipamentos').owlCarousel({
    loop:true,
    margin:10,
    nav:true,
    dots:false,
    autoplay:true,
    autoplayTimeout:15000,
    autoplayHoverPause:true,
    responsive:{
        0:{
            items: Math.min(1, totalEquipamentos) || 1
        },
        600:{
            items: Math.min(1, totalEquipamentos) || 1
        },
        1000:{
            items: Math.min(3, totalEquipamentos) || 3
        }
    }
})
</script>
<?php get_footer()?>