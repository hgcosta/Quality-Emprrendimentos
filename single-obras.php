
<?php get_header()?>
<section class="hero-interno">
    <?php include 'menu.php';?>
    <div class="container">
        <h2>Obras realizadas</h2>
    </div>
</section>
<section class="obras-destaque">
    <div class="content-obras">
        <article>
            <div class="content-carroseul">
                <div class="carousel">
                    <div class="carousel__viewport">
                        <div class="carousel__track">
                            <div class="carousel__slide">
                                <?php the_post_thumbnail();?>
                            </div>
                            <?php while( have_rows('galeria') ): the_row(); ?>
                                <div class="carousel__slide">
                                    <img src="<?php the_sub_field('imagem'); ?>" alt="<?php the_title('')?>">
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                    <div class="carousel__dots"></div>
                </div>
            </div>
                <div class="content-info">
                    <h3><?php the_title('')?></h3>
                    <div class="local-pin">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/pin.svg" alt="">
                        <span><?php the_field('local'); ?></span>
                    </div>
                    <?php the_content(); ?>            
                </div>
            </div>
        </article>
    </div>
</section>
<script>
const track = document.querySelector('.carousel__track');
const slides = document.querySelectorAll('.carousel__slide');
const dotsContainer = document.querySelector('.carousel__dots');
const carousel = document.querySelector('.carousel');

let currentIndex = 0;
let interval;

// criar dots automaticamente
slides.forEach((_, index) => {
  const dot = document.createElement('button');
  dot.classList.add('dot');

  if (index === 0) dot.classList.add('active');

  dot.addEventListener('click', () => {
    goToSlide(index);
    resetAutoplay();
  });

  dotsContainer.appendChild(dot);
});

const dots = document.querySelectorAll('.dot');

function goToSlide(index) {
  currentIndex = index;
  track.style.transform = `translateX(-${currentIndex * 100}%)`;

  dots.forEach(dot => dot.classList.remove('active'));
  dots[currentIndex].classList.add('active');
}

// autoplay
function startAutoplay() {
  interval = setInterval(() => {
    currentIndex = (currentIndex + 1) % slides.length;
    goToSlide(currentIndex);
  }, 4000); // tempo (4s)
}

function stopAutoplay() {
  clearInterval(interval);
}

function resetAutoplay() {
  stopAutoplay();
  startAutoplay();
}

// pausa ao passar o mouse
carousel.addEventListener('mouseenter', stopAutoplay);
carousel.addEventListener('mouseleave', startAutoplay);

// inicia
startAutoplay();
</script>
<?php get_footer()?>