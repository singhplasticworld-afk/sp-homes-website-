
<link rel="stylesheet" type="text/css" href="<?php echo ASSETS_URL;?>global/plugins/bootstrap-datepicker/css/datepicker3.css"/>


<link rel="stylesheet" type="text/css" href="<?php echo ASSETS_URL;?>global/plugins/bootstrap-datetimepicker/css/datetimepicker.css"/>



<!-- <link rel="stylesheet" type="text/css" href="<?php echo ASSETS_URL;?>global/plugins/bootstrap-daterangepicker/daterangepicker-bs3.css"/>
<link rel="stylesheet" type="text/css" href="<?php echo ASSETS_URL;?>global/plugins/bootstrap-colorpicker/css/colorpicker.css"/>
<link rel="stylesheet" type="text/css" href="<?php echo ASSETS_URL;?>global/plugins/clockface/css/clockface.css"/>
<link rel="stylesheet" type="text/css" href="<?php echo ASSETS_URL;?>global/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css"/> -->


<!-- <script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
<script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/clockface/js/clockface.js"></script>
<script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/bootstrap-daterangepicker/moment.min.js"></script>
<script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>
<script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script> -->

<!-- <script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/bootstrap-daterangepicker/daterangepicker.js"></script> -->


<script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>

<script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"></script>

<script src="<?php echo ASSETS_URL;?>admin/pages/scripts/components-pickers.js"></script>


<script type="text/javascript">
	jQuery(document).ready(function() {       
           
				 ComponentsPickers.init();

        });   

$('.date_orianation').datepicker({
     autoclose: true,
    orientation: "auto"
});

	$('.FilterDatePicker').datepicker()
    .on("input change", function (e) {
 
    $(".filter-submit").click();
});


// $('.date-picker').datepicker({
//     orientation: "auto"
// });

</script>


