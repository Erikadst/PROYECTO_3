<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('favicon.svg') ?>">
    <link rel="canonical" href="<?= url('/quienes-somos') ?>">
    <title>Nuestro equipo de viajeros</title>
    <meta name="description" content="Conoce al equipo que hace posible cada viaje. Descubre nuestra pasión por viajar, nuestra experiencia y el compromiso de ayudarte a vivir experiencias únicas.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>
    <?php require app_path('includes/es/nav.php'); ?>

      <header class="header02">
        <img class="header02__media" src="<?= asset('assets/img/test/dummy02.avif') ?>" alt="Escena de Matrix">
        <div class="header02__content">
        <p class="header02__eyebrow">Nuestro equipo</p>
        <h1 class="header02__title">Conócenos</h1>
        <p class="header02__text">Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat optionem et realitatem.</p>
        <a href="#showroom-recursos" class="boton">Continuar</a>
        </div>
    </header>
    <main>
        <section>
            <article class="art03">
                <h2>Nuestra historia</h2>
                <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et simulacrum. Agent Smith erroribus reiciendis, Zion libertatem defendit.</p>
                <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat optionem et realitatem.</p>
                <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix" title="">
            </article>
        </section>

        <section>
            <article class="art12">
                <h2>Compartimos una pasión: Viajar</h2>
                <p>Nuestra misión es inspirarte a descubrir el mundo con información útil, recomendaciones de confianza y experiencias auténticas.</p>
                <div>
                    <div class="ficha">
                    <img src="<?= asset('assets/img/test/dummy01.avif') ?>" alt="Escena de Matrix" title="">
                    <div>
                        <h3>Valeria Castro</h3>
                        <p>Valeria busca destinos únicos y comparte recomendaciones para que cada viaje se convierta en una experiencia inolvidable, sin importar el presupuesto.</p>
                        <p>Fundadora y Experta en Viajes</p>
                    </div>
                    </div>

                    <div class="ficha">
                    <img src="<?= asset('assets/img/test/dummy02.avif') ?>" alt="Escena de Matrix" title="">
                    <div>
                        <h3>Adrián Moreno</h3>
                        <p>Adrián investiga cada destino al detalle y crea guías prácticas con itinerarios, consejos y lugares imprescindibles para todo tipo de viajeros.</p>
                        <p>Editor de Contenidos</p>
                    </div>
                    </div>

                    <div class="ficha">
                    <img src="<?= asset('assets/img/test/dummy03.avif') ?>" alt="Escena de Matrix" title="">
                    <div>
                        <h3>Lucía Herrera</h3>
                        <p>Lucía captura la esencia de cada lugar a través de su cámara, mostrando paisajes, cultura y momentos que inspiran a explorar el mundo.</p>
                        <p>Fotógrafa de Viajes</p>
                    </div>
                    </div>

                    <div class="ficha">
                    <img src="<?= asset('assets/img/test/dummy04.avif') ?>" alt="Escena de Matrix" title="">
                    <div>
                        <h3>Hugo Vega</h3>
                        <p>Hugo diseña recorridos, descubre actividades auténticas y comparte recomendaciones para que cada aventura sea única y fácil de organizar.</p>
                        <p>Especialista en Rutas y Experiencias</p>
                    </div>
                    </div>
                </div>
            </article>
        </section>
      
    </main>
    <?php require app_path('includes/es/footer.php'); ?>
</body>
</html>
