<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('/public/assets/img/icons/W.svg') ?>">
    <link rel="canonical" href="<?= url('/') ?>">
    <title>WanderWay</title>
    <meta name="description" content="Agencia de viajes WanderWay. Especialistas en viajes personalizados, vacaciones y escapadas. Las mejores ofertas para viajar desde España.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>

    <?php require app_path('includes/es/nav.php'); ?>

    <header class="header01">
      <img class="header01__media" src="<?= asset('App/app/img/hero1b.avif') ?>" alt="Escena de Matrix">
      <div class="header01__content">
        <h1>WanderWay</h1>
        <p class="header01__text">Tu próxima aventura comienza aquí.</p>
        <a href="#showroom-recursos" class="boton">Ver destinos</a>
      </div>
    </header>

    <main>

        <section>
          <article class="art05">
              <h2>Viajes diseñados para ti</h2>
              <p>En WanderWay creemos que cada viaje debe ser tan único como quien lo vive asdgd dhasdhdafh sgasgsg.</p>
              <p>Diseñamos experiencias personalizadas para que solo tengas que preocuparte de disfrutar, mientras nosotros nos encargamos de cada detalle, desde la planificación hasta el regreso a casa.</p>
          </article>            
        </section>

        <section id="showroom-recursos">
            <h2 class="moduloNikoH2">DESCUBRE NUESTROS DESTINOS</h2>
        </section>

        <section>
        <!-- DESTINOS -->
            
            <article class="art16">
                <div>
                    <h3>Europa</h3>
                    <p>Recorre ciudades con siglos de historia, pueblos con encanto y algunos de los paisajes más espectaculares del mundo. Desde montañas nevadas hasta islas bañadas por el Mediterráneo, Europa ofrece experiencias para todos los viajeros.</p>
                    <a href="/es/destinos/europa" class="boton">Explora Europa</a>
                </div>
                <div>
                    <img src="<?= asset('App/app/img/europa1a.avif') ?>" alt="Escena de Matrix">
                    <img src="<?= asset('App/app/img/europpa.avif') ?>" alt="Escena de Matrix">
                </div>
            </article>

            <article class="art16 invert">
                <div>
                    <h3>América</h3>
                    <p>Vive la inmensidad de la naturaleza y la riqueza cultural de un continente lleno de contrastes. Glaciares, selvas, montañas y ciudades vibrantes te esperan en cada rincón.</p>
                    <a href="/es/destinos/america" class="boton">Explora América</a>
                </div>
                <div>
                    <img src="<?= asset('App/app/img/americaa.avif') ?>" alt="Escena de Matrix">
                </div>
            </article>

            <article class="art16">
                <div>
                    <h3>Asia</h3>
                    <p>Descubre templos milenarios, paisajes únicos y tradiciones fascinantes. Un continente donde la cultura, la gastronomía y la aventura se unen para crear viajes inolvidables.</p>
                    <a href="/es/destinos" class="boton">Explora Asia</a>
                </div>
            <div>
                <img src="<?= asset('App/app/img/asia.avif') ?>" alt="Escena de Matrix">
            </div>
            
            </article>

            <article class="art16 invert">
                <div>
                    <h3>África</h3>
                    <p>Sumérgete en la magia de la naturaleza salvaje, los desiertos infinitos y una diversidad cultural incomparable. África ofrece aventuras que dejan huella para siempre.</p>
                    <a href="/es/destinos" class="boton">Explora África</a>
                </div>
                <div>
                <img src="<?= asset('App/app/img/africa.avif') ?>" alt="Escena de Matrix">
            </div>
            </article>

            <article class="art16">
                <div>
                    <h3>Pacífico</h3>
                    <p>Islas de aguas cristalinas, volcanes, arrecifes de coral y una naturaleza extraordinaria hacen del Pacífico el destino ideal para quienes buscan desconectar y vivir experiencias únicas.</p>
                    <a href="/es/destinos" class="boton">Explora el Pacífico</a>
                </div>
                <div>
                    <img src="<?= asset('App/app/img/pacifico.avif') ?>" alt="Escena de Matrix">
                </div>
            
            </article>
        </section>
        
        <section>
            <h2>¿Necesitas inspiración?</h2>
            <article class="art11">
                <div>
                    <img src="<?= asset('App/app/img/aurora_grid.avif') ?>" alt="Escena de Matrix">
                </div>

                <div>
                    <img src="<?= asset('App/app/img/brazil_grid.avif') ?>" alt="Escena de Matrix">
                </div>

                <div>
                    <img src="<?= asset('App/app/img/canada_grid.avif') ?>" alt="Escena de Matrix">
                </div>

                <div>
                    <img src="<?= asset('App/app/img/italia_grid.avif') ?>" alt="Escena de Matrix">
                </div>

                <div>
                    <img src="<?= asset('App/app/img/italia_grid1.avif') ?>" alt="Escena de Matrix">
                </div>

                <div>
                    <img src="<?= asset('App/app/img/sanfrancisco_grid.avif') ?>" alt="Escena de Matrix">
                </div>

                <div>
                    <img src="<?= asset('App/app/img/shangai_grid.avif') ?>" alt="Escena de Matrix">
                </div>

                <div>
                    <img src="<?= asset('App/app/img/slovenia_grid.avif') ?>" alt="Escena de Matrix">
                </div>
            </article>
        </section>

        <section>
        <!-- SERVICIOS -->
            <article>
                <div class="modulePersonal01">
                    <div>
                        <h4 data-lang>Viajes Personalizados</h4>
                        <img src="<?= asset('assets/img/icons/pen-to-square-regular-full.svg') ?>" alt="">
                    </div>
                    <div>
                        <h4>Mejor precio garantizado</h4>
                        <img src="<?= asset('assets/img/icons/euro-sign-solid-full.svg') ?>" alt="">
                    </div>
                    <div>
                        <h4>Viaja con tranquilidad</h4>
                        <img src="<?= asset('assets/img/icons/shield-solid-full.svg') ?>" alt="">
                    </div>
                    <div>
                        <h4>Más de 40 destinos</h4>
                        <img src="<?= asset('assets/img/icons/earth-europe-solid-full.svg') ?>" alt="">
                    </div>
                </div>
            </article>
        </section>
        
        <section> 
        <!-- PORQUE ELEJIRNOS -->
            <article class="art06">
              <div>
                  <h3>Preparamos tu viaje</h3>
                  <p>Cuéntanos cómo imaginas tu próxima aventura y nosotros nos encargaremos del resto. Diseñamos itinerarios personalizados, seleccionamos los mejores alojamientos y organizamos cada detalle para que disfrutes de un viaje adaptado a tus gustos, necesidades y presupuesto.</p>
                  <a href="/es/contacto" title="" class="boton">Hablemos de tu viaje</a>
              </div>     
            </article>
        </section>



    </main>
   
    <?php require app_path('includes/es/footer.php'); ?>
  </body>
</html>
