<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/icons/W.svg') ?>">
    <link rel="canonical" href="<?= url('/') ?>">
    <title>WanderWay - Viajes a medida y experiencias inolvidables</title>
    <meta name="description" content="Agencia de viajes WanderWay. Especialistas en viajes personalizados, vacaciones y escapadas. Las mejores ofertas para viajar desde España.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require app_path('includes/cookielad.php'); ?>
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>

    <?php require app_path('includes/es/nav.php'); ?>

    <header class="header01">
      <img class="header01__media" src="<?= asset('assets/img/views/hero1b.avif') ?>" alt="Palmeras" title="Dos palmeras">
      <div class="header01__content">
        <h1>WanderWay</h1>
        <p class="header01__text">Tu próxima aventura comienza aquí.</p>
        <a href="<?= url('/es/destinos') ?>" class="boton" title="Enlace a la página de destinos">Ver destinos </a>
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
            <h2 class="moduloNikoH2">Descubre nuestros destinos</h2>
        </section>

        <section>
        <!-- DESTINOS -->
            
            <article class="art16">
                <div>
                    <h3>Europa</h3>
                    <p>Recorre ciudades con siglos de historia, pueblos con encanto y algunos de los paisajes más espectaculares del mundo. Desde montañas nevadas hasta islas bañadas por el Mediterráneo, Europa ofrece experiencias para todos los viajeros.</p>
                    <a href="<?= url('/es/destinos/europa') ?>" class="boton" title="Enlace a destinos Europa">Explora Europa</a>
                </div>
                <div>
                    <img src="<?= asset('assets/img/views/europpa.avif') ?>" alt="Monte Saint Michele" title="Monte">
                </div>
            </article>

            <article class="art16 invert">
                <div>
                    <h3>América</h3>
                    <p>Vive la inmensidad de la naturaleza y la riqueza cultural de un continente lleno de contrastes. Glaciares, selvas, montañas y ciudades vibrantes te esperan en cada rincón.</p>
                    <a href="<?= url('/es/destinos/america') ?>" class="boton" title="Enlace a destinos América">Explora América</a>
                </div>
                <div>
                    <img src="<?= asset('assets/img/views/americab.avif') ?>" alt="Cataratas Victoria" title="Cataratas">
                </div>
            </article>

            <article class="art16">
                <div>
                    <h3>Asia</h3>
                    <p>Descubre templos milenarios, paisajes únicos y tradiciones fascinantes. Un continente donde la cultura, la gastronomía y la aventura se unen para crear viajes inolvidables.</p>
                    <a href="<?= url('/es/destinos') ?>" class="boton" title="Enlace a destinos Asia">Explora Asia</a>
                </div>
            <div>
                <img src="<?= asset('assets/img/views/asia.avif') ?>" alt="Templo asiatico blanco" title="Templo">
            </div>
            
            </article>

            <article class="art16 invert">
                <div>
                    <h3>África</h3>
                    <p>Sumérgete en la magia de la naturaleza salvaje, los desiertos infinitos y una diversidad cultural incomparable. África ofrece aventuras que dejan huella para siempre.</p>
                    <a href="<?= url('/es/destinos') ?>" class="boton" title="Enlace a destinos África">Explora África</a>
                </div>
                <div>
                <img src="<?= asset('assets/img/views/africa.avif') ?>" alt="Playa de África" title="Playa">
            </div>
            </article>

            <article class="art16">
                <div>
                    <h3>Pacífico</h3>
                    <p>Islas de aguas cristalinas, volcanes, arrecifes de coral y una naturaleza extraordinaria hacen del Pacífico el destino ideal para quienes buscan desconectar y vivir experiencias únicas.</p>
                    <a href="<?= url('/es/destinos') ?>" class="boton" title="Enlace a destinos Pacífico">Explora el Pacífico</a>
                </div>
                <div>
                    <img src="<?= asset('assets/img/views/pacifico.avif') ?>" alt="Sidney" title="Ciudad">
                </div>     
            </article>
        </section>
        
        <section>
            <h2>¿Necesitas inspiración?</h2>
            <article class="art11">
                <div>
                    <img src="<?= asset('assets/img/views/aurora_grid.avif') ?>" alt="Aurora boreal de Laponia" title="Aurora boreal">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/brazil_grid.avif') ?>" alt="Playa de Brasil" title="Brasi">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/canada_grid.avif') ?>" alt="Lago de Canada con montañas al fondo" title="Canada">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/italia_grid.avif') ?>" alt="El Coliseo" title="Coliseo">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/italia_grid1.avif') ?>" alt="Ciudad de Italia en acantilado" title="Ciudad acantilado">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/sanfrancisco_grid.avif') ?>" alt="Puente San Francisco con nubes" title="Puente">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/shangai_grid.avif') ?>" alt="Ciudad de Shangai" title="Shangai">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/slovenia_grid.avif') ?>" alt="Lago de Eslovenia con isla en el medio" title="Lago">
                </div>
            </article>
        </section>

        <section>
        <!-- SERVICIOS -->
            <article>
                <div class="modulePersonal01">
                    <div>
                        <h3 data-lang>Viajes Personalizados</h3>
                        <img src="<?= asset('assets/img/icons/pen-to-square-regular-full.svg') ?>" alt="Icono" title="Hoja con lapiz">
                    </div>
                    <div>
                        <h3>Mejor precio garantizado</h3>
                        <img src="<?= asset('assets/img/icons/euro-sign-solid-full.svg') ?>" alt="Icono" title="Simbolo euro">
                    </div>
                    <div>
                        <h3>Viaja con tranquilidad</h3>
                        <img src="<?= asset('assets/img/icons/shield-solid-full.svg') ?>" alt="Icono" title="Escudo">
                    </div>
                    <div>
                        <h3>Más de 40 destinos</h3>
                        <img src="<?= asset('assets/img/icons/earth-europe-solid-full.svg') ?>" alt="Icono" title="Mundo">
                    </div>
                </div>
            </article>
        </section>
        
        <section> 
        <!-- PORQUE ELEJIRNOS -->
            <article class="art06">
              <div>
                  <h2>Preparamos tu viaje</h2>
                  <p>Cuéntanos cómo imaginas tu próxima aventura y nosotros nos encargaremos del resto. Diseñamos itinerarios personalizados, seleccionamos los mejores alojamientos y organizamos cada detalle para que disfrutes de un viaje adaptado a tus gustos, necesidades y presupuesto.</p>
                  <a href="<?= url('/es/contacto') ?>" title="Enlace a Contacto" class="boton">Hablemos de tu viaje</a>
              </div>     
            </article>
        </section>

    </main>
   
    <?php require app_path('includes/es/footer.php'); ?>
  </body>
</html>

