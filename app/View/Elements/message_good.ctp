<?php if ($message): ?>

<link rel="stylesheet" type="text/css" href="<?php echo ASSETS_URL; ?>global/plugins/bootstrap-toastr/toastr.min.css"/>


<script src="<?php echo ASSETS_URL; ?>global/plugins/bootstrap-toastr/toastr.min.js"></script>


 <script type="text/javascript">
 	
var UIToastr = function () {

    return {
        //main function to initiate the module
        init: function () {

           
            $( document ).ready(function() {

                
                var shortCutFunction = "success";
                var msg = '<?php echo $message; ?>';
                var title = "Success!";
                var $showDuration = "1000";
                var $hideDuration = "1000";
                var $timeOut = "5000";
                var $extendedTimeOut = "1000";
                var $showEasing = "linear";
                var $hideEasing = "linear";
                var $showMethod = "slideDown";
                var $hideMethod = "fadeOut";
               

                toastr.options = {
                    closeButton: "checked",
                    debug: "",
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

           
                $("#toastrOptions").text("Command: toastr[" + shortCutFunction + "](\"" + msg + (title ? "\", \"" + title : '') + "\")\n\ntoastr.options = " + JSON.stringify(toastr.options, null, 2));

                var $toast = toastr[shortCutFunction](msg, title); // Wire up an event handler to a button in the toast, if it exists
                $toastlast = $toast;
                if ($toast.find('#okBtn').length) {
                    $toast.delegate('#okBtn', 'click', function () {
                        alert('you clicked me. i was toast #' + toastIndex + '. goodbye!');
                        $toast.remove();
                    });
                }
                if ($toast.find('#surpriseBtn').length) {
                    $toast.delegate('#surpriseBtn', 'click', function () {
                        alert('Surprise! you clicked me. i was toast #' + toastIndex + '. You could perform an action here.');
                    });
                }

                $('#clearlasttoast').click(function () {
                    toastr.clear($toastlast);
                });
            });
            $('#cleartoasts').click(function () {
                toastr.clear();
            });

        }

    };

}();

 </script>

<script type="text/javascript">

jQuery(document).ready(function() {     
// Metronic.init(); // init metronic core components
// Layout.init(); // init current layout
UIToastr.init();
  });
</script>

<?php endif; ?>



<style type="text/css">
/*    #toast-container{
        background: #1caf9a;
    }*/
    .toast-success{
background: #1caf9a;
    }
    
</style>
 