<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('favicon.svg') ?>">
    <link rel="canonical" href="<?= url('/producto1') ?>">
    <title>Destinos</title>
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
        <p class="header01__text">Descubre ciudades, playas, montañas, pueblos con encanto y rincones únicos. Encuentra inspiración, guías y consejos para planificar una experiencia inolvidable.</p>
        <a href="#showroom-recursos" class="boton">Explorar</a>
      </div>
    </header>

    <main>
      <section>
        <h2>Europa</h2>
        <article class="art15">
          <div>
            <p>Matrix ipsum dolor sit amet. Neo eligendi veritatis codicem et simulacrum.</p>
            <p>Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem. Agent Smith custodit Matrix, sed Trinity et Neo per codicem navigant. Zion resistit machinis dum oraculum responsum revelat.</p>
          </div>

          <div>
            <a href="" class="item">
              <h3>Laponia</h3>
              <p>Neo eligendi veritatis codicem, dum pillula rubra realitatem aperit.</p>
              <img src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix" width="700" height="700">              
            </a>

            <a href="" class="item">
              <h3>Dolomitas</h3>
              <p>Morpheus quaerat optionem et Trinity per simulacrum navigat.</p>
              <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
            </a>
            
            <a href="" class="item">
              <h3>Santorini</h3>
              <p>Agent Smith codicem custodit, sed Zion machinis resistit.</p>
              <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix">
            </a>
          </div>

        </article>

        <h2>América</h2>
        <article class="art15">
          <div>
            <p>Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem. Agent Smith custodit Matrix, sed Trinity et Neo per codicem navigant. Zion resistit machinis dum oraculum responsum revelat.</p>
          </div>

          <div>
            <a href="" class="item">
              <h3>Patagonia</h3>
              <p>Neo eligendi veritatis codicem, dum pillula rubra realitatem aperit.</p>
              <img src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix" width="700" height="700">              
            </a>

            <a href="" class="item">
              <h3>Machu Picchu</h3>
              <p>Morpheus quaerat optionem et Trinity per simulacrum navigat.</p>
              <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
            </a>
            
            <a href="" class="item">
              <h3>Alaska</h3>
              <p>Agent Smith codicem custodit, sed Zion machinis resistit.</p>
              <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix">
            </a>
          </div>
        </article>

        <h2>Asia</h2>
        <article class="art15">
          <div>
            <p>Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem. Agent Smith custodit Matrix, sed Trinity et Neo per codicem navigant. Zion resistit machinis dum oraculum responsum revelat.</p>
          </div>

          <div>
            <a href="" class="item">
              <h3>Bora Bora</h3>
              <p>Neo eligendi veritatis codicem, dum pillula rubra realitatem aperit.</p>
              <img src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix" width="700" height="700">              
            </a>

            <a href="" class="item">
              <h3>Petra</h3>
              <p>Morpheus quaerat optionem et Trinity per simulacrum navigat.</p>
              <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
            </a>
            
            <a href="" class="item">
              <h3>Capadocia</h3>
              <p>Agent Smith codicem custodit, sed Zion machinis resistit.</p>
              <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix">
            </a>
          </div>
        </article>

        <h2>África</h2>
        <article class="art15">
          <div>
            <p>Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem. Agent Smith custodit Matrix, sed Trinity et Neo per codicem navigant. Zion resistit machinis dum oraculum responsum revelat.</p>
          </div>

          <div>
            <a href="" class="item">
              <h3>Cataratas Victoria</h3>
              <p>Neo eligendi veritatis codicem, dum pillula rubra realitatem aperit.</p>
              <img src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix" width="700" height="700">              
            </a>

            <a href="" class="item">
              <h3>Desierto del Sahara</h3>
              <p>Morpheus quaerat optionem et Trinity per simulacrum navigat.</p>
              <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
            </a>
            
            <a href="" class="item">
              <h3>Monte Kilimanjaro</h3>
              <p>Agent Smith codicem custodit, sed Zion machinis resistit.</p>
              <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix">
            </a>
          </div>
        </article>

        <h2>Oceanía</h2>
        <article class="art15">
          <div>
            <p>Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem. Agent Smith custodit Matrix, sed Trinity et Neo per codicem navigant. Zion resistit machinis dum oraculum responsum revelat.</p>
          </div>

          <div>
            <a href="" class="item">
              <h3>Gran barrera de Coral</h3>
              <p>Neo eligendi veritatis codicem, dum pillula rubra realitatem aperit.</p>
              <img src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix" width="700" height="700">              
            </a>

            <a href="" class="item">
              <h3>Milford Sound</h3>
              <p>Morpheus quaerat optionem et Trinity per simulacrum navigat.</p>
              <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
            </a>
            
            <a href="" class="item">
              <h3>Queenstown</h3>
              <p>Agent Smith codicem custodit, sed Zion machinis resistit.</p>
              <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix">
            </a>
          </div>
        </article>
      </section>


    </main>


    <?php require app_path('includes/es/footer.php'); ?>
</body>
</html>
