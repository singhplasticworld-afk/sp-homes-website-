<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<!-- <meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> -->
<meta charset="UTF-8" />
<meta name="description" content="" />
<meta name="keywords" content="" />
<meta name="author" content="" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0" />
<meta name="copyright" content="" />
<title>Welcome to Yamraja</title>
<link rel="stylesheet" type="text/css" href="<?php echo FRONTASSETS;?>css/style.css?'<?php echo $this->General->GetFileTime('css/style.css'); ?>" />
<!--Drop Down Menu Start-->
<link rel="stylesheet" type="text/css" href="<?php echo FRONTASSETS;?>ddsmoothmenu/ddsmoothmenu.css?'<?php echo $this->General->GetFileTime('ddsmoothmenu/ddsmoothmenu.css'); ?>" />
<link rel="stylesheet" type="text/css" href="<?php echo FRONTASSETS;?>css/bootstrap.min.css?'<?php echo $this->General->GetFileTime('css/bootstrap.min.css'); ?>" />
<link rel="stylesheet" type="text/css" href="<?php echo FRONTASSETS;?>css/style.css?'<?php echo $this->General->GetFileTime('css/style.css'); ?>" />
<link rel="stylesheet" type="text/css" href="<?php echo FRONTASSETS;?>css/media.css?'<?php echo $this->General->GetFileTime('css/media.css'); ?>" />
<script type="text/javascript" src="<?php echo FRONTASSETS;?>ddsmoothmenu/jquery.min.js?'<?php echo $this->General->GetFileTime('ddsmoothmenu/jquery.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo FRONTASSETS;?>ddsmoothmenu/ddsmoothmenu.js?'<?php echo $this->General->GetFileTime('ddsmoothmenu/ddsmoothmenu.js'); ?>">
/***********************************************
* Smooth Navigational Menu- (c) Dynamic Drive DHTML code library (www.dynamicdrive.com)
* This notice MUST stay intact for legal use
* Visit Dynamic Drive at http://www.dynamicdrive.com/ for full source code
***********************************************/
</script>
<script type="text/javascript">

ddsmoothmenu.init({
  mainmenuid: "smoothmenu1", //menu DIV id
  orientation: 'h', //Horizontal or vertical menu: Set to "h" or "v"
  classname: 'ddsmoothmenu', //class added to menu's outer DIV
  //customtheme: ["#1c5a80", "#18374a"],
  contentsource: "markup" //"markup" or ["container_id", "path_to_menu_file"]
})
</script>
<!--Drop Down Menu End-->
<!--Slide Out jQuery Start-->
       <link rel="stylesheet" href="<?php echo FRONTASSETS;?>slide-out-jquery/css/style.css?'<?php echo $this->General->GetFileTime('slide-out-jquery/css/style.css'); ?>" type="text/css" media="screen"/>
    <style>
      h1{
        position:relative;
        text-indent:-9000px;
        width:633px;
        height:150px;
        margin:20px;
        background:transparent url(title.png) no-repeat top left;
      }
      .content{
        margin:0 auto;
      }
      a.back{
        background:transparent url(back.png) no-repeat top left;
        height:13px;
        width:248px;
        display:block;
        clear:both;
        text-indent:-9000px;
        margin:20px auto;
        position:absolute;
        bottom:10px;
        left:50%;
        margin-left:-124px;
      }
      a.back:hover{
        background-position:0px -13px;
      }
      div.shuffle{
        position:fixed;
        top:476px;
        right:19px;
        width:200px;
        height:50px;
        background:transparent url(shuffle.png) no-repeat top left;
      }
      div.hover{
        position:fixed;
        top:68px;
        right:90px;
        width:253px;
        height:65px;
        background:transparent url(hover.png) no-repeat top left;
      }
    </style>
<!--Slide Out jQuery End-->
</head>

<body>
<?php echo $this->fetch('content'); ?>

<!--<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script> -->
<script>
      $(function() {
        /**
        * the list of posts
        */
        var $list     = $('#rp_list ul');
        /**
        * number of related posts
        */
        var elems_cnt     = $list.children().length;
        
        /**
        * show the first set of posts.
        * 200 is the initial left margin for the list elements
        */
        load(200);
        
        function load(initial){
          $list.find('li').hide().andSelf().find('div').css('margin-left',-initial+'px');
          var loaded  = 0;
          //show 5 random posts from all the ones in the list. 
          //Make sure not to repeat
          while(loaded < 11){
            var r     = Math.floor(Math.random()*elems_cnt);
            var $elem = $list.find('li:nth-child('+ (r+1) +')');
            if($elem.is(':visible'))
              continue;
            else
              $elem.show();
            ++loaded;
          }
          //animate them
          var d = 200;
          $list.find('li:visible div').each(function(){
            $(this).stop().animate({
              'marginLeft':'-55px'
            },d += 200);
          });
        }
          
        /**
        * hovering over the list elements makes them slide out
        */  
        $list.find('li:visible').live('mouseenter',function () {
          $(this).find('div').stop().animate({
            'marginLeft':'-200px'
          },200);
        }).live('mouseleave',function () {
          $(this).find('div').stop().animate({
            'marginLeft':'-55px'
          },200);
        });
            });
    </script>

</body>
</html>
