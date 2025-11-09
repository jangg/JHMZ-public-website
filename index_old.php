<?php

require_once ('config.php');
include_once ('class/c_newsitem_coll.php');
/****
** haal de 3 meest recente nieuwsberichten op
*****/

$arr1 = array (array (0 => 'pubind_extern', 1 => 'j'));
$arr2 = array (array (0 => 'datetime_pub_extern', 1 => 'DESC'));

$newsitemColl = new Newsitem_coll($arr1, $arr2, 3);

$newsitemHTML = '';
foreach ($newsitemColl->newsitemColl as $newsitem) {
  $datum = new DateTimeImmutable($newsitem->datetime_pub_extern);
  $newsitemHTML .= '
  <div class="newsitem col-lg-4 col-md-6 mb-2 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
    <div class="message-box p-2 p-lg-4 rounded">
      <div class="bg-jhmzblue pt-2 pb-1 mb-1 text-center">
        <h6 class="text-light">' . $newsitem->subtitel . '</h6>
      </div>';   
  if ($newsitem->picfile != '' && file_exists('newsimages/' . $newsitem->picfile))
      $newsitemHTML .= '<img src="newsimages/' . $newsitem->picfile . '" class="img-fluid"/>';
  $newsitemHTML .= '
      <h4 class="mt-3 text-dark"><a href="">' . $newsitem->titel  . '</a></h4>
      <h6>' . strftime('%A %e %B %Y', $datum->getTimestamp()) . '</h6><hr/>
      <newstext class="text-left pt-2">' . Tools::getShortPost($newsitem->tekst_kort, 50) . '</newstext>';
  if ($newsitem->tekst_knop != '' && $newsitem->link_knop != '')
    // $newsitemHTML .= '<div class="d-flex"><a href="' . $newsitem->link_knop . '" class="btn-get-started scrollto mx-2" style="width: 150px;  border-radius: 5px;">' . $newsitem->tekst_knop . '</a></div>';
  $newsitemHTML .= '
      <br/><hr/><a href="' . $newsitem->link_knop . '" class="btn-get-started scrollto mx-0" style="width: 250px;  border-radius: 5px;">' . $newsitem->tekst_knop . '</a>';
  $newsitemHTML .= '
    </div>
  </div>';
}

?>
<!DOCTYPE html>
<html lang="nl">

<head>
  <?php include_once ('includes/head.inc'); ?>
  <!-- cookiealert styles -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/Wruczek/Bootstrap-Cookie-Alert@gh-pages/cookiealert.css">
  
</head>
 
<body>
  <?php include_once ('includes/header.inc'); ?> 
  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center">
    <div id="overlay"></div>
    <div class="container" data-aos="zoom-out" data-aos-delay="100" style="z-index: 3;">
      <h1 class="col-lg-12 d-none d-lg-block" style="font-size: 4em;">Welkom bij <span>JobHulpMaatje Zoetermeer</span></h1>
      <h1 class="col-lg-12 d-lg-none" style="font-size: 2em;">Welkom bij <span>JobHulpMaatje Zoetermeer</span></h1>
      <h2 class="my-5">Als je op zoek bent naar werk en je kunt wat hulp gebruiken</h2>
      <div class="d-flex">
        <a href="#about" class="btn-get-started scrollto mx-2" style="width: 150px;  border-radius: 5px;">Begin hier</a>
        <a href="#news" class="btn-read-news border border-white scrollto text-white" style="width: 150px;  border-radius: 5px;"><i class="bi bi-newspaper"></i></i><span>  Nieuws</span></a>
      </div>
    </div>
  </section><!-- End Hero -->

  <main id="main" style="background-color: #48bbb0;">
    <!-- <main id="main"> -->

    <!-- ======= Featured news Section ======= -->
    <section id="featured-news" class="featured-news">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h2>Wat we doen</h2>
          <h3>De <span> 3 pijlers</span> waarop JobHulpMaatje is gefundeerd</h3>
          <p>Heb je je baan verloren of zit je niet op je plek? En vind je het fijn als iemand met je meedenkt?
            JobHulpMaatje biedt hulp op verschillende manieren.
          </p>
        </div>

        <div class="row">
          <!-- <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
            <div class="icon-box" data-aos="fade-up" data-aos-delay="100">
              <div class="icon"><i class="fas fa-hands-helping"></i></i></div>
              <h4 class="title"><a href="">Werken aan werk</a></h4>
              <p class="description">Heb je je baan verloren of zit je niet op je plek? En vind je het fijn als iemand met je meedenkt?
                Met JobHulpMaatje kom je verder!</p>
            </div>
          </div> -->

          <div class="col-lg-4 d-flex align-items-stretch mb-5 mb-lg-0">
            <div class="icon-box" data-aos="fade-up" data-aos-delay="200">
              <div class="icon"><i class="fas fa-user-friends"></i></i></div>
              <h4 class="title"><a href="">Persoonlijke begeleiding</a></h4>
              <p class="description">Een JobHulpMaatje staat je bij waar nodig op je zoektocht naar passend werk.
                Soms heel praktisch, soms ook coachend.</p>
            </div>
          </div>

          <div class="col-lg-4 d-flex align-items-stretch mb-5 mb-lg-0">
            <div class="icon-box" data-aos="fade-up" data-aos-delay="300">
              <div class="icon"><i class="fas fa-share-alt"></i></div>
              <h4 class="title"><a href="">Netwerken</a></h4>
              <p class="description">Met hulp van de mensen om je heen is het vinden van werk vaak makkelijker.
                Hoe meer mensen je kent, des te meer kans op werk. JobHulpMaatje helpt mee met verbinden.</p>
            </div>
          </div>

          <div class="col-lg-4 d-flex align-items-stretch mb-5 mb-lg-0">
            <div class="icon-box" data-aos="fade-up" data-aos-delay="400">
              <!-- <div class="icon"><i class="bx bx-world"></i></div> -->
              <div class="icon"></i><i class="fas fa-users"></i></div>
              <h4 class="title"><a href="">Trainingen</a></h4>
              <p class="description">Wij bieden meerdaagse trainingen om je meer en beter gereedschap aan te reiken om
                goed voorbereid op zoek naar werk te gaan. In zgn. jobgroups leer je jezelf en mede-deelnemers beter kennen.
              </p>
            </div>
          </div>

        </div>

      </div>
    </section><!-- End Featured news Section -->

    <!-- ======= About Section ======= -->
    <section id="about" class="about section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Over ons</h2>
          <h3>Kom meer <span>over ons</span> te weten</h3>
          <p>Het verliezen van werk is heftig. Het kan bijvoorbeeld zorgen voor het verlies van inkomen, zelfvertrouwen, status, sociale contacten of zingeving.
            In zo’n situatie kan het van grote meerwaarde zijn om iemand naast je te hebben staan, die motiveert, aanmoedigt en ondersteunt: een maatje.
          </p>
        </div>

        <div class="row">
          <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
            <img src="assets/img/imgwp/home_bericht-aandeslagmetgroep2.jpg" class="img-fluid rounded my-3" alt="">
            <img src="assets/img/imgwp/home_slideshow-3.jpg" class="img-fluid rounded my-3" alt="">
          </div>
          <div class="col-lg-6 pt-4 pt-lg-0 content d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-delay="100">
            <ul>
              <li>
              <i class="fas fa-lightbulb"></i>
              <div>
              <h3>Hoe werken we?</h3>
              <p class="fst-italic">
              JobHulpMaatje is uniek omdat we aandacht schenken aan praktische zaken, maar ook aandacht hebben voor jou als persoon en jouw omgeving.
              JobHulpMaatje is er helemaal voor jou!
              </p>
              </div>
              </li>
              <li>
                <i class="bx bxs-book-reader"></i>
                <div>
                  <h5>Onze missie (waarom we bestaan)</h5>
                  <p>JobHulpMaatje gelooft dat iedereen in deze samenleving van waarde is.
                    JobHulpMaatje wordt, met de bijbel als richtsnoer, gedreven door naastenliefde.
                    Vanuit die achtergrond willen we opkomen voor mensen die een steuntje in de rug kunnen gebruiken.
                    Iedereen mag zich geliefd weten en voelen op basis van zijn eigen persoon, talent en mogelijkheden.</p>

                  <p>Het verliezen van je werk is een ingrijpende gebeurtenis. Daarom helpt de gecertificeerde vrijwilliger van JobHulpMaatje jou in je zoektocht naar werk.
                    JobHulpMaatje werkt nauw samen met lokale overheid en professionals.
                    Het maatje biedt een steuntje in de rug om beter bemiddelbaar te worden en (weer) mee te doen in de samenleving.</p>
                </div>
              </li>
              <li>
                <i class="bx bxs-binoculars"></i>
                <div>
                  <h5>Onze visie (wat we willen bereiken)</h5>
                  <p>JobHulpMaatje steunt mensen die werkzoekend zijn en helpt ze op weg naar (vrijwilligers)werk.
                    Het doel is om de zelfredzaamheid en de bemiddelbaarheid op de arbeidsmarkt te verhogen.
                    JobHulpMaatje werkt aanvullend op en in samenwerking met bestaande werkbegeleidings- en re-integratietrajecten door werkzoekenden, mens- en doelgericht bij te staan.</p>

                  <p>Om dit te kunnen doen leidt JobHulpMaatje maatjes en JobGroupLeiders op, zodat zij werkzoekenden kunnen ondersteunen die meer tijd en aandacht nodig hebben.
                    Zo wordt de maatschappelijke betrokkenheid op lokaal niveau vergroot. Bovendien worden kosten van gemeentelijke diensten en werkgevers verlaagd.
                    JobHulpMaatje biedt sociale en praktische ondersteuning en vergroot daarmee de kansen van werkzoekenden, die belemmeringen ervaren bij het vinden van werk.</p>
                </div>
              </li>
            </ul>
            <!-- <p>
              Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
              velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in
              culpa qui officia deserunt mollit anim id est laborum
            </p> -->
          </div>
        </div>

      </div>
    </section><!-- End About Section -->



    <!-- ======= Clients Section ======= -->
    <section id="sponsors" class="sponsors section-bg">
      <div class="section-title">
        <h2>Onze sponsoren</h2>
        <h3>Zonder hun steun kunnen wij niet werken</h3>
        <p>Het verliezen van werk is heftig. Het kan bijvoorbeeld zorgen voor het verlies van inkomen, zelfvertrouwen, status, sociale contacten of zingeving.
          In zo’n situatie kan het van grote meerwaarde zijn om iemand naast je te hebben staan, die motiveert, aanmoedigt en ondersteunt: een maatje.
        </p>
      </div>
      <div class="container" data-aos="zoom-in">
        <div class="row">
           <div class="col-lg-4 col-md-6 d-flex align-items-center justify-content-center">
              <div class="sponsor">
              <img src="assets/img/sponsors/logo_pgz.png" class="img-fluid" alt="">
              </div>
           </div>
           <div class="col-lg-4 col-md-6 d-flex align-items-center justify-content-center">
             <div class="sponsor">
             <img src="assets/img/sponsors/Logo-Forum.jpg" class="img-fluid" alt="">
             </div>
           </div>
           <div class="col-lg-4 col-md-6 d-flex align-items-center justify-content-center">
            <div class="sponsor">
            <img src="assets/img/sponsors/Logo-GAK.png" class="img-fluid" alt="">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-4 col-md-6 d-flex align-items-center justify-content-center">
            <div class="sponsor">
            <img src="assets/img/sponsors/Logo-GemeenteZoetermeer.jpg" class="img-fluid" alt="">
            </div>
          </div>
          <div class="col-lg-4 col-md-6 d-flex align-items-center justify-content-center">
            <div class="sponsor">
            <img src="assets/img/sponsors/Logo-Kansfons.png" class="img-fluid" alt="">
            </div>
          </div>
          <div class="col-lg-4 col-md-6 d-flex align-items-center justify-content-center">
            <div class="sponsor">
            <img src="assets/img/sponsors/Logo-Oranjefonds-1.png" class="img-fluid" alt="">
            </div>
          </div>

        </div>
        <div class="section-title mt-5">
        <h3>Mogen wij ook op uw steun rekenen?</h3>
        <p>Elke bijdrage van sponsoren is uiteraard van harte welkom. Maar we kunnen altijd nieuwe supporters gebruiken. 
          Heeft u interesse om bij te dragen? Laat het ons weten en stuur een email.</p>
          <p>Wij nemen dan zo snel mogelijk contact met u op en maken graag kennis met u.
        </p>
        </div>

      </div>
    </section><!-- End Clients Section -->

    <!-- ======= news Section ======= -->
    <section id="news" class="news">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Nieuws</h2>
          <h3>Berichten van het <span>front</span></h3>
          <p>Regelmatig houden we je op de hoogte van de laatste ontwikkelingen van en bij onze stichting. Lees hier het laatste nieuws.</p>
        </div>

        <div class="row" style="font-size: 2em;">
          <?php echo $newsitemHTML; ?>
        </div>
      </div>
    </section><!-- End news Section -->

    <!-- ======= Testimonials Section ======= -->
    <section id="testimonials" class="testimonials">
      <div class="container" data-aos="zoom-in">

        <div class="testimonials-slider swiper-container" data-aos="fade-up" data-aos-delay="1000">
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/flipbakker.jpg" class="testimonial-img" alt="">
                <h3>Flip Bakker (66)</h3>
                <h4>Algemeen Coördinator &amp; Maatje</h4>
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  Ik ben er trots op dat de werkzoekende die ik heb geholpen, 
                  zo hard heeft gewerkt waardoor zij is geslaagd voor een mooie nieuwe stap in het leven: een betaalde baan
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/chrystalkorving.jpg" class="testimonial-img" alt="">
                <h3>Chrystal Korving (57)</h3>
                <h4>Maatje</h4>
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  Pas hielp ik twee werkzoekende vrouwen. Ik ben zo trots op beide. 
                  Ze kwamen wat onzeker binnen en namen zonder concreet perspectief deel aan een JobGroup. 
                  Daar kregen ze meer inzicht in wie ze zijn, wat ze willen en wat ze kunnen. 
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/johanalebregtse.jpg" class="testimonial-img" alt="">
                <h3>Johan Alebregtse (63)</h3>
                <h4>Bestuurslid &amp; Maatje</h4>
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  Mijn uitgebreide bedrijfservaring bij het selecteren van kandidaten voor een functie helpt me nu enorm om maatje te zijn. 
                  Ik probeer met een betrokken houding en oprechte belangstelling, iemand te begeleiden. 
                  Het geeft een goed gevoel als je merkt dat werkzoekenden ook werkelijk zelf iets met mijn ondersteuning kunnen doen.
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/sjanetbeekman.jpg" class="testimonial-img" alt="">
                <h3>Sjanet Beekman (43)</h3>
                <h4>Maatje</h4>
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  Het leek even of Rob, de werkzoekende die ik begeleidde, was afgewezen. Maar een paar dagen werd hij weer opgebeld om toch verder te komen praten.
                  Mede dankzij tips van JobHulpMaatje kon hij toch snel aan de slag!
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

  
          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>
    </section><!-- End Testimonials Section -->


    <!-- ======= Frequently Asked Questions Section ======= -->
    <section id="faq" class="faq section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>F.A.Q.</h2>
          <h3>Frequently Asked <span>Questions</span></h3>
          <h4 class="text-dark">(Veel gestelde <span>vragen</span>)</h4>
          <p>Hier vind je de vragen die het meest zijn gesteld door mensen die geïnteresseerd zijn in de hulp die JobHulpMaatje kan bieden</p>
        </div>

        <div class="row justify-content-center">
          <div class="col-xl-10">
            <ul class="faq-list">

              <li>
                <div data-bs-toggle="collapse" class="collapsed question" href="#faq1">Hoeveel kost het als JobHulpMaatje mij helpt bij het zoeken van werk?<i class="bi bi-caret-down-square icon-show"></i><i class="bi bi-caret-up-square icon-close"></i></div>
                <div id="faq1" class="collapse" data-bs-parent=".faq-list">
                  <p>
                    Wij bieden ons hulp helemaal gratis aan. Dat is mogelijk omdat alle Maatjes en Jobgroupleiders vrijwilligers zijn. 
                    En dat geldt ook voor het bestuur en de coördinatoren.<br/><br/>
                    Wel kunnen we een eenmalige, kleine depot-storting vragen vóór de aanvang van een jobgroup. 
                    Deze bijdrage wordt volledig teruggeven aan de deelnemer als de JobGroup is beëindigd en de deelnemer deze heeft afgerond.<br/>
                    Hiermee willen we benadrukken dat we het weliswaar gratis doen maar wel graag met gemotiveerde deelnemers aan de slag gaan.
                </div>
              </li>

              <li>
                <div data-bs-toggle="collapse" href="#faq2" class="collapsed question">Beschikken de vrijwilligers over de juiste kennis en ervaring voor de taak? <i class="bi bi-caret-down-square icon-show"></i><i class="bi bi-caret-up-square icon-close"></i></div>
                <div id="faq2" class="collapse" data-bs-parent=".faq-list">
                  <p>
                    Maatjes en Jobgroupleiders krijgen, voordat zij een klant, een hulpvrager, mogen begeleiden, een uitgebreide training van de landelijke stichting JobHulpMaatje.<br/><br/>
                    Als de training met succes wordt afgelegd dan ontvangt het maatje of de Jobgroupbegeleider een certificaat die 2 jaar geldig blijft. Iedere 
                    2 jaar vindt er een hercertificering plaats om alle kennis met de laatste informatie en vaardigheden bij te werken.<br/><br/>
                    Vrijwilligers mogen dus pas aan de slag als ze de training met succes hebben gevolgd.
                  </p>
                </div>
              </li>

              <li>
                <div data-bs-toggle="collapse" href="#faq3" class="collapsed question">Krijg ik direct een maatje als ik me aanmeld bij JobHulpMaatje? <i class="bi bi-caret-down-square icon-show"></i><i class="bi bi-caret-up-square icon-close"></i></div>
                <div id="faq3" class="collapse" data-bs-parent=".faq-list">
                  <p>
                    Nee, dat is in de praktijk niet mogelijk. Elke hulpvrager is een uniek persoon met eigen eisen en wensen en een unieke achtergrond. Het toewijzen van een Maatje
                    is daarom maatwerk.<br/><br/>
                    Voordat een hulpvrager wordt toegelaten in ons systeem, wordt eerst een intake gesprek gevoerd met één van onze coördinatoren. Aan de hand van dit gesprek
                    wordt intern overlegd wat de beste optie is voor de hulpvrager. Soms is dat de toewijzing van een maatje maar vaak wordt eerst aan de hulpvrager gevraagd
                    om deel te nemen aan een Jobgroup. Dit gaat altijd in overleg met de hulpvrager natuurlijk.
                  </p>
                </div>
              </li>

              <li>
                <div data-bs-toggle="collapse" href="#faq4" class="collapsed question">Waarom is het verstandig om eerst een JobGroup te volgen voordat ik aan en maatje wordt gekoppeld? <i class="bi bi-caret-down-square icon-show"></i><i class="bi bi-caret-up-square icon-close"></i></div>
                <div id="faq4" class="collapse" data-bs-parent=".faq-list">
                  <p>
                    JobHulpMaatje beschikt over kennis en ervaring die bij het zoeken naar werk goed van pas kunnen komen. 
                    Die kennis en vaardigheden willen we graag overbrengen aan de hulpvrager zodat deze gemotiveerd en goed voorbereid kan zoeken en de kansen behoorlijk vergroot.<br/><br/>
                    Die kennisoverdracht vindt plaats tijdens een serie van workshops, gedurende meerdere dagdelen. Dat heet een Jobgroup. Daarbij leer je ook andere hulpvragers kennen en merk je dat je er niet alleen voor staat.
                    Als de JobGroup met succes is afgerond, voel je je zekerder. We kunnen dan in overleg kijken of een maatje een goede volgende stap voor je is.
                  </p>
                </div>
              </li>

              <li>
                <div data-bs-toggle="collapse" href="#faq5" class="collapsed question">Mijn Nederlands is nog niet zo goed. Kan ik dan mee doen in een jobgroup? <i class="bi bi-caret-down-square icon-show"></i><i class="bi bi-caret-up-square icon-close"></i></div>
                <div id="faq5" class="collapse" data-bs-parent=".faq-list">
                  <p>
                    Mensen die nog niet lang in Nederland verblijven en op zoek zijn naar werk, lopen vaak tegen allerlei knelpunten aan. Eén van de belangrijkste problemen is dat een Nieuwe Nederlander de Nederlandse taal nog niet helemaal
                    onder de knie heeft. Maar ook de onbekendheid met Nederlandse gewoonten wat werken betreft, spelen een rol.<br/><br/>
                    JobHulpMaatje heeft speciaal voor deze Nederlanders een JobGroup ontwikkeld die ook ingaat op wat in Nederland gebruikelijk is op de werkvloer. Deze JobGroup heet "Ik Werk In Nederland", kortweg iWIN. 
                    Dus als je Nederlands nog gebrekkig is, maar goed genoeg om de workshops te volgen, dan is dit de JobGroup voor jou.<br/><br/> 
                    We kijken dan samen in een intake gesprek wat de beste aanpak is.
                  </p>
                </div>
              </li>

              <li>
                <div data-bs-toggle="collapse" href="#faq6" class="collapsed question">Ik was zelfstandig aan het werk maar door de Corona-pandemie heb ik geen opdrachten meer. Kunt u me dan ook helpen? <i class="bi bi-caret-down-square icon-show"></i><i class="bi bi-caret-up-square icon-close"></i></div>
                <div id="faq6" class="collapse" data-bs-parent=".faq-list">
                  <p>
                    Wie als zelfstandige gewerkt heeft, weet wat de voor- en nadelen zijn van deze vorm van werken. De flexibiliteit die op het eerste oog vaak aantrekkelijk lijkt, kan in de praktijk toch behoorlijk tegenvallen. Het overkomt veel mensen
                    die door omstandigheden als ZZP'er (Zelfstandige Zonder Personeel) zijn gestart maar plotseling niet kunnen terugvallen op de steun die wel aan mensen in loondienst toekomt, als zij tijdelijk geen werk hebben.<br/><br/>
                    Zelfstandig zijn vraagt een geheel andere manier van omgaan met werk in het algemeen. En werkgevers in het bijzonder.
                    En soms kom je tot de conclusie dat een baan in loondienst toch de voorkeur heeft.<br/><br/>
                    De JobGroup ZZP is speciaal ontwikkeld voor deze groep van mensen. Zoals iedere zelfstandige weet is netwerken één van de balangrijkste pijlers voor nieuwe opdrachten of nieuw werk. Dan zit je met deze JobGroup helemaal goed.
                  </p>
                </div>
              </li>

            </ul>
          </div>
        </div>

      </div>
    </section><!-- End Frequently Asked Questions Section -->

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Contact</h2>
          <h3><span>Neem contact op</span></h3>
          <p>JobHulpMaatje Zoetermeer is een van de gebruikers van het Forum in Zoetermeer.
            Voor algemene zaken kun je contact opnemen met JobHulpMaatje Zoetermeer middels onderstaand formulier.
            Wil je je aanmelden voor een JobGroup, voor een individueel traject of als vrijwilliger? Ga dan naar het aanmeldformulier via onderstaande knoppen.</p>
        </div>

        <div class="row" data-aos="fade-up" data-aos-delay="100">
          <div class="col-md-6 col-lg-3 d-flex align-items-stretch">
            <!-- <div class="col-lg-3 col-md-6"> -->
            <div class="info-box mb-4">
              <i class="bx bx-map"></i>
              <h3>Bezoekadres</h3>
              <p>Donderdag van 14:00 to 17:00</p>
              <p>Forum Zoetermeer</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-3 d-flex align-items-stretch">
            <div class="info-box  mb-4">
              <i class="bx bx-envelope"></i>
              <h3>Email</h3>
              <p>info@jobhulpmaatjezoetermeer.nl</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-3 d-flex align-items-stretch">
            <div class="info-box  mb-4">
              <i class="bx bx-phone-call"></i>
              <h3>Telefoon</h3>
              <p>+31 6 4157 2157</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-3 d-flex align-items-stretch">
            <div class="info-box  mb-4">
              <i class="bx bx-building-house"></i>
              <h3>Postadres</h3>
              <p>Hoekerkade 12</p>
              <p>2725 DV Zoetermeer</p>
            </div>
          </div>


        </div>

        <div class="row" data-aos="fade-up" data-aos-delay="100">

          <div class="col-lg-6 ">
            <!-- hieronder het iframe van google maps -->
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2453.047920967109!2d4.490194651882014!3d52.060651079630325!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c5c929760660e7%3A0xffbec3b8f3958d2d!2sBibliotheek%20Forum%20Zoetermeer!5e0!3m2!1snl!2snl!4v1622114479194!5m2!1snl!2snl" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
          </div>

          <div class="col-lg-6">
            <form action="forms/contact.php" method="post" role="form" class="php-email-form">
              <div class="row">
                <div class="col form-group">
                  <input type="text" name="name" class="form-control" id="name" placeholder="Je naam" required>
                </div>
                <div class="col form-group">
                  <input type="email" class="form-control" name="email" id="email" placeholder="Je emailadres" required>
                </div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Onderwerp" required>
              </div>
              <div class="form-group">
                <textarea class="form-control" name="message" rows="5" placeholder="Bericht" required></textarea>
              </div>
              <div class="my-3">
                <div class="loading">laden...</div>
                <div class="error-message"></div>
                <div class="sent-message">Je bericht is verstuurd. Dankjewel!</div>
              </div>
              <div class="text-center"><button type="submit">Verstuur bericht</button></div>
            </form>
          </div>

        </div>

      </div>
    </section><!-- End Contact Section -->

  </main><!-- End #main -->
    <?php include_once ('includes/footer.inc'); ?>

  <div id="preloader"></div>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <!-- START Bootstrap-Cookie-Alert -->
    <div class="alert text-center cookiealert" role="alert">
        <b>Hou je van koekjes?</b> &#x1F36A; JobHulpMaatje gebruikt koekjes voor de beste ervaring op deze website. <a href="https://www.consumentenbond.nl/internet-privacy/wat-zijn-cookies" target="_blank">Lees meer</a>
    
        <button type="button" class="btn btn-primary btn-sm acceptcookies">
            Ik ben vóór
        </button>
    </div>
    
  <!-- Vendor JS Files -->
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/purecounter/purecounter.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>
  <!-- Include cookiealert script -->
  <script src="https://cdn.jsdelivr.net/gh/Wruczek/Bootstrap-Cookie-Alert@gh-pages/cookiealert.js"></script>
    

</body>

</html>