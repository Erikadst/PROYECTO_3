<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/icons/W.svg') ?>">
    <link rel="canonical" href="<?= url('/') ?>">
    <title>WanderWay-Neurrira egindako bidaiak eta esperientzia ahaztezinak</title>
    <meta name="description" content="WanderWay bidaia-agentzia. Neurrira egindako bidaietan, oporretan eta ihesaldietan adituak. Espainiatik bidaiatzeko eskaintzarik onenak.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require app_path('includes/cookielad.php'); ?>
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>

    <?php require app_path('includes/eu/nav.php'); ?>

    <header class="header01">
      <img class="header01__media" src="<?= asset('assets/img/views/hero1b.avif') ?>" alt="Palmerak" title="Bi palmera">
      <div class="header01__content">
        <h1>WanderWay</h1>
        <p class="header01__text">Zure hurrengo abentura hemen hasten da.</p>
        <a href="<?= url('/eu/helmugak') ?>" class="boton" title="Helmugetara esteka">Helmugak ikusi</a>
      </div>
    </header>

    <main>

        <section>
          <article class="art05">
                <h2>Zuretzat diseinatutako bidaiak</h2>
                <p>WanderWay-n uste dugu bidaia bakoitzak hura bizi duen pertsona bezain berezia izan behar duela.</p>
                <p>Esperientzia pertsonalizatuak diseinatzen ditugu, zuk gozatzen bakarrik arduratu zaitezen. Guk xehetasun guztiak zaintzen ditugu, plangintzatik hasi eta etxera itzuli arte.</p>
          </article>            
        </section>

        <section id="showroom-recursos">
            <h2 class="moduloNikoH2">Gure helmugak ezagutu</h2>
        </section>

        <section>
        <!-- DESTINOS -->
            
            <article class="art16">
                <div>
                    <h3>Europa</h3>
                    <p>Ezagutu mendeetako historia duten hiriak, xarma berezia duten herriak eta munduko paisaia ikusgarrienetako batzuk. Elurrez estalitako mendietatik Mediterraneoak bustitako uharteetaraino, Europak esperientziak eskaintzen dizkie bidaiari mota guztiei.</p>
                    <a href="<?= url('/eu/helmugak/europa') ?>" class="boton" title="Europako helmugetara esteka">Europa ezagutu</a>
                </div>
                <div>
                    <img src="<?= asset('assets/img/views/europpa.avif') ?>" alt="Saint Michel Mendia"  title="Mendia">
                </div>
            </article>

            <article class="art16 invert">
                <div>
                    <h3>Amerika</h3>
                    <p>Bizi naturaren handitasuna eta kontrastez beteriko kontinente baten kultura-aberastasuna. Glaziarrak, oihanak, mendiak eta hiri biziak zure zain daude bazter guztietan.</p>
                    <a href="<?= url('/eu/helmugak/amerika') ?>" class="boton" title="Amerikako helmugetara esteka">Amerika ezagutu</a>
                </div>
                <div>
                    <img src="<?= asset('assets/img/views/americab.avif') ?>" alt="Victoria Ur-jauzia" title="Ur-jauzia">
                </div>
            </article>

            <article class="art16">
                <div>
                    <h3>Asia</h3>
                    <p>Ezagutu milaka urteko tenpluak, paisaia paregabeak eta tradizio liluragarriak. Kultura, gastronomia eta abentura bat egiten duten kontinentea da, ahaztezinak izango diren bidaiak sortzeko.</p>
                    <a href="<?= url('/es/destinos') ?>" class="boton" title="Asiako helmugetara esteka">Asia ezagutu</a>
                </div>
            <div>
                <img src="<?= asset('assets/img/views/asia.avif') ?>" alt="Asiako templu txuria" title="Templua">
            </div>
            
            </article>

            <article class="art16 invert">
                <div>
                    <h3>Afrika</h3>
                    <p>Murgildu natura basatiaren magian, amaierarik gabeko basamortuetan eta parekorik gabeko kultura-aniztasunean. Afrikak betiko aztarna uzten duten abenturak eskaintzen ditu.</p>
                    <a href="<?= url('/eu/helmugak') ?>" class="boton" title="Afrikako helmugetara esteka">Afrika ezagutu</a>
                </div>
                <div>
                <img src="<?= asset('assets/img/views/africa.avif') ?>" alt="Afrikako hondartza" title="Hondartza">
            </div>
            </article>

            <article class="art16">
                <div>
                    <h3>Pazifikoa</h3>
                    <p>Ur gardeneko uharteek, sumendiek, koralezko arrezifeek eta natura apartak Pazifikoa helmuga ezin hobea bihurtzen dute atseden hartu eta esperientzia paregabeak bizi nahi dituztenentzat.</p>
                    <a href="<?= url('/eu/helmugak') ?>" class="boton" title="Pazifikoko helmugetara esteka">Pazifikoa ezagutu</a>
                </div>
                <div>
                    <img src="<?= asset('assets/img/views/pacifico.avif') ?>" alt="Sidney" title="Hiria">
                </div>     
            </article>
        </section>
        
        <section>
            <h2>Inspirazioa behar duzu?</h2>
            <article class="art11">
                <div>
                    <img src="<?= asset('assets/img/views/aurora_grid.avif') ?>" alt="Laponiako Iparraldeko argiak" title="Iparraldeko argiak">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/brazil_grid.avif') ?>" alt="Brasileko hondartza" title="Hondartza">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/canada_grid.avif') ?>" alt="Mendiz inguratutako Kanadako aintzira" title="Aintzira">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/italia_grid.avif') ?>" alt="Koliseoa" title="Koliseoa">
                </div> 

                <div>
                    <img src="<?= asset('assets/img/views/italia_grid1.avif') ?>" alt="Itsaslabarrean dagoen hiria" title="Italia">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/sanfrancisco_grid.avif') ?>" alt="Lainoz inguratutako San Frantziskoko zubia" title="Zubia">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/shangai_grid.avif') ?>" alt="Shangaiko hiria" title="Hiria">
                </div>

                <div>
                    <img src="<?= asset('assets/img/views/slovenia_grid.avif') ?>" alt="Erdian uharte bat duen Esloveniako aintzira" title="Aintzira">
                </div>
            </article>
        </section>

        <section>
        <!-- SERVICIOS -->
            <article>
                <div class="modulePersonal01">
                    <div>
                        <h3 data-lang>Bidaia pertsonalizatuak</h3>
                        <img src="<?= asset('assets/img/icons/pen-to-square-regular-full.svg') ?>" alt="Ikonoa" title="Orria eta arkatza">
                    </div>
                    <div>
                        <h3>Preziorik onena</h3>
                        <img src="<?= asset('assets/img/icons/euro-sign-solid-full.svg') ?>" alt="Ikonoa" title="Euroaren sinboloa">
                    </div>
                    <div>
                        <h3>Lasaitasunez bidaiatu</h3>
                        <img src="<?= asset('assets/img/icons/shield-solid-full.svg') ?>" alt="Ikonoa" title="Armarria">
                    </div>
                    <div>
                        <h3>40 helmuga baino gehiago</h3>
                        <img src="<?= asset('assets/img/icons/earth-europe-solid-full.svg') ?>" alt="Ikonoa" title="Mundua">
                    </div>
                </div>
            </article>
        </section>
        
        <section> 
        <!-- PORQUE ELEJIRNOS -->
            <article class="art06">
              <div>
                  <h2>Zure bidaia prestatzen dugu</h2>
                  <p>Kontaiguzu nolakoa izatea nahi duzun zure hurrengo abentura, eta gainerako guztiaz gu arduratuko gara. Zuretzat neurrira egindako ibilbideak diseinatzen ditugu, ostatu onenak aukeratzen ditugu eta xehetasun guztiak antolatzen ditugu, zure gustu, behar eta aurrekontura egokitutako bidaiaz gozatu dezazun.</p>
                  <a href="<?= url('/eu/kontaktua') ?>" title="Esteka Kontaktuetara" class="boton">Hitzegin dezagun</a>
              </div>     
            </article>
        </section>

    </main>
   
    <?php require app_path('includes/eu/footer.php'); ?>
  </body>
</html>
