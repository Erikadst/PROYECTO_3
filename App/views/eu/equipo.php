<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/icons/W.svg') ?>">
    <link rel="canonical" href="<?= url('/gure-taldea') ?>">
    <title>WanderWay - Ezagutu gure bidaiari-taldea</title>
    <meta name="description" content="Ezagutu bidaia bakoitza posible egiten duen taldea. Ezagutu bidaiatzeko dugun grina, gure esperientzia eta esperientzia paregabeak bizitzen laguntzeko dugun konpromisoa.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require app_path('includes/cookielad.php'); ?>
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>
    <?php require app_path('includes/eu/nav.php'); ?>

    <header class="header02">
        <img class="header02__media" src="<?= asset('assets/img/views/equipo.avif') ?>" alt="Basamortuko kanpin-denda baten barrutik ikusitako irudia; atzealdean, bizkarrez dagoen gizon bat." title="Desierto">
        <div class="header02__content">
        <h1 class="header02__title">Ezagutu gaitzazu</h1>
        <p class="header02__text">Ezagutu nortzuk garen eta zergatik egiten zaigun hain atsegin pertsona bakoitzarentzat pentsatutako bidaia paregabeak sortzea.</p>
        </div>
    </header>
    
    <main>
        <section>
            <article class="art03">
                <h2>Gure historia</h2>
                <p>WanderWay helburu oso argi batekin sortu zen: bidaia bakoitza ahaztezina den esperientzia bihurtzea. Bidaiatzeko grina zuen lagun talde txiki baten ilusio gisa hasi zena, gaur egun bezero bakoitzaren beharretara egokitutako ihesaldiak eta abentura handiak diseinatzen dituen agentzia espezializatua da.</p> <p>Gure ustez, bidaiatzea helmuga bat bisitatzea baino askoz gehiago da. Kultura berriak ezagutzea, oroitzapenak sortzea eta betiko gogoan geratzen diren uneak bizitzea da. Horregatik, xehetasun guztiak zaintzen ditugu, zuk bideaz gozatu besterik egin ez dezazun.</p>
                <img src="<?= asset('assets/img/views/historia.avif') ?>" alt="Italiako antzinako eraikuntzak" title="Antzinako hiria">
            </article>
        </section>

        <section>
            <article class="art05">
              <h2>Pasio bat partekatzen dugu: <span>BIDAIATZEA</span></h2> <p>Guretzat, bidaiatzea mundua ezagutzea, ikastea eta harekin konektatzea da. Helmuga bakoitzak kontatzeko istorio bat du, eta bidaiari bakoitzak esperientzia desberdin bat bizi du.</p> <p>Gure taldeak zuzenean ezagutzen ditu gomendatzen ditugun leku asko; horri esker, aholku pertsonalizatuak eskaini eta zure gustuetara, aurrekontura eta bidaiatzeko modura hobekien egokitzen den bidaia aurkitzen lagun zaitzakegu.</p> <p>Ez ditugu bidaiak saltzen; bizitza osoan gogoratuko dituzun esperientziak sortzen ditugu.</p>
              <a href="<?= url('/es/destinos') ?>" class="boton" title="Esteka helmugetara">Helmugak</a>
          </article>
        </section>

        <section>
            <article class="art04">
              <h2>Taldea</h2>
              <span class="ralla"></span>
              <div class="contenedor-fichas">
                  <div class="ficha">
                      <h3>Emma Carter</h3>
                      <img src="<?= asset('assets/img/views/emma.avif') ?>" alt="Emma bidaiatzen" title="Emma bidaiatzen">                        
                      <p>Bidaia-diseinatzailea · Bidaiari bakoitzarentzat ibilbide pertsonalizatuak sortzen eta esperientzia paregabeak aurkitzen aditua.</p>
                      <span class="ralla"></span>
                  </div>

                  <div class="ficha">
                      <h3>Lucas Moreau</h3>
                      <img src="<?= asset('assets/img/views/lucas.avif') ?>" alt="Lucas mochilarekin" title="Lucas motxilarekin">                        
                      <p>Helmugetan aditua · Leku berriak ezagutzeko grina duen pertsona; zure bidaiatzeko moduarekin hobekien bat datorren helmuga aurkitzen lagunduko dizu.</p>
                      <span class="ralla"></span>
                  </div>

                  <div class="ficha">
                      <h3>Mia Rossi</h3>
                      <img src="<?= asset('assets/img/views/mia.avif') ?>" alt="Mia Dubai-en" title="Mia Dubai-en">                        
                      <p>Bidaia-koordinatzailea · Zure abenturaren xehetasun guztiak antolatzen ditu, ostatuetatik hasi eta jardueretaraino, kezkarik gabe goza dezazun.</p>
                      <span class="ralla"></span>
                  </div>

                  <div class="ficha">
                      <h3>Noah Andersen</h4>
                      <img src="<?= asset('assets/img/views/noah.avif') ?>" alt="Noah perfilez" title="Noah perfilez">                        
                      <p>Bidaiariarentzako arreta · Zurekin batera egongo da bidaia aurretik, bidaian zehar eta ondoren, edozein zalantza argituz eta zerbitzu hurbil eta pertsonalizatua eskainiz.</p>
                      <span class="ralla"></span>
                  </div>
              </div>
          </article>
        </section>

        <section>
            <article class="art01">
              <img src="<?= asset('assets/img/views/pasaporte.avif') ?>" alt="Pasaporte irekia" title="Pasaportea">
              <div>
                  <h2>Prestatu zure hurrengo bidaia</h2>
                  <p>Abentura bakoitza elkarrizketa batekin hasten da. Konta iezaguzu zein den zure ametsetako helmuga, eta gure taldeak zuretzako proposamen pertsonalizatua diseinatuko du, zure lehentasunetara egokitutako bidaia paregabeaz goza dezazun, antolaketaz kezkatu beharrik gabe.</p>
                  <a href="<?= url('/es/contacto') ?>" class="boton" title="Esteka Kontaktuetara">Harremanetan jarri</a>
              </div>
          </article>
        </section>
      
    </main>
    <?php require app_path('includes/eu/footer.php'); ?>
</body>
</html>
