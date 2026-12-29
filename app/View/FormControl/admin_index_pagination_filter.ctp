  
  <input type="text" name="a" id="a" value="a">
  <input type="text" name="b" id="b" value="b">
  <input type="text" name="c" id="c" value="c">
  <input type="text" name="d" id="d" value="d">

<button type="button" id="button">Submit</button>

  <div class="col-lg-12" id="results">
  	
  </div>

        <div id="loader_image" class="text-center">

       <img src="<?php echo ASSETS_URL; ?>global/img/loading-spinner-grey.gif" />Loading...

        </div>
        
        <div class="margin10"></div>
        
        <div id="loader_message" class="text-center"></div>

    <script type="text/javascript">
      var busy = false;
      var limit = 15
      var offset = 15;
      var a="";
      var b="";
      var c="";
      var d="";


$(document).ready(function(){
 
  a=$('#a').val();
  b=$('#b').val();
  c=$('#c').val();
  d=$('#d').val();

$('#button').on('click',function(){
  $("#results").empty();
   a=$('#a').val();
   b=$('#b').val();
   c=$('#c').val();
   d=$('#d').val();
 setTimeout(function() { displayRecords(limit, offset); }, 500);
});

});


 var url = '<?php echo SITE_URL.$this->request->url; ?>';



    

      $(document).ready(function() {
        // start to load the first set of data
        if (busy == false) {
          busy = true;
          // start to load the first set of data
          displayRecords(limit, offset);
        }


        $(window).scroll(function() {
          // make sure u give the container id of the data to be loaded in.
          if ($(window).scrollTop() + $(window).height() > $("#results").height() && !busy) {
            busy = true;
            offset = limit + offset;

            // this is optional just to delay the loading of data
            setTimeout(function() { displayRecords(limit, offset); }, 500);

            // you can remove the above code and can use directly this function
            // displayRecords(limit, offset);

          }
        });





      });



        function displayRecords(lim, off) {


        $.ajax({
          type: "GET",
          async: false,
          url: REQUEST_URL+"FormControl/index_pagination_filter1", // ajax source
          data: "limit=" +lim+ "&offset=" +off+ "&a=" +a+ "&b=" +b+ "&c=" +c+ "&d=" +d,
          cache: false,
          beforeSend: function() {
            $("#loader_message").html("").hide();
            $('#loader_image').show();
          },
          success: function(html) {
            $("#results").append(html);
            $('#loader_image').hide();
	  if (html == "") {
              $("#loader_message").html('<button class="btn btn-default" type="button">No more records.</button>').show()
            } else {
              $("#loader_message").html('<button class="btn btn-default"><img src="<?php echo ASSETS_URL; ?>global/img/loading-spinner-grey.gif" /><strong> Loading...</strong></button>').show();
            }
            window.busy = false;


          }
        });
      }

    </script>