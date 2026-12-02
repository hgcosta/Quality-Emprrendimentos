<?php // Template Name: Fale Conosco ?> 
<?php get_header()?>
<section class="hero-interno">
    <?php include 'menu.php';?>
    <div class="container">
        <h2>Contato</h2>
    </div>
</section>
<section class="fale-conosco-interno">
    <div class="content-fale-conosco">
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

<?php get_footer()?>