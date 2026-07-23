<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/icons/W.svg') ?>">
    <link rel="canonical" href="<?= url('/helmugak/europa') ?>">
    <title>WanderWay - Europa, helmugak eta esperientziak</title>
    <meta name="description" content="Ezagutu WanderWay-rekin Europako helmugarik onenak. Arakatu Laponia, Dolomitak eta Santorini, eta aurkitu zuretzat egokiena den bidaia.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require app_path('includes/cookielad.php'); ?>
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>
    <?php require app_path('includes/eu/nav.php'); ?>

    <header class="header01">
      <img class="header01__media" src="<?= asset('assets/img/views/europpa.avif') ?>" alt="Saint Michel mendia" title="Saint Michelle">
      <div class="header01__content">
        <h1>EUROPA</h1>
        <p class="header01__text">Aurkitu inspirazioa esperientzia ahaztezin bat antolatzeko.</p>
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
                  <p>Bizi Ipar Zirkulu Artikoko magia elurrez estalitako basoen, Iparraldeko argien eta xarma berezia duten herrien artean. Natura, lasaitasuna eta esperientzia ahaztezinak bilatzen dituztenentzako helmuga ezin hobea.</p>
                  <span></span>
                  <div class="cards">
                      <div class="card">
                          <img src="<?= asset('assets/img/views/cabana.avif') ?>" alt="Elurrez estalitako etxola" title="Elurrez estalitako etxola">
                          <h4>Ostatu paregabeak</h4>
                          <p>Gozatu paregabeko inguruneaz, zurezko etxoletan edo kristalezko igluetan lo eginez.</p>
                      </div>
                      <div class="card">
                          <img src="<?= asset('assets/img/views/trineo.avif') ?>" alt="Trineoetako txakurrak" title="Perros con trineo">
                          <h4>Experientzia ahaztezinak</h4>
                          <p>Lera-ibilaldiak, elur-oreinen safariak eta Iparraldeko argiak ikusteko aukera.</p>
                      </div>
                  </div>
                  <a href="<?= url('/eu/kontaktua') ?>" class="boton" title="Kontaktuetara esteka">Bidaia hau nahi dut</a>
              </div>
              <!-- hijo 2 -->
              <div>
                  <img src="<?= asset('assets/img/views/laponia1.avif') ?>" alt="Iparraldeko argiak dituen basoan dagoen pertsona" title="Basoa eta iparraldeko argiak">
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
              <h3>Dolomitak</h3>
              <p>Ezagutu Europako mendi-paisaia ikusgarrienetako bat. Dolomitek mendi-ibilbideak, ur gardeneko aintzirak eta xarma berezia duten Alpeetako herriak eskaintzen dituzte.</p>
              <span></span>
              <div class="cards">
                  <div class="card">
                    <img src="<?= asset('assets/img/views/senderismo.avif') ?>" alt="Mendian ibiltzen diren pertsonak" title="Dolomitak">
                    <h4>Natura bere egoerarik garbienean</h4>
                    <p>Ibil zaitez mendiz, basoz eta begiratoki ikusgarriz inguratutako bidezidorretan.</p>
                  </div>
                  <div class="card">
                    <img src="<?= asset('assets/img/views/raquetas.avif') ?>" alt="Elurretako erraketekin ibiltzen diren pertsonak" title="mendi ibilaldiak Dolomitetan">
                    <h4>Abentura urte osoan</h4>
                    <p>Udan mendi-ibilaldiak, neguan eskia eta maila guztietarako jarduerak.</p>
                  </div>
              </div>
              <a href="<?= url('/eu/kontaktua') ?>" class="boton" title="Kontaktuerata esteka">Bidaia hau nahi dut</a>
            </div>
            <!-- hijo 2 -->
            <div>
                <img src="<?= asset('assets/img/views/dolomitas1.avif') ?>" alt="Aintzira, etxola eta mendiak" title="Dolomitak">
            </div>
        </article>
      </section>

      <section class="sect01">
        <div class="h2Especial">
          <span></span>
          <h2>Grezia</h2>
        </div>
        <article>
            <!-- hijo 1 -->
            <div>
              <h3>Santorini</h3>
              <p>Gozatu Mediterraneoko uharte ezagunenetako batez, bere etxe zuriak, kupula urdineko elizak eta Egeo itsasoaren aurrean ikus daitezkeen ilunabar ahaztezinengatik ospetsua.</p>
              <span></span>
              <div class="cards">
                  <div class="card">
                    <img src="<?= asset('assets/img/views/atardecer.avif') ?>" alt="Santoriniko ilunabarra, etxeak eta itsasoa">
                    <h4>Ilunabar paregabeak</h4>
                    <p>Munduko ilunabar ospetsuenetako batzuk ikusi.</p>
                  </div>
                  <div class="card">
                    <img src="<?= asset('assets/img/views/gastronomia.avif') ?>" alt="Janaria duen platera, olioa botatzen" title="Santorini">
                    <h4>Mediterraneoko gastronomia</h4>
                    <p>Dastatu Greziako sukaldaritza, itsasoaren ikuspegi ikusgarriez gozatzen duzun bitartean.</p>
                  </div>
              </div>
              <a href="<?= url('/eu/kontaktua') ?>" class="boton" title="Kontaktuerata esteka">Bidaia hau nahi dut</a>
              </div>
              <!-- hijo 2 -->
              <div>
                <img src="<?= asset('assets/img/views/santorini1.avif') ?>" alt="Playa de Santorini">
            </div>
        </article>
      </section>

    </main>


    <?php require app_path('includes/eu/footer.php'); ?>
</body>
</html>

