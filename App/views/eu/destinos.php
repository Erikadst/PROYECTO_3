<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/icons/W.svg')?>">
    <link rel="canonical" href="<?= url('/helmugak') ?>">
    <title>WanderWay - Ezagutu mundua gurekin</title>
    <meta name="description" content="Ezagutu bidaia-helmugarik onenak gida, gomendio eta aholkuekin. Aurkitu inspirazioa zure hurrengo oporrak eta ihesaldiak antolatzeko.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require app_path('includes/cookielad.php'); ?>
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>
    <?php require app_path('includes/eu/nav.php'); ?>

    <header class="header01">
      <img class="header01__media" src="<?= asset('assets/img/views/destinos.avif') ?>" alt="Mendiak eta globo aerostatikoak dituen paisaia" title="Capadocia">
      <div class="header01__content">
        <h1>Ezagutu helmuga paregabeak</h1>
        <p class="header01__text">Hiriak, hondartzak, mendiak, xarma berezia duten herriak eta txoko paregabeak. Aurkitu inspirazioa esperientzia ahaztezin bat antolatzeko.</p>
      </div>
    </header>

    <main>

      <section>
        <article class="art02-bis">
            <div class="textos">
                <h2>Europa</h2>
                <p>Europak historia, kultura eta natura uztartzen ditu kontinente berean. Ondarez betetako hirietan paseatu, xarma berezia duten herriak ezagutu, mendikate ikusgarriak zeharkatu eta Mediterraneoak bustitako kostaldeetan atseden hartu. Abentura, gastronomia eta tradizioa uztartu nahi dituztenentzako helmuga ezin hobea.</p>
                <a href="<?= url('/eu/helmugak/europa') ?>" class="boton" title="Europako helmugetara estekara">Europa</a>
            </div>

            <div class="imagenes">
                <a href="<?= route_url('/eu/helmugak/europa') ?>" title="Europara esteka">
                    <img src="<?= asset('assets/img/views/laponiab.avif') ?>" alt="Elurrez estalitako txabola" title="Laponia">
                    <h3>Laponia</h3>
                </a>
                <a href="<?= route_url('/eu/helmugak/europa') ?>" title="Europara esteka">
                    <img src="<?= asset('assets/img/views/dolomitasa.avif') ?>" alt="Mendiak" title="Dolomitak">
                    <h3>Dolomitak</h3>
                </a>
                <a href="<?= route_url('/eu/helmugak/europa') ?>" title="Europara esteka">
                    <img src="<?= asset('assets/img/views/santorini.avif') ?>" alt="Etxe txuria lehio urdinekin" title="Santorini">
                    <h3>Santorini</h3>
                </a>
            </div>
        </article>

        <article class="art02-bis">
          <div class="textos">
              <h2>Amerika</h2>
              <p>Glaziarretatik eta mendietatik oihan tropikaletara eta antzinako zibilizazioetaraino, Amerikak paisaia eta esperientzia aniztasun ikaragarria eskaintzen du. Natura, kultura eta abentura bidaia berean uztartu nahi dituztenentzako kontinente ezin hobea da.</p>
              <a href="<?= url('/eu/helmugak/amerika') ?>" class="boton" title="Amerikara esteka">Amerika</a>
          </div>

          <div class="imagenes">
              <a href="<?= route_url('/eu/helmugak/amerika') ?>" title="Amerikara esteka">
                  <img src="<?= asset('assets/img/views/patagonia.avif') ?>" alt="Mendiak" title="Patagonia">
                  <h3>Patagonia</h3>
              </a>
              <a href="<?= route_url('/eu/helmugak/amerika') ?>" title="Amerikara esteka">
                  <img src="<?= asset('assets/img/views/machupicchu.avif') ?>" alt="Aintzinako hiria mendiaren magalean" title="Machu Picchu">
                  <h3>Machu Picchu</h3>
              </a>
              <a href="<?= route_url('/eu/helmugak/amerika') ?>" title="Amerikara esteka">
                  <img src="<?= asset('assets/img/views/alaska.avif') ?>" alt="Bi pertsona dituen aintzira, atzealdean mendiak dituela" title="Alaska">
                  <h3>Alaska</h3>
              </a>
          </div>
        </article>

        <article class="art02-bis">
          <div class="textos">
              <h2>Asia</h2>
              <p>Asiak harritu egiten du bere kultura aberastasunagatik, paisaia paregabeengatik eta milaka urteko tradizioengatik. Tenpluek, basamortuek, mendiek eta bizitzaz beteriko hiriek kontinente hau edozein bidaiarirentzako helmuga liluragarri bihurtzen dute.</p>
              <a href="<?= url('/eu/helmugak') ?>" class="boton" title="Asiara esteka">Asia</a>
          </div>

          <div class="imagenes">
              <a href="<?= route_url('/eu/helmugak') ?>" title="Asiara esteka">
                  <img src="<?= asset('assets/img/views/maldicas.avif') ?>" alt="Itsasoaren gainean dagoen etxola" title="Maldibak">
                  <h3>Maldibak</h3>
              </a>
              <a href="<?= route_url('/eu/helmugak') ?>" title="Asiara esteka">
                  <img src="<?= asset('assets/img/views/petra.webp') ?>" alt="Harrian dagoen tenplua" title="Petra">
                  <h3>Petra</h3>
              </a>
              <a href="<?= route_url('/eu/helmugak') ?>" title="Asiara esteka">
                  <img src="<?= asset('assets/img/views/capadocia.avif') ?>" alt="Kobazuloan dagoen emakume bat" title="Capadocia">
                  <h3>Capadocia</h3>
              </a>
          </div>
        </article>

        <article class="art02-bis">
          <div class="textos">
              <h2>Afrika</h2>
              <p>Afrika kontrastez beteriko kontinentea da; natura basatiak, amaierarik gabeko basamortuek eta antzinako kulturek esperientzia ahaztezinak sortzen dituzte. Safarietatik ur-jauzi ikusgarrietara eta mendietara, bidaia bakoitzak ingurunearekin lotura paregabea eskaintzen du.</p>
              <a href="<?= url('/eu/helmugak') ?>" class="boton" title="Afrikara esteka">Afrika</a>
          </div>

          <div class="imagenes">
              <a href="<?= route_url('/eu/helmugak') ?>" title="Afrikara esteka">
                  <img src="<?= asset('assets/img/views/vicotirafalls.avif') ?>" alt="Ur-jauziak" title="Biktoria Ur-jauziak">
                  <h3>Biktoria Ur-jauziak</h3>
              </a>
              <a href="<?= route_url('/eu/helmugak') ?>" title="Afrikara esteka">
                  <img src="<?= asset('assets/img/views/sahara.avif') ?>" alt="Ura, palmondoak eta etxeak dituen basamortua" title="Sahara">
                  <h3>Saharako basamortua</h3>
              </a>
              <a href="<?= route_url('/eu/helmugak') ?>" title="Afrikara esteka">
                  <img src="<?= asset('assets/img/views/mt-kilimanjaro.avif') ?>" alt="Bi jirafa atzean mendiekin" title="Kilimanjaro">
                  <h3>Kilimanjaro Mendia</h3>
              </a>
          </div>
        </article>

        <article class="art02-bis">
          <div class="textos">
              <h2>Pazifikoa</h2>
              <p>Pazifikoak uharte paradisiakoak, koralezko arrezifeak eta edertasun apartako paisaia bolkanikoak ezagutzera gonbidatzen du. Atseden hartu, aire zabaleko jarduerak egin edo ur gardeneko hondartzez gozatu nahi dutenentzako helmuga ezin hobea da.</p>
              <a href="<?= url('/eu/helmugak') ?>" class="boton" title="Pazifikora esteka">Pazifikoa</a>
          </div>

          <div class="imagenes">
              <a href="<?= route_url('/eu/helmugak') ?>" title="Pazifikora esteka">
                  <img src="<?= asset('assets/img/views/nuevazelanda.avif') ?>" alt="Aintzira mendiekin atzean" title="Zelanda Berria">
                  <h3>Zelanda Berria</h3>
              </a>
              <a href="<?= route_url('/eu/helmugak') ?>" title="Pazifikora asteka">
                  <img src="<?= asset('assets/img/views/australia.avif') ?>" alt="Bi kanguro hondartzan" title="Kangurua">
                  <h3>Australia</h3>
              </a>
              <a href="<?= route_url('/eu/helmugak') ?>" title="Pazifikora esteka">
                  <img src="<?= asset('assets/img/views/polinesia.avif') ?>" alt="Hamaka bat atzean etxolak eta mediekin" title="polinesia">
                  <h3>Polinesia Frantzesa</h3>
              </a>
          </div>
        </article>
      </section>

    </main>


    <?php require app_path('includes/eu/footer.php'); ?>
</body>
</html>


