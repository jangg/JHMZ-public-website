<html>
  <head>
      <title>jQuery News Ticker</title>
    <style>
      #ticker {
        line-height: 3.8em;
        max-width: 100%;
        background-color: #27316e;;
        color: #fff;
        font-size: 2em;
        overflow: hidden;
        min-height: 80px;
      }
      .news-list {
        padding: 0;
        margin: 0;
        position: relative;
        list-style-type: none;
      }
      .news-list li {
        position: absolute;
        white-space: nowrap; 
        display: none;
      }
    </style>
    <script src="http://code.jquery.com/jquery-1.10.2.js"></script>
    <script src="news-ticker.js"></script>
  </head>
  <body>
  <div id="ticker">
    <ul class="news-list">
      <li>Lees de nieuwsbrief van JobHulpMaatje Zoetermeer van oktober.</li>
      <li>Interesse voor een JobGroup? Laat het ons weten</li>
     </ul>
  </div>
  <script>
    var ticker = $("#ticker");
    var t;
    
    var li_count = 1;
    var li_length = $("#ticker ul.news-list li").length;
              
    var li = $("li").first();
     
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
      },5);	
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