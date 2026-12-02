
<?php get_header()?>
<section class="hero-interno">
    <?php include 'menu.php';?>
    <div class="container">
        <h2>Obras realizadas</h2>
    </div>
</section>
<section class="obras-interno">
    <div class="content-filtro">


    <?php
        $categorias_obra = get_terms(array('taxonomy' => 'categoria_obra', 'hide_empty' => false));
        $ordem_categorias_obra = array(
            'Obras de Construção Civil',
            'Drenagem, supressão vegetal, terraplenagem e pavimentação',
            'Reformas e Manutenções',
        );
        if (!is_wp_error($categorias_obra)) {
            usort($categorias_obra, function ($a, $b) use ($ordem_categorias_obra) {
                $posicao_a = array_search($a->name, $ordem_categorias_obra);
                $posicao_b = array_search($b->name, $ordem_categorias_obra);
                $posicao_a = $posicao_a === false ? count($ordem_categorias_obra) : $posicao_a;
                $posicao_b = $posicao_b === false ? count($ordem_categorias_obra) : $posicao_b;
                return $posicao_a <=> $posicao_b;
            });
        }
    ?>
    <ul class="filtro-obras">
        <li><button type="button" class="filtro-obras__item ativo" data-filtro="todos">Todos</button></li>
        <?php if (!is_wp_error($categorias_obra)) : foreach ($categorias_obra as $categoria_obra) : ?>
            <li><button type="button" class="filtro-obras__item" data-filtro="<?php echo esc_attr($categoria_obra->slug); ?>"><?php echo esc_html($categoria_obra->name); ?></button></li>
        <?php endforeach; endif; ?>
    </ul>
    </div>

    <div class="content-obras">
    <?php
            $args = array (
                'post_type' => 'obras',
            );
            $the_query = new WP_Query ( $args );?>
            <?php if ( have_posts() ) : while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
                <?php $termos_obra = wp_get_post_terms(get_the_ID(), 'categoria_obra', array('fields' => 'slugs')); ?>
                <article class="item-obras-wrap" data-categorias="<?php echo esc_attr(implode(' ', $termos_obra)); ?>">
                        <div class="item-obras">
                            <div class="content-imagem">
                                 <?php the_post_thumbnail();?>
                            </div>
                            <div class="content-info">
                                 <h3><?php the_title('')?></h3>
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
                </article>
        <?php endwhile;?> <?php endif; ?>
        <?php  wp_reset_postdata();?>
    </div>
    <p class="filtro-obras__vazio" hidden>Nenhuma obra encontrada nesta categoria.</p>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var botoes = document.querySelectorAll('.filtro-obras__item');
    var itens = document.querySelectorAll('.item-obras-wrap');
    var vazio = document.querySelector('.filtro-obras__vazio');

    botoes.forEach(function (botao) {
        botao.addEventListener('click', function () {
            var filtro = botao.getAttribute('data-filtro');
            var visiveis = 0;

            botoes.forEach(function (b) { b.classList.remove('ativo'); });
            botao.classList.add('ativo');

            itens.forEach(function (item) {
                var categorias = (item.getAttribute('data-categorias') || '').split(' ');
                var mostrar = filtro === 'todos' || categorias.indexOf(filtro) !== -1;
                item.hidden = !mostrar;
                if (mostrar) visiveis++;
            });

            if (vazio) vazio.hidden = visiveis !== 0;
        });
    });
});
</script>

<?php get_footer()?>