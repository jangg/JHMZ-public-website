<?php
require_once ('config.php');
require_once ('class/c_tools.php');
?>
<!DOCTYPE html>
<html lang="nl">

<head>
  <?php include_once ('includes/head.inc'); ?>
  <link href="/assets/css/style_home.css" rel="stylesheet">
  
  <!-- cookiealert styles -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/Wruczek/Bootstrap-Cookie-Alert@gh-pages/cookiealert.css">
  <link rel="preconnect" href="https://fonts.googleapis.com"> 
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
  <link href="https://fonts.googleapis.com/css2?family=Courier+Prime&family=Press+Start+2P&display=swap" rel="stylesheet">
  <script>
    $(document).ready(function(){
      $('#a_home').addClass('active');
    });
  </script>
  <?php
  
  if (!isset($_SESSION['DOELGROEP'])) 
  {
      $date = new DateTime();

      /****
      ** haal de doelgroep op uit de keytabel 
      *****/      
      $_SESSION['DOELGROEP'] = Tools::getKey('doelgroep');
  }

  switch ($_SESSION['DOELGROEP']) {
    case 'WKZ':
      echo '
      <meta property="og:url"                content="https://' . $_SERVER['SERVER_NAME'] . '"/>
      <meta property="og:type"               content="article" />
      <meta property="og:title"              content="JobHulpMaatje Zoetermeer" />
      <meta property="og:description"        content="Voor iedereen die graag hulp wil bij het zoeken naar werk." />
      <meta property="og:image"              content="https://' . $_SERVER['SERVER_NAME'] . '/img/JHMZ0003.jpg" />
      <!-- <meta property="og:description"        content="Een fijn kerstfeest en een voorspoedig 2025!." /> -->
      <!-- <meta property="og:image"              content="https://' . $_SERVER['SERVER_NAME'] . '/img/background-2909020_1280.jpg" /> -->
      <meta property="fb:app_id"             content="986027332142084"/>';    
      break;
    case 'SPO':
      echo '
      <meta property="og:url"                content="https://' . $_SERVER['SERVER_NAME'] . '"/>
      <meta property="og:type"               content="article" />
      <meta property="og:title"              content="JobHulpMaatje Zoetermeer" />
      <meta property="og:description"        content="Wij helpen mensen weer aan het werk. Steun ons." />
      <meta property="og:image"              content="https://' . $_SERVER['SERVER_NAME'] . '/assets/img/imgwp/bericht_jhm-training-forum_fb.jpg" />
      <meta property="fb:app_id"             content="986027332142084"/>';    
      break;
    case 'VRW':
      echo '
      <meta property="og:url"                content="https://' . $_SERVER['SERVER_NAME'] . '"/vrijwilliger/>
      <meta property="og:type"               content="article" />
      <meta property="og:title"              content="JobHulpMaatje Zoetermeer" />
      <meta property="og:description"        content="Help je mee met helpen? Word maatje bij JobHulpMaatje Zoetermeer." />
      <meta property="og:image"              content="https://' . $_SERVER['SERVER_NAME'] . '/assets/img/imgwp/home_bericht-aandeslagmetmaatje_fb.jpg" />
      <meta property="fb:app_id"             content="986027332142084"/>';    
      break;
    case 'WKG':
      echo '
      <meta property="og:url"                content="https://' . $_SERVER['SERVER_NAME'] . '"/>
      <meta property="og:type"               content="article" />
      <meta property="og:title"              content="JobHulpMaatje Zoetermeer" />
      <meta property="og:description"        content="Maatschappelijk betrokken werkgevers zijn hier op hun plaats. Help mee." />
      <meta property="og:image"              content="https://' . $_SERVER['SERVER_NAME'] . '/assets/img/imgwp/bericht_jhm-training-forum_fb.jpg" />
      <meta property="fb:app_id"             content="986027332142084"/>';    

      break;
    case 'MTG':
      echo '
      <meta property="og:url"                content="https://' . $_SERVER['SERVER_NAME'] . '"/>
      <meta property="og:type"               content="article" />
      <meta property="og:title"              content="JobHulpMaatje Zoetermeer" />
      <meta property="og:description"        content="" />
      <meta property="og:image"              content="https://' . $_SERVER['SERVER_NAME'] . '/assets/img/imgwp/bericht_jhm-training-forum_fb.jpg" />
      <meta property="fb:app_id"             content="986027332142084"/>';    
      
    break;

    default:
    }
    
    $ticker = array ();
    // $ticker [0][0] = 'Wat zeg je met lichaamstaal? Saskia Koerselman legt het uit in een workshop op 14 november. Kom ook!';
    // $ticker [0][1] = 'nieuws.php';
    $tickerhtml = '';
    if (count($ticker) > 0)
    {
      $tickerhtml .= '<div id="ticker"><ul class="news-list">';
      foreach ($ticker as $tickertext)
      {
        $tickerhtml .= '<li><a href="' . $tickertext[1] .'">' .  $tickertext[0] . '</a></li>';
      }
      $tickerhtml .= '</ul></div>';
    }
  ?>
  <script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=6161664104c9870012778c90&product=sticky-share-buttons' async='async'></script>
  <!-- <script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=616163936df1010013ab946c&product=inline-share-buttons" async="async"></script> -->
</head>

<body>
  <div class="scroll-down"></div>
    <?php include_once ('includes/header.inc'); ?>
    <?php echo $tickerhtml; ?>
   <div>
  <!-- ======= Hero Section ======= -->
  <?php
  
  if (!isset($_SESSION['DOELGROEP'])) $_SESSION['DOELGROEP'] = 'VRW';
  switch ($_SESSION['DOELGROEP']) {
    case 'WKZ':
      include ('includes/sect-hero-wkz.inc');
      include ('includes/sect-inleiding-wkz.inc');
      include ('includes/sect-agendabutton.inc');
      include ('includes/sect-pijlers.inc');
      include ('includes/sect-jobgroups.inc');
      include ('includes/sect-vrijws.inc');
      include ('includes/sect-wrkshps.inc');
      include ('includes/sect-agendabutton.inc');
      include ('includes/sect-faq-wkz.inc');
      include ('includes/sect-newsletter.inc');
      include ('includes/sect-contact.inc');
      break;
    case 'SPO':
      include ('includes/sect-hero-sponsors.inc');
      include ('includes/sect-newsletter.inc');
      include ('includes/sect-sponsors.inc');
      include ('includes/sect-contact.inc');
      break;
    case 'VRW':
      include ('includes/sect-hero-vrijws.inc');
      include ('includes/sect-newsletter.inc');     
      include ('includes/sect-inleiding2-vrijws.inc');
      include ('includes/sect-vrijws.inc');
      include ('includes/sect-inleiding-vrijws.inc');
      include ('includes/sect-aanmeldbutton.inc');    
      include ('includes/sect-faq-vrijws.inc');
      include ('includes/sect-contact.inc');
      break;
    case 'WKG':
      include ('includes/sect-hero-wkg.inc');
      include ('includes/sect-newsletter.inc');
      include ('includes/sect-contact.inc');
      break;
    case 'MTG':
      include ('includes/sect-hero-mtg.inc');
      include ('includes/sect-newsletter.inc');
      include ('includes/sect-contact.inc');
      break;
    default:
      include ('includes/sect-hero-wkz.inc');
      include ('includes/sect-newsletter.inc');
      include ('includes/sect-contact.inc');
  }
  ?>
  </div>
  <?php include_once ('includes/footer.inc'); ?>
  <!-- <div class="arrow bounce">
    <a class="fa fa-circle-arrow-down fa-3x" href="#"></a><i class="fa-solid fa-circle-arrow-down"></i>
  </div> -->
  
    
  
  <script>
     var ticker = $("#ticker");
     var t;
     
     var li_count = 1;
     var li_length = $("#ticker ul.news-list li").length;
               
     var li = $("#ticker li").first();
     
     var runTicker = function(trans_width) {
       $(li).css({"left":+trans_width+"px"});
       t = setInterval(function(){
         if (parseInt($(li).css("left")) > -$(li).width()) {
           $(li).css({"left":parseInt($(li).css("left")) - 1 + "px","display":"block"});
         } else {
           clearInterval(t);
           trans_width = ticker.width();
           li = $(li).next();				
           if(li_count == li_length){
             li_count = 1;
             li = $("#ticker li").first();
             runTicker(trans_width);
           } else if (li_count < li_length) {
             li_count++;
             setTimeout(function(){
             runTicker(trans_width);
             },500);					
           }
         }
       },1);	
     }	
     $(ticker).hover(function(){
       clearInterval(t);
     },
     function(){
       runTicker(parseInt($(li).css("left")));
     });
     runTicker(ticker.width());
</script>
 
</body>

</html>