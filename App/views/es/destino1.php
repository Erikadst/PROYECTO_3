<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('/public/assets/img/icons/W.svg') ?>">
    <link rel="canonical" href="<?= url('/producto1') ?>">
    <title>WanderWay - Europa</title>
    <meta name="description" content="Descubre los mejores destinos de Europa con WanderWay. Explora Laponia, Dolomitas y Santorini y encuentra el viaje perfecto para ti.">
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
        <h1>EUROPA</h1>
        <p class="header01__text">Ciudades, playas, montañas, pueblos con encanto y rincones únicos. Encuentra inspiración para planificar una experiencia inolvidable.</p>
        <a href="#showroom-recursos" class="boton">Explorar</a>
      </div>
    </header>

    <main>
      
      <section class="sect01">
          <div class="h2Especial">
              <span></span>
              <h2>Finlandia</h2>
          </div>
          <article>
              <!-- hijo 1 -->
              <div>
                  <h3>Laponia</h3>
                  <p>Vive la magia del Círculo Polar Ártico entre bosques nevados, auroras boreales y pueblos llenos de encanto. Un destino perfecto para quienes buscan naturaleza, tranquilidad y experiencias inolvidables.</p>
                  <span></span>
                  <div class="cards">
                      <div class="card">
                          <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix">
                          <h4>Alojamientos únicos</h4>
                          <p>Hospédate en cabañas de madera o iglús de cristal para disfrutar de un entorno incomparable.</p>
                      </div>
                      <div class="card">
                          <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
                          <h4>Experiencias inolvidables</h4>
                          <p>Paseos en trineo, safaris con renos y la posibilidad de contemplar las auroras boreales.</p>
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
          <h2>Italia</h2>
        </div>
        <article>
            <!-- hijo 1 -->
            <div>
              <h3>Dolomitas</h3>
              <p>Descubre uno de los paisajes montañosos más espectaculares de Europa. Los Dolomitas ofrecen rutas de senderismo, lagos de aguas cristalinas y pueblos alpinos con un encanto único.</p>
              <span></span>
              <div class="cards">
                  <div class="card">
                    <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix">
                    <h4>Naturaleza en estado puro</h4>
                    <p>Recorre senderos rodeados de montañas, bosques y miradores impresionantes.</p>
                  </div>
                  <div class="card">
                    <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
                    <h4>Aventura todo el año</h4>
                    <p>Senderismo en verano, esquí en invierno y actividades para todos los niveles.</p>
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
          <h2>Grecia</h2>
        </div>
        <article>
            <!-- hijo 1 -->
            <div>
              <h3>Santorini</h3>
              <p>Disfruta de una de las islas más icónicas del Mediterráneo, famosa por sus casas blancas, iglesias de cúpulas azules y atardeceres inolvidables frente al mar Egeo.</p>
              <span></span>
              <div class="cards">
                  <div class="card">
                    <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix">
                    <h4>Atardeceres únicos</h4>
                    <p>Contempla algunas de las puestas de sol más famosas del mundo.</p>
                  </div>
                  <div class="card">
                    <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
                    <h4>Gastronomía mediterránea</h4>
                    <p>Saborea la cocina griega mientras disfrutas de vistas espectaculares al mar.</p>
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
