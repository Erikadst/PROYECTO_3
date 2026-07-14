<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('favicon.svg') ?>">
    <link rel="canonical" href="<?= url('/') ?>">
    <title>WanderWay</title>
    <meta name="description" content="Agencia de viajes WanderWay. Especialistas en viajes personalizados, vacaciones y escapadas. Las mejores ofertas para viajar desde España.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>

    <?php require app_path('includes/es/nav.php'); ?>

    <header class="header01">
      <img class="header01__media" src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix">
      <div class="header01__content">
        <h1>WanderWay</h1>
        <p class="header01__text">Tu próxima aventura comienza aquí.</p>
        <a href="#showroom-recursos" class="boton">Ver destinos</a>
      </div>
    </header>

    <main>

        <section>
        <!-- DESTINOS -->
         <h2>Destinos</h2>
            <article class="art16">
                <div>
                    <h3>Europa</h3>
                    <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et simulacrum. Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem. Trinity navigat per lineas codicis dum machinae architecto mundum regunt.</p>
                    <p>Agent Smith recusandae libertatem, sed Zion veritatem defendit.</p>
                    <a href="#" class="boton">IR</a>
                </div>
                <div>
                    <img src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix">
                </div>
            </article>

            <article class="art16 invert">
                <div>
                    <h3>América</h3>
                    <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat optionem et Neo codicem sequitur. Pillula rubra simulacrum frangit, dum Trinity ostium ad realitatem invenit.</p>
                    <p>Machinae systema custodiunt, sed electio cursum mutat.</p>
                    <a href="#" class="boton">IR</a>
                </div>
                <div>
                    <img src="<?= asset('assets/img/test/dummy02.avif') ?>" alt="Escena de Matrix">
                </div>
            </article>

            <article class="art16">
                <div>
                    <h3>Asia</h3>
                    <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatem et leges mundi virtualis superat. Oraculum quaestionem relinquit, Morpheus fidem servat et Zion vigilat.</p>
                    <p>Codex fluit et simulacrum novam viam demonstrat.</p>
                    <a href="#" class="boton">IR</a>
                </div>
            <div>
                <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
            </div>
            
            </article>

            <article class="art16 invert">
                <div>
                    <h3>África</h3>
                    <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Trinity codicem legit et Agent Smith intra systema multiplicatur. Neo autem realitatem eligit et machinarum ordinem recusat.</p>
                    <p>Pillula rubra viam aperit; nulla electio sine consequentia manet.</p>
                    <a href="#" class="boton">IR</a>
                </div>
                <div>
                <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix">
            </div>
            </article>

            <article class="art16">
                <div>
                    <h3>Oceanía</h3>
                    <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatem et leges mundi virtualis superat. Oraculum quaestionem relinquit, Morpheus fidem servat et Zion vigilat.</p>
                    <p>Codex fluit et simulacrum novam viam demonstrat.</p>
                    <a href="#" class="boton">IR</a>
                </div>
                <div>
                    <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix">
                </div>
            
            </article>
        </section>
        
        <section> 
        <!-- PORQUE ELEJIRNOS -->
            <article class="art06">
              <div>
                  <h3>¿Porqué elejirnos?</h3>
                  <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Agent Smith erroribus reiciendis, Zion libertatem defendit dum machinae mundum regunt.</p>
                  <a href="#" title="" class="boton">Contacto</a>
              </div>     
          </article>
        </section>

        <section>
        <!-- SERVICIOS -->
            <article>
                <div class="modulePersonal01">
                    <div>
                        <h4 data-lang>Viajes Personalizados</h4>
                        <img src="<?= asset('assets/img/icons/truck.svg') ?>" alt="">
                    </div>
                    <div>
                        <h4>Mejor precio garantizado</h4>
                        <img src="<?= asset('assets/img/icons/tools.svg') ?>" alt="">
                    </div>
                    <div>
                        <h4>Viaja con tranquilidad</h4>
                        <img src="<?= asset('assets/img/icons/clip.svg') ?>" alt="">
                    </div>
                    <div>
                        <h4>Más de 40 destinos</h4>
                        <img src="<?= asset('assets/img/icons/bag.svg') ?>" alt="">
                    </div>
                </div>
            </article>
        </section>

    </main>
   
    <?php require app_path('includes/es/footer.php'); ?>
  </body>
</html>
