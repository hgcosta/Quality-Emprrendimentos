<?php 
function registrar_cpt_obras() {
    $labels = array(
        'name'                  => 'Obras',
        'singular_name'         => 'Obra',
        'menu_name'             => 'Obras',
        'name_admin_bar'        => 'Obra',
        'add_new'               => 'Adicionar nova',
        'add_new_item'          => 'Adicionar nova obra',
        'new_item'              => 'Nova obra',
        'edit_item'             => 'Editar obra',
        'view_item'             => 'Ver obra',
        'all_items'             => 'Todas as obras',
        'search_items'          => 'Buscar obras',
        'not_found'             => 'Nenhuma obra encontrada',
        'not_found_in_trash'    => 'Nenhuma obra encontrada na lixeira',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'menu_icon'          => 'dashicons-building',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'obras'),
        'show_in_rest'       => true,
        'menu_position'      => 5,
    );

    register_post_type('obras', $args);
}
add_action('init', 'registrar_cpt_obras');

function registrar_taxonomia_categoria_obra() {
    $labels = array(
        'name'              => 'Categorias de obra',
        'singular_name'     => 'Categoria de obra',
        'menu_name'         => 'Categorias',
        'all_items'         => 'Todas as categorias',
        'edit_item'         => 'Editar categoria',
        'add_new_item'      => 'Adicionar nova categoria',
        'new_item_name'     => 'Nome da nova categoria',
        'search_items'      => 'Buscar categorias',
        'not_found'         => 'Nenhuma categoria encontrada',
    );

    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'categoria-obra'),
    );

    register_taxonomy('categoria_obra', array('obras'), $args);
}
add_action('init', 'registrar_taxonomia_categoria_obra');

function criar_termos_padrao_categoria_obra() {
    if (get_option('categoria_obra_termos_criados')) {
        return;
    }

    $termos = array(
        'Consultoria e obras de construção civil' => 'consultoria-e-obras-de-construcao-civil',
        'Drenagem, supressão vegetal, terraplenagem e pavimentação' => 'drenagem-supressao-vegetal-terraplenagem-e-pavimentacao',
        'Reformas e Manutenções' => 'reformas-e-manutencoes',
    );

    foreach ($termos as $nome => $slug) {
        if (!term_exists($slug, 'categoria_obra')) {
            wp_insert_term($nome, 'categoria_obra', array('slug' => $slug));
        }
    }

    update_option('categoria_obra_termos_criados', 1);
}
add_action('init', 'criar_termos_padrao_categoria_obra', 20);

//Adicionando imagem destaque nas páginas
add_theme_support('post-thumbnails');









?>