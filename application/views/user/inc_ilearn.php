
<link rel="stylesheet" href="<?=base_url('assets/flipbooks/')?>/style.css">
<link rel="stylesheet" href="<?=base_url('assets/flipbooks/')?>/wow_book.css" type="text/css" />
<link rel="stylesheet" type="text/css" href="<?=base_url('assets/flipbooks/')?>/preview.css">
<link rel="stylesheet" media="handheld" href="<?=base_url('assets/flipbooks/')?>/handheld.css?v=2">

<link href='//fonts.googleapis.com/css?family=News+Cycle' rel='stylesheet' type='text/css'>
<script src="<?=base_url('assets/flipbooks/')?>/modernizr-1.6.min.js"></script>

<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-message-alert"></i> i-Learn</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">i-Learn</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
  
<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
      <div class="card">
        <div class="card-body">
        	<div id="container">
<nav>
    <ul>
        <li><a id='first'     href="#" title='goto first page'   >First page</a></li>
        <li><a id='back'      href="#" title='go back one page'  >Back</a></li>
        <li><a id='next'      href="#" title='go foward one page'>Next</a></li>
        <li><a id='last'      href="#" title='goto last page'    >last page</a></li>
        <li><a id='zoomin'    href="#" title='zoom in'           >Zoom In</a></li>
        <li><a id='zoomout'   href="#" title='zoom out'          >Zoom Out</a></li>
        <li><a id='slideshow' href="#" title='start slideshow'   >Slide Show</a></li>
        <li><a id='flipsound' href="#" title='flip sound on/off' >Flip sound</a></li>
        <li><a id='fullscreen' href="#" title='fullscreen on/off' >Fullscreen</a></li>
        <li><a id='thumbs'    href="#" title='thumbnails on/off' >Thumbs</a></li>
    </ul>
</nav>
<div id="main">
    <div id='features'>
        <div id='cover'>
        	<img src="<?=base_url('assets/flipbooks/1.jpg')?>" width="100%" height="100%">
        </div>

        <div class='feature'>
            <img src="<?=base_url('assets/flipbooks/2.jpg')?>" width="100%" height="100%">
        </div>
        <div class='feature'>
            <img src="<?=base_url('assets/flipbooks/3.jpg')?>" width="100%" height="100%">
        </div>
        
        <div class='last_cover'>
           <img src="<?=base_url('assets/flipbooks/1.jpg')?>" width="100%" height="100%">
        </div>

    </div> <!-- features -->

</div>
<div id='thumbs_holder'>
</div>
<footer>

</footer>
</div> <!--! end of #container -->
</div>
        <!-- <img src='https://online.anyflip.com/vrril/xlty/files/shot.jpg' data-rel='fh5-light-box-demo' data-href='https://online.anyflip.com/vrril/xlty/index.html' data-width='1000' data-height='550' data-title='IWS Booklet'> -->
    	</div>
  	</div>
  </div>
</div>

<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script>!window.jQuery && document.write(unescape('%3Cscript src="./js/libs/jquery-1.9.1.min.js"%3E%3C/script%3E'))</script>

<script type="text/javascript" src="<?=base_url('assets/flipbooks/')?>wow_book.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#features').wowBook({
            height : 500
            ,width  : 800
            ,centeredWhenClosed : true
            ,hardcovers : true
            ,turnPageDuration : 1000
            ,numberedPages : [1,-2]
            ,controls : {
                zoomIn    : '#zoomin',
                zoomOut   : '#zoomout',
                next      : '#next',
                back      : '#back',
                first     : '#first',
                last      : '#last',
                slideShow : '#slideshow',
                flipSound : '#flipsound',
                thumbnails : '#thumbs',
                fullscreen : '#fullscreen'
            }
            ,scaleToFit: "#container"
            ,thumbnailsPosition : 'bottom'
            ,onFullscreenError : function(){
                var msg="Fullscreen failed.";
                if (self!=top) msg="The frame is blocking full screen mode. Click on 'remove frame' button above and try to go full screen again."
                alert(msg);
            }
        }).css({'display':'none', 'margin':'auto'}).fadeIn(1000);

        $("#cover").click(function(){
            $.wowBook("#features").advance();
        });

        var book = $.wowBook("#features");

        function rebuildThumbnails(){
            book.destroyThumbnails()
            book.showThumbnails()
            $("#thumbs_holder").css("marginTop", -$("#thumbs_holder").height()/2)
        }
        $("#thumbs_position button").on("click", function(){
            var position = $(this).text().toLowerCase()
            if ($(this).data("customized")) {
                position = "top"
                book.opts.thumbnailsParent = "#thumbs_holder";
            } else {
                book.opts.thumbnailsParent = "body";
            }
            book.opts.thumbnailsPosition = position
            rebuildThumbnails();
        })
        $("#thumb_automatic").click(function(){
            book.opts.thumbnailsSprite = null
            book.opts.thumbnailWidth = null
            rebuildThumbnails();
        })
        $("#thumb_sprite").click(function(){
            book.opts.thumbnailsSprite = "images/thumbs.jpg"
            book.opts.thumbnailWidth = 136
            rebuildThumbnails();
        })
        $("#thumbs_size button").click(function(){
            var factor = 0.02*( $(this).index() ? -1 : 1 );
            book.opts.thumbnailScale = book.opts.thumbnailScale + factor;
            rebuildThumbnails();
        })

    });
</script>

<!-- scripts concatenated and minified via ant build script-->
<script src="<?=base_url('assets/flipbooks/')?>/plugins.js"></script>
