<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('/public/assets/img/icons/W.svg')?>">
    <link rel="canonical" href="<?= url('/producto1') ?>">
    <title>WanderWay - Destinos</title>
    <meta name="description" content="Descubre los mejores destinos de viaje con guías, recomendaciones y consejos. Encuentra inspiración para planificar tus próximas vacaciones y escapadas.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>
    <?php require app_path('includes/es/nav.php'); ?>

    <header class="header01">
      <img class="header01__media" src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix">
      <div class="header01__content">
        <p class="header01__eyebrow">Destinos</p>
        <h1>Descubre destinos únicos por todo el mundo</h1>
        <p class="header01__text">Ciudades, playas, montañas, pueblos con encanto y rincones únicos. Encuentra inspiración para planificar una experiencia inolvidable.</p>
      </div>
    </header>

    <main>

      <section>
        <article class="art02-bis">
          <div class="textos">
              <h2>Europa</h2>
              <p>Europa combina historia, cultura y naturaleza en un mismo continente. Pasea por ciudades llenas de patrimonio, descubre pueblos con encanto, recorre impresionantes cordilleras y relájate en costas bañadas por el Mediterráneo. Un destino perfecto para quienes buscan una mezcla de aventura, gastronomía y tradición.</p>
              <a href="/es/destinos/europa" class="moduloBoton02">
                  <span>Destinos Europa</span>
                  <img src="<?= asset('assets/img/icons/arrow-forward-outline.svg') ?>" alt="Matrix ipsum" title="Matrix ipsum">
              </a>
          </div>

          <div class="imagenes">
              <a href="<?= route_url('/es/destinos/europa') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Laponia</h3>
              </a>
              <a href="<?= route_url('/es/destinos/europa') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy02.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Dolomitas</h3>
              </a>
              <a href="<?= route_url('/es/destinos/europa') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Santorini</h3>
              </a>
          </div>
        </article>

        <article class="art02-bis">
          <div class="textos">
              <h2>América</h2>
              <p>Desde glaciares y montañas hasta selvas tropicales y antiguas civilizaciones, América ofrece una increíble diversidad de paisajes y experiencias. Es el continente ideal para quienes desean combinar naturaleza, cultura y aventura en un mismo viaje.</p>
              <a href="/es/destinos/america" class="moduloBoton02">
                  <span>Destinos América</span>
                  <img src="<?= asset('assets/img/icons/arrow-forward-outline.svg') ?>" alt="Matrix ipsum" title="Matrix ipsum">
              </a>
          </div>

          <div class="imagenes">
              <a href="<?= route_url('/es/destinos/america') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Patagonia</h3>
              </a>
              <a href="<?= route_url('/es/destinos/america') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy02.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Machu Picchu</h3>
              </a>
              <a href="<?= route_url('/es/destinos/america') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Alaska</h3>
              </a>
          </div>
        </article>

        <article class="art02-bis">
          <div class="textos">
              <h2>Asia</h2>
              <p>Asia sorprende por su riqueza cultural, sus paisajes únicos y sus tradiciones milenarias. Templos, desiertos, montañas y ciudades llenas de vida convierten este continente en un destino fascinante para cualquier tipo de viajero.</p>
              <a href="/es/destinos" class="moduloBoton02">
                  <span>Destinos Asia</span>
                  <img src="<?= asset('assets/img/icons/arrow-forward-outline.svg') ?>" alt="Matrix ipsum" title="Matrix ipsum">
              </a>
          </div>

          <div class="imagenes">
              <a href="<?= route_url('/es/destinos') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Maldivas</h3>
              </a>
              <a href="<?= route_url('/es/destinos') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy02.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Petra</h3>
              </a>
              <a href="<?= route_url('/es/destinos') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Capadocia</h3>
              </a>
          </div>
        </article>

        <article class="art02-bis">
          <div class="textos">
              <h2>África</h2>
              <p>África es un continente lleno de contrastes, donde la naturaleza salvaje, los desiertos infinitos y las culturas ancestrales crean experiencias inolvidables. Desde safaris hasta impresionantes cascadas y montañas, cada viaje ofrece una conexión única con el entorno.</p>
              <a href="/es/destinos" class="moduloBoton02">
                  <span>Destinos África</span>
                  <img src="<?= asset('assets/img/icons/arrow-forward-outline.svg') ?>" alt="Matrix ipsum" title="Matrix ipsum">
              </a>
          </div>

          <div class="imagenes">
              <a href="<?= route_url('/es/destinos') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Cataratas Victoria</h3>
              </a>
              <a href="<?= route_url('/es/destinos') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy02.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Desierto del Sahara</h3>
              </a>
              <a href="<?= route_url('/es/destinos') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Monte Kilimajaro</h3>
              </a>
          </div>
        </article>

        <article class="art02-bis">
          <div class="textos">
              <h2>Pacífico</h2>
              <p>El Pacífico invita a descubrir islas paradisíacas, arrecifes de coral y paisajes volcánicos de una belleza extraordinaria. Es el destino perfecto para quienes buscan desconectar, practicar actividades al aire libre o disfrutar de playas de aguas cristalinas.</p>
              <a href="/es/destinos" class="moduloBoton02">
                  <span>Destinos Pacífico</span>
                  <img src="<?= asset('assets/img/icons/arrow-forward-outline.svg') ?>" alt="Matrix ipsum" title="Matrix ipsum">
              </a>
          </div>

          <div class="imagenes">
              <a href="<?= route_url('/es/destinos') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Nueva Zelanda</h3>
              </a>
              <a href="<?= route_url('/es/destinos') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy02.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Australia</h3>
              </a>
              <a href="<?= route_url('/es/destinos') ?>" title="Matrix ipsum">
                  <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix" title="Matrix ipsum">
                  <h3>Polinesia Francesa</h3>
              </a>
          </div>
        </article>
      </section>

    </main>


    <?php require app_path('includes/es/footer.php'); ?>
</body>
</html>
