<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/icons/W.svg') ?>">
    <link rel="canonical" href="<?= url('/destino2') ?>">
    <title>WanderWay - América, aventuras y destinos</title>
    <meta name="description" content="Descubre los mejores destinos de América con WanderWay. Explora la Patagonia, Machu Picchu y Alaska y vive una aventura inolvidable.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require app_path('includes/cookielad.php'); ?>
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>
    <?php require app_path('includes/es/nav.php'); ?>

    <header class="header01">
      <img class="header01__media" src="<?= asset('assets/img/views/americab.avif') ?>" alt="Atardecer con cataratas" title="Cataratas Victoria">
      <div class="header01__content">
        <h1>AMÉRICA</h1>
        <p class="header01__text">Ciudades, playas, montañas, pueblos con encanto y rincones únicos. Encuentra inspiración para planificar una experiencia inolvidable.</p>
        <a href="#showroom-recursos" class="boton" title="Enlace a América">Explorar</a>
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
                          <img src="<?= asset('assets/img/views/rutas.avif') ?>" alt="Paisaje de montaña nevada con mujer sentada con mochila" title="Senderismo">
                          <h4>Rutas entre paisajes únicos</h4>
                          <p>Descubre parques nacionales, senderos y miradores rodeados de una naturaleza espectacular.</p>
                      </div>
                      <div class="card">
                          <img src="<?= asset('assets/img/views/glaciar.avif') ?>" alt="Glacias Perito Moreno" title="Galciar">
                          <h4>Glaciares y lagos</h4>
                          <p>Admira enormes glaciares y navega por lagos de aguas cristalinas en un entorno incomparable.</p>
                      </div>
                  </div>
                  <a href="<?= url('/es/contacto') ?>" class="boton" title="Enlace a Contacto">Quiero este viaje</a>
              </div>
              <!-- hijo 2 -->
              <div>
                  <img src="<?= asset('assets/img/views/patagonia1.avif') ?>" alt="Atardecer en Torres del Paine" title="Patagonia">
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
                    <img src="<?= asset('assets/img/views/machu.avif') ?>" alt="Ruinas atras monte" title="Ciudad en ruinas">
                    <h4>Historia milenaria</h4>
                    <p>Recorre la antigua ciudad inca y descubre el legado de una de las civilizaciones más fascinantes.</p>
                  </div>
                  <div class="card">
                    <img src="<?= asset('assets/img/views/paisajeandino.avif') ?>" alt="Paisaje de montaña con alpacas" title="Paisaje andino">
                    <h4>Paisajes andinos</h4>
                    <p>Disfruta de impresionantes vistas entre montañas, valles y caminos llenos de historia.</p>
                  </div>
              </div>
              <a href="<?= url('/es/contacto') ?>" class="boton" title="Enlace a Contacto">Quiero este viaje</a>
            </div>
            <!-- hijo 2 -->
            <div>
                <img src="<?= asset('assets/img/views/mavchupi1.avif') ?>" alt="Machu Picchu" title="Machu Picchu">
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
                    <img src="<?= asset('assets/img/views/fauna.avif') ?>" alt="Ballena saltando atras nieve" title="Alaska">
                    <h4>Fauna salvaje</h4>
                    <p>Observa osos, alces, águilas y ballenas en su hábitat natural.</p>
                  </div>
                  <div class="card">
                    <img src="<?= asset('assets/img/views/alaskab.avif') ?>" alt="Ciudad de Alaska" title="Ciudad de Alaska">
                    <h4>La ciudad más fria de Estados Unidos</h4>
                    <p>Donde la vida urbana se encuentra con glaciares, bosques y la posibilidad de contemplar auroras boreales.</p>
                  </div>
              </div>
              <a href="<?= url('/es/contacto') ?>" class="boton" title="Enlace a Contacto">Quiero este viaje</a>
            </div>
            <!-- hijo 2 -->
            <div>
                <img src="<?= asset('assets/img/views/alaska1.avif') ?>" alt="Paisaje de una reserva natural de Alaska" tilte="Kenai">
            </div>
        </article>
      </section>

    </main>


    <?php require app_path('includes/es/footer.php'); ?>
</body>
</html>

