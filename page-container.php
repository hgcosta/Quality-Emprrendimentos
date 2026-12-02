<?php // Template Name: Container ?>
<?php get_header()?>
<section class="hero-interno">
    <?php include 'menu.php';?>
    <div class="container">
        <h2>Containers</h2>
    </div>
</section>
<section class="container-interno">
    <p class="chamada">Locar com a Quality é ter a certeza de uma <strong>parceria técnica, confiável e legalmente segura.</strong></p>

    <div class="content-container">
        <div class="col-img">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/container/container-frota.jpg" alt="Containers da Quality instalados ao lado de um galpão industrial">
        </div>
        <div class="col-info">
            <h3>Infraestrutura otimizada para a sua obra</h3>
            <p>Na engenharia de grande porte, <strong>tempo e segurança não têm preço.</strong> Com <strong>30 anos de experiência em grandes obras</strong>, oferecemos mais do que locação: entregamos <strong>soluções logísticas e operacionais</strong> que garantem a otimização de custos e prazos do seu projeto.</p>
            <p>Enquanto o mercado se pauta apenas pelo menor preço, a Quality garante que você está <strong>investindo em produtividade e na minimização de riscos.</strong></p>
            <p>Nossos containers são submetidos a um <strong>controle de qualidade e manutenção rigoroso</strong>, evitando falhas, paradas inesperadas e custos de retrabalho.</p>
        </div>
    </div>

    <div class="diferenciais">
        <h3>Locação de containers marítimos</h3>
        <div class="content-diferenciais">
            <article>
                <div class="header-article">
                    <span>01</span>
                    <h4>Tipos</h4>
                </div>
                <div class="content-article">
                    <p>Escritório, ambulatório, banheiro, depósito, almoxarifado, vestiário e outros modelos.</p>
                </div>
            </article>
            <article>
                <div class="header-article">
                    <span>02</span>
                    <h4>Versatilidade</h4>
                </div>
                <div class="content-article">
                    <p>Ideais para obras de grande porte e eventos, com experiência em projetos para o setor público e privado.</p>
                </div>
            </article>
            <article>
                <div class="header-article">
                    <span>03</span>
                    <h4>Logística ágil e segura</h4>
                </div>
                <div class="content-article">
                    <p>Contamos com muncks próprios para entrega, instalação e retirada dos containers, reduzindo prazos e garantindo eficiência no canteiro.</p>
                </div>
            </article>
        </div>
    </div>

    <div class="content-container invertido">
        <div class="col-img">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/container/container-munck.jpg" alt="Caminhão munck da Quality ao lado de containers em um canteiro de obras">
        </div>
        <div class="col-info">
            <h3>Oito modelos versáteis e adaptáveis</h3>
            <p>Containers para uso como <strong>escritórios, almoxarifados, alojamentos, vestiários, ambulatórios ou sanitários.</strong></p>
            <p>Seja para canteiros de obras de grande porte, instalações industriais ou eventos, oferecemos uma infraestrutura temporária <strong>prática, segura e de credibilidade.</strong></p>
        </div>
    </div>

    <div class="modelos">
        <h3>Plantas e medidas</h3>
        <div class="content-modelos">
            <article>
                <h4>Escritório com WC</h4>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/container/planta-escritorio-wc.png" alt="Planta do container escritório com WC, 6,00 m por 2,40 m">
            </article>
            <article>
                <h4>Sanitários para até 50 pessoas</h4>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/container/planta-sanitarios.png" alt="Planta do container de sanitários para até 50 pessoas, 6,00 m por 2,40 m">
            </article>
            <article>
                <h4>Almoxarifado / Escritório sem WC</h4>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/container/planta-almoxarifado.png" alt="Planta do container almoxarifado ou escritório sem WC, 6,00 m por 2,40 m">
            </article>
            <article>
                <h4>Vestiário</h4>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/container/planta-vestiario.png" alt="Planta do container vestiário, 6,00 m por 2,40 m">
            </article>
            <article>
                <h4>Depósito</h4>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/container/planta-deposito.png" alt="Planta do container depósito, 6,00 m por 2,40 m, com porta dupla">
            </article>
            <article>
                <h4>Dimensões</h4>
                <table>
                    <tr><th>Altura</th><td>2,90 m</td></tr>
                    <tr><th>Largura</th><td>2,40 m</td></tr>
                    <tr><th>Comprimento</th><td>6,00 m</td></tr>
                    <tr><th>Peso</th><td>3.350 kg</td></tr>
                </table>
            </article>
        </div>
    </div>

    <div class="galeria-qs">
        <div class="gallery" id="gallery"></div>
    </div>
    <!-- OVERLAY fora do container para não ser afetado por overflow:hidden -->
    <div class="qs-overlay" id="overlay">
        <div class="qs-modal">
            <div class="modal-top">
                <span class="modal-label" id="modalLabel">Foto 1 de 5</span>
                <button class="close-btn" id="closeBtn" aria-label="Fechar">&#x2715;</button>
            </div>
            <div class="modal-img-wrap">
                <button class="arrow left" id="prevArrow" aria-label="Anterior">&#8592;</button>
                <img id="modalImg" src="" alt="Foto ampliada" />
                <button class="arrow right" id="nextArrow" aria-label="Próxima">&#8594;</button>
            </div>
            <div class="thumb-strip" id="thumbStrip"></div>
            <div class="modal-footer">
                <button class="nav-btn" id="prevBtn">&#8592; Anterior</button>
                <span class="counter" id="counter">1 / 5</span>
                <button class="nav-btn" id="nextBtn">Próxima &#8594;</button>
            </div>
        </div>
    </div>

    <div class="contato-container">
        <div class="col-info">
            <h3>Solicite uma cotação</h3>
            <p>Fale com a equipe da Quality Equipamentos e encontre o container certo para a sua operação.</p>
            <ul class="list-unstyled">
                <li><a href="tel:8130598366"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/call.svg" alt=""> (81) 3059-8366</a></li>
                <li><a href="tel:+5581996094039"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/call.svg" alt=""> (81) 99609-4039</a></li>
                <li><a href="tel:+5581982261154"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/call.svg" alt=""> (81) 98226-1154</a></li>
                <li><a href="mailto:qualityequip@qualityequip.com.br"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/email.svg" alt=""> qualityequip@qualityequip.com.br</a></li>
            </ul>
            <a class="btn-container" href="<?php bloginfo('url') ?>/fale-conosco/">Solicitar cotação</a>
            <a class="btn-container" href="<?php bloginfo('url') ?>/equipamentos/">Ver equipamentos</a>
        </div>
        <div class="col-destaque">
            <p>Nossos equipamentos são mantidos com rigor técnico e passam por manutenção preventiva, assegurando o melhor desempenho e reduzindo o tempo de parada. Além disso, contamos com uma equipe qualificada, pronta para oferecer suporte e adequar cada locação às necessidades específicas de cada cliente.</p>
            <p>Com a Quality, você tem um parceiro de confiança para construir, estruturar e entregar resultados com excelência.</p>
        </div>
    </div>
</section>

<script>


const photos = [
  { src: "<?php echo get_stylesheet_directory_uri(); ?>/assets/img/container/container-88.jpg",  alt: "Container da Quality em canteiro de obras"  },
  { src: "<?php echo get_stylesheet_directory_uri(); ?>/assets/img/container/interior-escritorio.jpg",  alt: "Interior do container escritório"  },
  { src: "<?php echo get_stylesheet_directory_uri(); ?>/assets/img/container/interior-deposito.jpg",  alt: "Interior do container depósito"  },
  { src: "<?php echo get_stylesheet_directory_uri(); ?>/assets/img/container/container-canteiro.jpg",  alt: "Containers instalados em um canteiro de obras"  },
  { src: "<?php echo get_stylesheet_directory_uri(); ?>/assets/img/container/munck-lateral.jpg",  alt: "Caminhão munck da Quality"  },

];

let current = 0;
const gallery    = document.getElementById('gallery');
const overlay    = document.getElementById('overlay');
const modalImg   = document.getElementById('modalImg');
const counter    = document.getElementById('counter');
const modalLabel = document.getElementById('modalLabel');
const thumbStrip = document.getElementById('thumbStrip');

photos.forEach((p, i) => {
  const div = document.createElement('div');
  div.className = 'thumb';
  div.innerHTML = `
    <img src="${p.src}" alt="${p.alt}" loading="lazy">
    <div class="thumb-overlay">
      <svg viewBox="0 0 24 24"><path d="M15 3h6v6h-2V5h-4V3zM3 9V3h6v2H5v4H3zm12 12v-2h4v-4h2v6h-6zM5 17h4v2H3v-6h2v4z"/></svg>

    </div>`;
  div.addEventListener('click', () => openModal(i));
  gallery.appendChild(div);
});

photos.forEach((p, i) => {
  const img = document.createElement('img');
  img.src = p.src;
  img.alt = 'Miniatura ' + (i+1);
  img.className = 'mini';
  img.addEventListener('click', () => goTo(i));
  thumbStrip.appendChild(img);
});

function openModal(idx) {
  current = idx;
  overlay.classList.add('active');
  updateModal();
  document.addEventListener('keydown', onKey);
}

function closeModal() {
  overlay.classList.remove('active');
  document.removeEventListener('keydown', onKey);
}

function goTo(idx) {
  current = (idx + photos.length) % photos.length;
  updateModal();
}

function updateModal() {
  const p = photos[current];
  modalImg.src = p.src;
  modalImg.alt = p.alt;
  counter.textContent = (current + 1) + ' / ' + photos.length;
  modalLabel.textContent = 'Foto ' + (current + 1) + ' de ' + photos.length;
  thumbStrip.querySelectorAll('.mini').forEach((el, i) => {
    el.classList.toggle('active', i === current);
    if (i === current) el.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
  });
}

function onKey(e) {
  if (e.key === 'ArrowRight') goTo(current + 1);
  else if (e.key === 'ArrowLeft') goTo(current - 1);
  else if (e.key === 'Escape') closeModal();
}

document.getElementById('closeBtn').addEventListener('click', closeModal);
document.getElementById('prevBtn').addEventListener('click', () => goTo(current - 1));
document.getElementById('nextBtn').addEventListener('click', () => goTo(current + 1));
document.getElementById('prevArrow').addEventListener('click', () => goTo(current - 1));
document.getElementById('nextArrow').addEventListener('click', () => goTo(current + 1));
overlay.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
</script>

<?php get_footer()?>
