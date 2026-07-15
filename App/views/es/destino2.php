<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('/public/assets/img/icons/W.svg') ?>">
    <link rel="canonical" href="<?= url('/producto1') ?>">
    <title>WanderWay - América</title>
    <meta name="description" content="Descubre los mejores destinos de América con WanderWay. Explora la Patagonia, Machu Picchu y Alaska y vive una aventura inolvidable.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>
    <?php require app_path('includes/es/nav.php'); ?>

    <header class="header01">
      <img class="header01__media" src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix">
      <div class="header01__content">
        <p class="header01__eyebrow">Destino1</p>
        <h1>AMÉRICA</h1>
        <p class="header01__text">Ciudades, playas, montañas, pueblos con encanto y rincones únicos. Encuentra inspiración para planificar una experiencia inolvidable.</p>
        <a href="#showroom-recursos" class="boton">Explorar</a>
      </div>
    </header>

    <main>
      
      <section class="sect01">
          <div class="h2Especial">
              <span></span>
              <h2>Argentina</h2>
          </div>
          <article>
              <!-- hijo 1 -->
              <div>
                  <h3>Patagonia</h3>
                  <p>Explora uno de los rincones más impresionantes del planeta, donde glaciares, lagos de color turquesa y montañas infinitas crean paisajes inolvidables para los amantes de la naturaleza.</p>
                  <span></span>
                  <div class="cards">
                      <div class="card">
                          <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix">
                          <h4>Rutas entre paisajes únicos</h4>
                          <p>Descubre parques nacionales, senderos y miradores rodeados de una naturaleza espectacular.</p>
                      </div>
                      <div class="card">
                          <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
                          <h4>Glaciares y lagos</h4>
                          <p>Admira enormes glaciares y navega por lagos de aguas cristalinas en un entorno incomparable.

Botón</p>
                      </div>
                  </div>
                  <a href="/es/contacto" class="moduloBoton02">
                      <span>Quiero este viaje</span>
                      <img src="<?= asset('assets/img/icons/arrow-forward-outline.svg') ?>" alt="" title="">
                  </a>
              </div>
              <!-- hijo 2 -->
              <div>
                  <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
              </div>
          </article>
      </section>

      <section class="sect01">
        <div class="h2Especial">
          <span></span>
          <h2>Perú</h2>
        </div>
        <article>
            <!-- hijo 1 -->
            <div>
              <h3>Machu Picchu</h3>
              <p>Viaja al corazón de los Andes y descubre una de las maravillas arqueológicas más famosas del mundo. Historia, cultura y paisajes espectaculares se unen en una experiencia inolvidable.</p>
              <span></span>
              <div class="cards">
                  <div class="card">
                    <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix">
                    <h4>Historia milenaria</h4>
                    <p>Recorre la antigua ciudad inca y descubre el legado de una de las civilizaciones más fascinantes.</p>
                  </div>
                  <div class="card">
                    <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
                    <h4>Paisajes andinos</h4>
                    <p>Disfruta de impresionantes vistas entre montañas, valles y caminos llenos de historia.</p>
                  </div>
              </div>
              <a href="/es/contacto" class="moduloBoton02">
                <span>Quiero este viaje</span>
                <img src="<?= asset('assets/img/icons/arrow-forward-outline.svg') ?>" alt="" title="">
              </a>
            </div>
            <!-- hijo 2 -->
            <div>
                <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
            </div>
        </article>
      </section>

      <section class="sect01">
        <div class="h2Especial">
          <span></span>
          <h2>Estados Unidos</h2>
        </div>
        <article>
            <!-- hijo 1 -->
            <div>
              <h3>Alaska</h3>
              <p>Descubre un destino donde la naturaleza es la auténtica protagonista. Glaciares, bosques, montañas y una fauna espectacular convierten Alaska en una aventura inolvidable.</p>
              <span></span>
              <div class="cards">
                  <div class="card">
                    <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix">
                    <h4>Fauna salvaje</h4>
                    <p>Observa osos, alces, águilas y ballenas en su hábitat natural.</p>
                  </div>
                  <div class="card">
                    <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
                    <h4>Paisajes de hielo</h4>
                    <p>Navega entre glaciares, fiordos y montañas que ofrecen algunas de las vistas más impresionantes del continente.</p>
                  </div>
              </div>
              <a href="/es/contacto" class="moduloBoton02">
                <span>Quiero este viaje</span>
                <img src="<?= asset('assets/img/icons/arrow-forward-outline.svg') ?>" alt="" title="">
              </a>
            </div>
            <!-- hijo 2 -->
            <div>
                <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
            </div>
        </article>
      </section>

    </main>


    <?php require app_path('includes/es/footer.php'); ?>
</body>
</html>
