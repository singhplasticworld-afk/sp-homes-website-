<link rel="stylesheet" type="text/css" href="<?php echo ASSETS_URL;?>global/plugins/datatables/plugins/bootstrap/dataTables.bootstrap.css"/>


<div class="page-bar">
            <ul class="page-breadcrumb">
                <li>
                    <i class="fa fa-home"></i>
                    <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Home</a>
                    <i class="fa fa-angle-right"></i>
                </li>
                <li>
                    <a href="javascript:void(0);">Information Page</a>
                </li>
            </ul>
        </div>
        <!-- END PAGE HEADER-->
        <!-- BEGIN PAGE CONTENT-->
        <?php echo $this->Session->flash(); ?>
        <?php echo $this->Session->flash('auth'); ?>

        <?php
        echo $this->Form->create('InformationPage' , array('url' => array('controller' => 'InformationPage', 'novalidate' => 'novalidate', 'action' => 'multiple_delete'
            ) , 'class' => 'form-horizontal text-right',
            )
        );
        ?>
        <input type="hidden" name="data[model]" value="InformationPage">

  

       <br/>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12">
                <!-- BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet">
                   <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-map-marker"></i><b>View All Information Page </b>
                            </div>
                               <div class="tools">
                            <a href="javascript:;" class="collapse">
                            </a>
                        </div>
                            <div class="actions">
                                

           <button disabled="disabled" type="submit" class="btn delete_btn red-stripe" onclick="return confirm('Are you sure you want to delete this records?');"><i class="fa
            fa-trash-o"></i>&nbsp;Delete</button>

                    <div class="btn-group">
                        <a class="btn default yellow-stripe" href="<?php echo Router::url(array('controller' => 'InformationPage', 'action' => 'add', 'admin' => true, 'plugin' => false)); ?>">
                        <span class="hidden-480">
                        <i class="fa fa-plus"></i> Add </span>
                        </a>
                        
                    </div>
                            </div>
                        </div>

                    <div class="portlet-body"><div class="table-container">
                        <table class="table table-striped table-bordered table-hover dataTable table_checkbox_wrap" id="information_table">
                            <thead class="flip-content">
                          <tr role="row" class="heading">
                                <th class="text-center">
                                    <input type="checkbox" name="check_all" id="check_all" class="group-checkable width_1" data-set="#information_table .checkboxes"/>
                                </th>
                                <th class="text-left width_2">
                                    Sr No
                                </th>
                                <th class="text-left">
                                    Title
                                </th>
                                <th class="text-left">
                                    SEO Keyword
                                </th>
                                <th class="text-left">
                                    Sort Order
                                </th>
                                <th class="text-right">
                                    Status
                                </th>
                                <th class="text-center">
                                    Action
                                </th>
                            </tr>
                          
<tr role="row" class="filter">
                                <td>#</td>
                                <td>#</td>
                                <td>
                                    <?php echo $this->Form->input('title', array('type' => 'text',
                                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control form-filter input-sm')); ?>
                                </td>
                                <td>
                                    
                                        <?php echo $this->Form->input('seo_keyword', array('type' => 'text',
                                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control form-filter input-sm')); ?>


                                </td>
                                        <td>#</td>
                                <td>
                                      <?php
                                    
                                    echo $this->Form->input('status', array('options' => $this->General->Status(), 'default' => '', 'class' => 'form-control select2me form-filter input-sm status_change', 'label' => FALSE_VALUE,
                                        'div' => FALSE_VALUE));
                                    ?>
                                </td>


                                <td class="text-center">
                                    <div class="margin-bottom-5">
                                        <button class="btn btn-sm filter-submit margin-bottom" style="display: none"><i class="fa fa-search"></i> Search</button>
                                     <button class="btn btn-sm filter-cancel"><i class="fa fa-times"></i> Reset</button>
                                    </div>
                                    
                                </td>
                            </tr>

                            </thead>
                            <tbody>
                          
                            </tbody>
                        </table></div>
                     

                    </div>
                </div>
                <!-- END SAMPLE TABLE PORTLET-->

            </div>
        </div>
        <!-- END PAGE CONTENT-->
 <?php echo $this->Form->end(); ?>
  
  <script type="text/javascript">
      $("input").keyup(function(){
    $(".filter-submit").click();
});

$(".status_change").on('change', function() {
  $(".filter-submit").click();
});

var TableAjax = function () {

 var initPickers = function () {
        //init date pickers
        $('.date-picker').datepicker({
            rtl: Metronic.isRTL(),
            autoclose: true
        });
    }

    var handleRecords = function () {


 // Information Table Ajax  //
        
        var grid = new Datatable();
        var table = $('#information_table');
        grid.init({
            src: $("#information_table"),
            onSuccess: function (grid) {
                // execute some code after table records loaded
            },
            onError: function (grid) {
                // execute some code on network or other general error  
            },
            onDataLoad: function(grid) {
                // execute some code on ajax data load
            },
            loadingMessage: 'Loading...',
            dataTable: { // here you can define a typical datatable settings from http://datatables.net/usage/options 

                // Uncomment below line("dom" parameter) to fix the dropdown overflow issue in the datatable cells. The default datatable layout
                // setup uses scrollable div(table-scrollable) with overflow:auto to enable vertical scroll(see: assets/global/scripts/datatable.js). 
                // So when dropdowns used the scrollable div should be removed. 
                //"dom": "<'row'<'col-md-8 col-sm-12'pli><'col-md-4 col-sm-12'<'table-group-actions pull-right'>>r>t<'row'<'col-md-8 col-sm-12'pli><'col-md-4 col-sm-12'>>",

                "bStateSave": true, // save datatable state(pagination, sort, etc) in cookie.

                "lengthMenu": [
                    [10, 20, 50, 100, 150, '<?php echo TABLE_PAGE_LIMIT;?>'],
                    [10, 20, 50, 100, 150, "All"] // change per page values here
                ],
                 "aoColumns": [                  
                    {"sClass": "text-center", "bSortable": false},
                    {"sClass": "text-center", "bSortable": false},
                    {"sClass": "text-left"},
                    {"sClass": "text-left"},
                    {"sClass": "text-right"},
                    {"sClass": "text-center"},
                    {"sClass": "text-center", "bSortable": false},
                    ],
                "pageLength": 10, // default record count per page
                "ajax": {
                    "url": REQUEST_URL+"InformationPage/index", // ajax source
                },
                "order": [
                    [2, "asc"]
                ],// set first column as a default sort by asc
                "columns": [{
                    "orderable": false
                }, {
                    "orderable": true
                },{
                    "orderable": true
                },{
                    "orderable": true
                }, {
                    "orderable": true
                }, {
                    "orderable": true
                }, {
                    "orderable": false
                }],
            }
        });


        var tableWrapper = jQuery('#information_table_wrapper');

        table.find('.group-checkable').change(function () {
            var set = jQuery(this).attr("data-set");
            var checked = jQuery(this).is(":checked");
            jQuery(set).each(function () {
                if (checked) {
                      $('.delete_btn').removeAttr('disabled');
                    $(this).attr("checked", true);
                    $(this).parents('tr').addClass("active");
                } else {
                    $('.delete_btn').attr('disabled', 'disabled');
                    $(this).attr("checked", false);
                    $(this).parents('tr').removeClass("active");
                }
            });
            jQuery.uniform.update(set);
        });

        table.on('change', 'tbody tr .checkboxes', function () {
            $(this).parents('tr').toggleClass("active");
        });

        //SELECT AND DELETE BUTON ENABLE

          $('body').on('change', '.checkboxes', function() {

        var sList = false;
        var set = ".dataTable .checkboxes";
        var checked = $(this).is(":checked");
        $(set).each(function () {
            if(this.checked) {
                sList = true;
            }
        });

        if (checked) {
            $(this).attr("checked", true);
            $('.delete_btn').removeAttr('disabled');
        } else {
            $(this).attr("checked", false);
            if(sList == false) {
                $('.delete_btn').attr('disabled', 'disabled');
            }
        }
        $.uniform.update(set);
    });

          //SELECT AND DELETE BUTON ENABLE

        // handle group actionsubmit button click
        grid.getTableWrapper().on('click', '.table-group-action-submit', function (e) {
            e.preventDefault();
            var action = $(".table-group-action-input", grid.getTableWrapper());
            if (action.val() != "" && grid.getSelectedRowsCount() > 0) {
                grid.setAjaxParam("customActionType", "group_action");
                grid.setAjaxParam("customActionName", action.val());
                grid.setAjaxParam("id", grid.getSelectedRows());
                grid.getDataTable().ajax.reload();
                grid.clearAjaxParams();
            } else if (action.val() == "") {
                Metronic.alert({
                    type: 'danger',
                    icon: 'warning',
                    message: 'Please select an action',
                    container: grid.getTableWrapper(),
                    place: 'prepend'
                });
            } else if (grid.getSelectedRowsCount() === 0) {
                Metronic.alert({
                    type: 'danger',
                    icon: 'warning',
                    message: 'No record selected',
                    container: grid.getTableWrapper(),
                    place: 'prepend'
                });
            }
        });

        // Information Table Ajax End //
}

    return {

        //main function to initiate the module
        init: function () {

            initPickers();
            handleRecords();
        }

    };

}();

  </script>


  <script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/datatables/plugins/bootstrap/dataTables.bootstrap.js"></script>
<script src="<?php echo ASSETS_URL;?>global/scripts/datatable.js"></script>
<script>
jQuery(document).ready(function() {     
TableAjax.init();   
 });
</script> 

<script src="<?php echo SITE_URL;?>js/pagelevel/changestatus.js" type="text/javascript"></script>