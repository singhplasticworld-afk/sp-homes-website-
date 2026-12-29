  <link rel="stylesheet" type="text/css" href="<?php echo ASSETS_URL;?>global/plugins/datatables/plugins/bootstrap/dataTables.bootstrap.css"/>
<div class="page-bar">
    <ul class="page-breadcrumb">
        <li>
            <i class="fa fa-home"></i>
            <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Home</a>
            <i class="fa fa-angle-right"></i>
        </li>
        <li>
            <a href="javascript:void(0);">Product Inquiry Form</a>
        </li>
    </ul>
</div>
<!-- END PAGE HEADER-->
       
<!-- BEGIN PAGE CONTENT-->
<?php echo $this->Session->flash(); ?>
<?php echo $this->Session->flash('auth'); ?>

<?php echo $this->Form->create('ProductInquiry' , array('url' => array('controller' => 'ProductInquiry', 'novalidate' => 'novalidate','action' => 'multiple_delete') , 'class' => 'form-horizontal text-right',)); ?>
    <div class="row">
        <div class="col-md-12">
            <!-- BEGIN SAMPLE TABLE PORTLET-->
            <input type="hidden" name="data[model]" value="ProductInquiry">
                <div class="portlet">
                    <div class="portlet-title">
                        <div class="caption">
                            <b>Product Inquiry </b> Form
                        </div>
                        <div class="tools">
                            <a href="javascript:;" class="collapse"></a>
                        </div>
                        <div class="actions">
                            <a style="background-color: #ccc;" href="<?php echo Router::url(array('controller' =>'ProductInquiry', 'action' => 'export', 'admin' => true, 'plugin' => false)); ?>" class="btn btn-export-data" id="export">
                            <i class="fa fa-cloud-download"></i> Export Data </a>

                            <button type="submit" disabled="disabled" class="btn red-stripe delete_btn" onclick="return confirm('Are you sure you want to delete this records?');"><i class="fa fa-trash-o"></i>&nbsp;Delete</button>
                        </div>
                    </div>
                </div>

                <div class="portlet-body">
                	<div class="table-container">
                        <table class="table table-striped table-bordered table-hover dataTable table_checkbox_wrap" id="ProductInquiry_table">
                            <thead class="flip-content">
                                <tr role="row" class="heading">
                                    <th class="text-right">
                                        <input type="checkbox" name="check_all" id="check_all" class="group-checkable width_1" data-set="#ProductInquiry_table .checkboxes"/>
                                    </th>
                                    <th class="text-left width_2">
                                        Sr No
                                    </th>
                                    <th class="text-left">
                                        Product Name
                                    </th>
                                    <th class="text-left">
                                        Name
                                    </th>
                                    <th class="text-left">
                                        Email
                                    </th>
                                    <th class="text-left">
                                        Phone
                                    </th>
                                    <th class="text-left">
                                        Address
                                    </th>
                                    <th class="text-left">
                                        Message
                                    </th>
                                    <th class="text-center">
                                        Created
                                    </th>
                                    <th class="text-center">
                                        Action
                                    </th>
                                </tr>
                                <tr role="row" class="filter">
                                    <td></td>
                                    <td></td>
                                    <td><?php echo $this->Form->input('product_name', array('type' => 'text','placeHolder'=>'Search By Product Name','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control form-filter input-sm')); ?></td>
                                    <td><?php echo $this->Form->input('name', array('type' => 'text','placeHolder'=>'Search By Name','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control form-filter input-sm')); ?></td>
                                    <td><?php echo $this->Form->input('email', array('type' => 'text','placeHolder'=>'Search By Email','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control form-filter input-sm')); ?></td>
                                    <td><?php echo $this->Form->input('phone', array('type' => 'text','placeHolder'=>'Search By Phone','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control form-filter input-sm')); ?></td>
                                    <td><?php echo $this->Form->input('address', array('type' => 'text','placeHolder'=>'Search By Address','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control form-filter input-sm')); ?></td>
                                    <td><?php echo $this->Form->input('message', array('type' => 'text','placeHolder'=>'Search By Message','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control form-filter input-sm')); ?></td>
                                    <td></td>
                                    <td>
                                        <div class="margin-bottom-5">
                                            <button class="btn btn-sm filter-submit margin-bottom" style="display: none"><i class="fa fa-search"></i> Search</button>
                                            <button class="btn btn-sm filter-cancel"><i class="fa fa-times"></i> Reset</button>
                                        </div>
                                    </td>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
        </div>
    </div>
</div>
<!-- END SAMPLE TABLE PORTLET-->
<?php echo $this->Form->end(); ?>

<script type="text/javascript">
   
$("input").keyup(function(){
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

        var grid = new Datatable();
        var table = $('#ProductInquiry_table');
        grid.init({
            src: $("#ProductInquiry_table"),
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

                "bStateSave": true, // save datatable state(pagination, sort, etc) in cookie.

                "lengthMenu": [
                    [10, 20, 50, 100, 150, '<?php echo TABLE_PAGE_LIMIT;?>'],
                    [10, 20, 50, 100, 150, "All"] // change per page values here
                ],
                "aoColumns": [                  
                    {"sClass": "text-center", "bSortable": false},
                    {"sClass": "text-left"},
                    {"sClass": "text-left"},
                    {"sClass": "text-left"},
                    {"sClass": "text-left"},
                    {"sClass": "text-left"},
                    {"sClass": "text-left"},
                    {"sClass": "text-left"},
                    {"sClass": "text-center"},
                    {"sClass": "text-center", "bSortable": false},
                    ],

                "pageLength": 10, 
                "ajax": {
                    "url": REQUEST_URL+"ProductInquiry/index", 
                },
                "order": [
                    [2, "desc"]
                ],
                "columns": [{
                    "orderable": false
                }, {
                    "orderable": true
                }, {
                    "orderable": true
                }, {
                    "orderable": true
                }, {
                    "orderable": true
                }, {
                    "orderable": true
                }, {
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


        var tableWrapper = jQuery('#ProductInquiry_table_wrapper');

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