<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'es')) ?>">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/icons/W.svg') ?>">
    <link rel="canonical" href="<?= url('/kontaktua') ?>">
    <title>Antolatu zure hurrengo bidaia WanderWay-rekin</title>
    <meta name="description" content="Galderarik al duzu edo zure bidaia antolatzeko laguntza behar duzu? Jarri gure taldearekin harremanetan. Pozik lagunduko dizugu.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require app_path('includes/cookielad.php'); ?>
    <?= vite_tags($route['resources'] ?? null) ?>
</head>
<body>
    <?php require app_path('includes/eu/nav.php'); ?>

    <header class="header02">
        <img class="header02__media" src="<?= asset('assets/img/views/flechab.avif') ?>" alt="Gezi-seinale bat duen paisaia" title="Gezi-seinalea">
        <div class="header02__content">
        <h1 class="header02__title">Zure hurrengo bidaiari buruz hitz egin dezagun</h1>
        <p class="header02__text">Kontaiguzu buruan duzun helmuga, eta gure taldeak zure gustuetara, beharretara eta aurrekontura egokitutako esperientzia pertsonalizatua diseinatuko du.</p>
        </div>
    </header>

    <main>

        <section>
            <article class="art10">
                <h2>Zergatik aukeratu WanderWay?</h2>
                <p>Bidaiatzea helmuga batera iristea baino askoz gehiago da; xehetasun guztiak zainduta daudela jakinda, prozesu osoaz lasai gozatzea da. WanderWayn hurbileko, pertsonalizatutako eta konfiantzazko zerbitzua eskaintzeko lan egiten dugu, zurekin bidaiaren aurretik, bitartean eta ondoren egonez.</p>
                <div class="matrix-items">
                    <div class="ficha">
                        <img src="<?= asset('assets/img/icons/earth-americas-solid-full.svg') ?>" alt="Ikonoa" title="Mundua">
                        <h3 class="sub-header">Bidaia pertsonalizatuak</h3>
                        <p>Zure interesetara, aurrekontura eta bidaiatzeko modura egokitutako ibilbideak sortzen ditugu.</p>
                    </div>
                    <div class="ficha">
                        <img src="<?= asset('assets/img/icons/handshake-solid-full.svg') ?>" alt="Ikonoa" title="Elkartutako eskuak">
                        <h3 class="sub-header">Hurbileko arreta</h3>
                        <p>Aholkularitza pertsonalizatua eskaintzen dizugu, zuretzat aukerarik onena hautatzen laguntzeko.</p>
                    </div>
                    <div class="ficha">
                        <img src="<?= asset('assets/img/icons/plane-solid-full.svg') ?>" alt="Ikonoa" title="Hegazkina">
                        <h3 class="sub-header">Antolaketa osoa</h3>
                        <p>Ostatuaz, garraioaz eta jarduerez arduratzen gara, zuk ezertaz kezkatu behar ez izateko.</p>
                    </div>
                    <div class="ficha">
                        <img src="<?= asset('assets/img/icons/compass-regular-full.svg') ?>" alt="Ikonoa" title="Iparorratza">
                        <h3 class="sub-header">Hautatutako helmugak</h3>
                        <p>Helmuga bakoitza arretaz aukeratzen dugu, benetako eta ahaztezinezko esperientziak eskaintzeko.</p>
                    </div>
                    <div class="ficha">
                        <img src="<?= asset('assets/img/icons/comment-regular-full.svg') ?>" alt="Ikonoa" title="Bokata">
                        <h3 class="sub-header">Aholkularitza aditua</h3>
                        <p>Gure taldea zure ondoan izango duzu une oro, bidaiaren aurretik eta bitartean sor daitekeen edozein zalantza argitzeko.</p>
                    </div>
                    <div class="ficha">
                        <img src="<?= asset('assets/img/icons/star.svg') ?>" alt="Ikonoa" title="Izarra">
                        <h3 class="sub-header">Kalitatea eta konfiantza</h3>
                        <p>Esperientzia segurua, erosoa eta oroitzapen onez betea izan dezazun lan egiten dugu.</p>
                    </div>
                </div>
            </article>
        </section>

        <section>
            <article class="artForm02">          
                <h2>Hitz egin dezagun</h2>
                <div>
                    <div class="contenedor-form">
                    <img src="<?= asset('assets/img/icons/mail-solid.svg') ?>" alt="Ikonoa" title="Buruz">
                                    

                    <!-- MODAL QUE SALE CUANDO SE ENVÍA EL FORM CON ÉXITO -->
                    <div id="modal_envio">
                        <!-- nuestro modal con html y css -->
                        <h3 id="h3_modal_envio">Mezua bidali da</h3>
                        <p id="p_modal_envio">Eskerrik asko gurekin harremanetan jartzeagatik. Zure mezua behar bezala jaso dugu, eta ahalik eta lasterren erantzungo dizugu.</p>
                        <div class="boton" id="boton_modal_envio">Beste kontsulta bat idatzi</div>
                    </div>

                    <form id="idForAjax" action="<?= e(app_url('/app/artForm02')) ?>" method="post">
                        
                        <p class="error" id="errorForm02"></p>

                        <!-- nombre -->
                        <label for="nombreAjax">Izena *</label>
                        <input type="text" id="nombreAjax" name="nombre" placeholder="Idatzi hemen zure izena *">

                        <!-- teléfono -->
                        <label for="telefonoAjax">Telefonoa *</label>
                        <input type="tel" id="telefonoAjax" name="telefono" placeholder="Idatzi hemen zure telefonoa *">

                        <!-- Correo -->
                        <label for="emailAjax">Posta elektronikoa *</label>
                        <input type="email" id="emailAjax" name="email" placeholder="Idatzi hemen zure posta elektronikoa">

                        <!-- Mensaje -->
                        <label for="mensajeAjax">Zure mezua idatzi</label>
                        <textarea name="mensaje" id="mensajeAjax" placeholder="Idatzi hemen zure mezua "></textarea>

                        <!-- términos -->
                        <div class="horizontal">
                        <label for="terminosAjax">Pribatutasun-politika eta erabilera-baldintzak onartu</label>
                        <input type="checkbox" name="terminos" id="terminosAjax">
                        </div>
                        

                        <!-- captcha -->
                        <label for="respuesta">Ebatzi</label>
                        <div class="horizontal">
                        <span id="num1ajax"></span>
                        <span id="operadorajax"></span>
                        <span id="num2ajax"></span>
                        <input type="text" name="respUser" id="respuestaajax" placeholder="Emaitza" autocomplete="off">
                        <input type="hidden" name="respSystem" id="respSystemajax" value="">
                        </div>

                        <input type="hidden" name="url" value="<?= e($url) ?>">
                        <input type="hidden" name="lang" value="<?= e($lang) ?>">

                        <input type="submit" class="boton" value="Bidali" id="botonEnviarAjax">
                    </form>
                    
                    <div class="moduloLoader01" id="moduloLoader01">
                        <!-- <svg version="1.1" id="L2" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                        viewBox="0 0 100 100" enable-background="new 0 0 100 100" xml:space="preserve">
                        <circle fill="none" stroke="#000000" stroke-width="4" stroke-miterlimit="10" cx="50" cy="50" r="48"/>
                        <line fill="none" stroke-linecap="round" stroke="#000000" stroke-width="4" stroke-miterlimit="10" x1="50" y1="50" x2="85" y2="50.5">
                            <animateTransform 
                                attributeName="transform" 
                                dur="2s"
                                type="rotate"
                                from="0 50 50"
                                to="360 50 50"
                                repeatCount="indefinite" />
                        </line>
                        <line fill="none" stroke-linecap="round" stroke="#000000" stroke-width="4" stroke-miterlimit="10" x1="50" y1="50" x2="49.5" y2="74">
                            <animateTransform 
                                attributeName="transform" 
                                dur="15s"
                                type="rotate"
                                from="0 50 50"
                                to="360 50 50"
                                repeatCount="indefinite" />
                        </line>
                        </svg> -->
                        <svg version="1.1" id="L7" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                            viewBox="0 0 100 100" enable-background="new 0 0 100 100" xml:space="preserve">
                        <path fill="#000000" d="M31.6,3.5C5.9,13.6-6.6,42.7,3.5,68.4c10.1,25.7,39.2,38.3,64.9,28.1l-3.1-7.9c-21.3,8.4-45.4-2-53.8-23.3
                            c-8.4-21.3,2-45.4,23.3-53.8L31.6,3.5z">
                                <animateTransform 
                                attributeName="transform" 
                                attributeType="XML" 
                                type="rotate"
                                dur="2s" 
                                from="0 50 50"
                                to="360 50 50" 
                                repeatCount="indefinite" />
                            </path>
                        <path fill="#000000" d="M42.3,39.6c5.7-4.3,13.9-3.1,18.1,2.7c4.3,5.7,3.1,13.9-2.7,18.1l4.1,5.5c8.8-6.5,10.6-19,4.1-27.7
                            c-6.5-8.8-19-10.6-27.7-4.1L42.3,39.6z">
                                <animateTransform 
                                attributeName="transform" 
                                attributeType="XML" 
                                type="rotate"
                                dur="1s" 
                                from="0 50 50"
                                to="-360 50 50" 
                                repeatCount="indefinite" />
                            </path>
                        <path fill="#000000" d="M82,35.7C74.1,18,53.4,10.1,35.7,18S10.1,46.6,18,64.3l7.6-3.4c-6-13.5,0-29.3,13.5-35.3s29.3,0,35.3,13.5
                            L82,35.7z">
                                <animateTransform 
                                attributeName="transform" 
                                attributeType="XML" 
                                type="rotate"
                                dur="2s" 
                                from="0 50 50"
                                to="360 50 50" 
                                repeatCount="indefinite" />
                            </path>
                        </svg>
                    </div>

                    </div>
                    <div class="contenedor-info">
                    <ul>
                        <li>
                        <a href="mailto:erikadsan@gmail.com" target="_blank">
                            <img src="<?= asset('assets/img/icons/mail-solid.svg') ?>" alt="Ikonoa" title="Sobre">
                            <span>erikadsan@gmail.com</span>
                        </a>
                        </li>
                        <li>
                        <a href="https://wa.me/637192304" target="_blank">
                            <img src="<?= asset('assets/img/icons/wa.svg') ?>" alt="Ikonoa" title="Whatsup">
                            <span>637 19 23 04</span>
                        </a>
                        </li>
                        <li>
                        <a href="https://maps.app.goo.gl/qMsH5CktiqA9C5pQ8" target="_blank">
                            <img src="<?= asset('assets/img/icons/map-pin-solid.svg') ?>" alt="Ikonoa" title="Ubicacion">
                            <span>20100 Errenteria, Gipuzkoa</span>
                        </a>
                        </li>
                    </ul>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d27730.680420481396!2d-1.89994795!3d43.3121062!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd51a8a8760df4ff%3A0xa183ca8bf4ada3b8!2s20100%20Errenteria%2C%20Guip%C3%BAzcoa!5e1!3m2!1ses!2ses!4v1784715250762!5m2!1ses!2ses" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                </div>
            </article>
        </section>
    
    </main>
        
    <?php require app_path('includes/eu/footer.php'); ?>
</body>
</html>


