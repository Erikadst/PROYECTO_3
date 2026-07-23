<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/icons/W.svg') ?>">
    <link rel="canonical" href="<?= url('/equipo') ?>">
    <title>WanderWay - Conoce a nuestro equipo de viajeros</title>
    <meta name="description" content="Conoce al equipo que hace posible cada viaje. Descubre nuestra pasión por viajar, nuestra experiencia y el compromiso de ayudarte a vivir experiencias únicas.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require app_path('includes/cookielad.php'); ?>
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>
    <?php require app_path('includes/es/nav.php'); ?>

      <header class="header02">
        <img class="header02__media" src="<?= asset('assets/img/views/equipo.avif') ?>" alt="Imagen desde dentro de una tienda de campaña en el desierto, al fondo un hombre de espaldas" title="Desierto">
        <div class="header02__content">
        <p class="header02__eyebrow">Nuestro equipo</p>
        <h1 class="header02__title">Conócenos</h1>
        <p class="header02__text">Descubre quiénes somos y por qué nos apasiona crear viajes únicos pensados para cada persona.</p>
        </div>
    </header>
    <main>
        <section>
            <article class="art03">
                <h2>Nuestra historia</h2>
                <p>WanderWay nació con un objetivo muy claro: convertir cada viaje en una experiencia inolvidable. Lo que comenzó como la ilusión de un pequeño grupo de viajeros apasionados se ha convertido en una agencia especializada en diseñar escapadas y grandes aventuras adaptadas a cada cliente.</p>
                <p>Creemos que viajar es mucho más que visitar un destino. Es descubrir nuevas culturas, crear recuerdos y vivir momentos que permanecen para siempre. Por eso cuidamos cada detalle para que solo tengas que disfrutar del camino.</p>
                <img src="<?= asset('assets/img/views/historia.avif') ?>" alt="Ruinas Antiguas de Italia" title="Ciudad en Antigua">
            </article>
        </section>

        <section>
            <article class="art05">
              <h2>Compartimos una pasión: VIAJAR</h2>
              <p>Para nosotros, viajar significa descubrir, aprender y conectar con el mundo. Cada destino tiene una historia que contar y cada viajero vive una experiencia diferente.</p>
              <p>Nuestro equipo conoce de primera mano muchos de los lugares que recomendamos, lo que nos permite ofrecer consejos personalizados y ayudarte a encontrar el viaje que mejor se adapte a tus gustos, tu presupuesto y tu forma de viajar.</p>
              <p>Porque no vendemos viajes, creamos experiencias que recordarás toda la vida.</p>
              <a href="/es/destinos" class="boton" title="Enlace a Destinos">Destinos</a>
          </article>
        </section>

        <section>
            <article class="art04">
              <h2>El equipo</h2>
              <span class="ralla"></span>
              <div class="contenedor-fichas">
                  <div class="ficha">
                      <h3>Emma Carter</h3>
                      <img src="<?= asset('assets/img/views/emma.avif') ?>" alt="Emma de viaje" title="Emma de viaje">                        
                      <p>Travel Designer · Especialista en crear itinerarios personalizados y encontrar experiencias únicas para cada viajero.</p>
                      <span class="ralla"></span>
                  </div>

                  <div class="ficha">
                      <h3>Lucas Moreau</h3>
                      <img src="<?= asset('assets/img/views/lucas.avif') ?>" alt="Lucas con mochila" title="Lucas con mochila">                        
                      <p>Experto en Destinos · Apasionado por descubrir nuevos lugares, te asesorará para encontrar el destino que mejor encaje con tu forma de viajar.</p>
                      <span class="ralla"></span>
                  </div>

                  <div class="ficha">
                      <h3>Mia Rossi</h3>
                      <img src="<?= asset('assets/img/views/mia.avif') ?>" alt="Mia en Dubai" title="Mia en Dubai">                        
                      <p>Coordinadora de Viajes · Organiza cada detalle de tu aventura, desde el alojamiento hasta las actividades, para que disfrutes sin preocupaciones.</p>
                      <span class="ralla"></span>
                  </div>

                  <div class="ficha">
                      <h3>Noah Andersen</h4>
                      <img src="<?= asset('assets/img/views/noah.avif') ?>" alt="Noah de perfil" title="Noah de perfil">                        
                      <p>Atención al Viajero · Te acompaña antes, durante y después del viaje, resolviendo cualquier duda y ofreciendo un servicio cercano y personalizado.</p>
                      <span class="ralla"></span>
                  </div>
              </div>
          </article>
        </section>

        <section>
            <article class="art01">
              <img src="<?= asset('assets/img/views/pasaporte.avif') ?>" alt="Pasaporte abierto" title="Pasaporte">
              <div>
                  <h2>Prepara tu próximo viaje</h2>
                  <p>Cada aventura comienza con una conversación. Cuéntanos cuál es tu destino soñado y nuestro equipo diseñará una propuesta personalizada para que disfrutes de un viaje único, adaptado a tus preferencias y sin preocuparte por la organización.</p>
                  <a href="/es/contacto" class="boton" title="Enlace a Contacto">Contacta con nosotros</a>
              </div>
          </article>
        </section>
      
    </main>
    <?php require app_path('includes/es/footer.php'); ?>
</body>
</html>

