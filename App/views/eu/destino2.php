<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/icons/W.svg') ?>">
    <link rel="canonical" href="<?= url('/helmugak/amerika') ?>">
    <title>WanderWay - Amerika, abenturak eta helmugal</title>
    <meta name="description" content="Ezagutu WanderWayrekin Amerikako helmugarik onenak. Arakatu Patagonia, Machu Picchu eta Alaska, eta bizi abentura ahaztezin bat.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require app_path('includes/cookielad.php'); ?>
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>
    <?php require app_path('includes/eu/nav.php'); ?>

    <header class="header01">
      <img class="header01__media" src="<?= asset('assets/img/views/americab.avif') ?>" alt="Ilunabarra ur-jauziekin" title="Biktoria Ur-jauziak">
      <div class="header01__content">
        <h1>AMERIKA</h1>
        <p class="header01__text">Hiriak, hondartzak, mendiak, xarma berezia duten herriak eta txoko paregabeak. Aurkitu inspirazioa esperientzia ahaztezin bat antolatzeko.</p>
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
                  <p>Arakatu planetako txokorik ikusgarrienetako bat; glaziarrek, ur turkesazko aintzirek eta amaierarik gabeko mendiek natura maite dutenentzat paisaia ahaztezinak sortzen dituzte.</p>
                  <span></span>
                  <div class="cards">
                      <div class="card">
                          <img src="<?= asset('assets/img/views/rutas.avif') ?>" alt="Emakumea motxilarekin elurrez estalitako mendi-paisaia batean" title="Ibilaldiak">
                          <h4>Ibilbideak paisaia paregabeen artean</h4>
                          <p>Ezagutu natura ikusgarriz inguratutako parke nazionalak, bidezidorrak eta begiratokiak.</p>
                      </div>
                      <div class="card">
                          <img src="<?= asset('assets/img/views/glaciar.avif') ?>" alt="Perito Moreno Glaziarra" title="Glaziarra">
                          <h4>Glaziarrak eta aintzirak</h4>
                          <p>Miretsi glaziar ikusgarriak eta nabigatu ur gardeneko aintziretan, parekorik gabeko ingurune batean.</p>
                      </div>
                  </div>
                  <a href="<?= url('/eu/kontaktua') ?>" class="boton" title="Kontatura esteka">Bidaia hau nahi dut</a>
              </div>
              <!-- hijo 2 -->
              <div>
                  <img src="<?= asset('assets/img/views/patagonia1.avif') ?>" alt="Torres del Painen ilunabarra" title="Patagonia">
              </div>
          </article>
      </section>

      <section class="sect01">
        <div class="h2Especial">
          <span></span>
          <h2>Peru</h2>
        </div>
        <article>
            <!-- hijo 1 -->
            <div>
              <h3>Machu Picchu</h3>
              <p>Bidaiatu Andeen bihotzera eta ezagutu munduko mirari arkeologiko ospetsuenetako bat. Historia, kultura eta paisaia ikusgarriak esperientzia ahaztezin batean elkartzen dira.</p>
              <span></span>
              <div class="cards">
                  <div class="card">
                    <img src="<?= asset('assets/img/views/machu.avif') ?>" alt="Aztarnak, atzean mendiak" title="Hiri baten aztarnak">
                    <h4>Mila urteko historia</h4>
                    <p>Ibili antzinako hiri inkan zehar eta ezagutu zibilizazio liluragarrienetako baten ondarea.</p>
                  </div>
                  <div class="card">
                    <img src="<?= asset('assets/img/views/paisajeandino.avif') ?>" alt="Mendietako paisaia eta alpakak" title="Andeetako paisaia">
                    <h4>Andeetako paisaia</h4>
                    <p>Gozatu ikuspegi ikusgarriez, mendien, haranen eta historiaz beteriko bideen artean.</p>
                  </div>
              </div>
              <a href="<?= url('/eu/kontaktua') ?>" class="boton" title="Kontaktuetara esteka">Bidaia hau nahi dut</a>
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
          <h2>Estatu Batuak</h2>
        </div>
        <article>
            <!-- hijo 1 -->
            <div>
              <h3>Alaska</h3>
              <p>Ezagutu natura protagonista den helmuga bat. Glaziarrek, basoek, mendiek eta fauna ikusgarriak Alaska abentura ahaztezin bihurtzen dute.</p>
              <span></span>
              <div class="cards">
                  <div class="card">
                    <img src="<?= asset('assets/img/views/fauna.avif') ?>" alt="Ballena saltando atras nieve" title="Alaska">
                    <h4>Fauna basatia</h4>
                    <p>Behatu hartzak, altzeak, arranoak eta baleak beren habitat naturalean.</p>
                  </div>
                  <div class="card">
                    <img src="<?= asset('assets/img/views/alaskab.avif') ?>" alt="Alaskako hiria" title="Alaskako hiria">
                    <h4>Alaskako hiririk handiena</h4>
                    <p>Hiri-bizitza glaziarrekin, basoekin eta aurora borealak ikusteko aukerarekin uztartzen den tokia.</p>
                  </div>
              </div>
              <a href="<?= url('/eu/kontaktua') ?>" class="boton" title="Kontaktuetara esteka">Bidaia hau nahi dut</a>
            </div>
            <!-- hijo 2 -->
            <div>
                <img src="<?= asset('assets/img/views/alaska1.avif') ?>" alt="Alaskako natura-erreserba bateko paisaia" tilte="Kenai">
            </div>
        </article>
      </section>

    </main>


    <?php require app_path('includes/eu/footer.php'); ?>
</body>
</html>

