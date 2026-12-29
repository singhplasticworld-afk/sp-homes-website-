<!-- BEGIN CONTENT -->
<div class="page-content-wrapper">
<div class="page-content">

<!-- BEGIN PAGE HEADER-->
<h3 class="page-title">
    <b>Product Category </b> Master
</h3>
<div class="page-bar">
    <ul class="page-breadcrumb">
      <li> <i class="fa fa-home"></i> <a href="<?php echo Router::url(array('controller' => 'User', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Home</a> <i class="fa fa-angle-right"></i> </li>
        <li>
            <a href="<?php echo Router::url(array('controller' => 'Category', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">Product Category</a>
            <i class="fa fa-angle-right"></i>
        </li>
    </ul>
</div>
<!-- END PAGE HEADER-->
<!-- BEGIN PAGE CONTENT-->
<!-- Filter Added  -->

<!--- filter end -->

    <div class="clearfix pull-right button-wrap">
        <a href="<?php echo Router::url(array('controller' => 'Category', 'action' => 'add', 'admin' => true, 'plugin' => false)); ?>" class="btn btn green">
            <i class="fa fa-plus"></i> Add
        </a>
		<a href="javascript:;" class="btn btn green">
            <i class="fa fa-trash-o"></i> Delete </a>
		<a href="javascript:;" class="btn btn green">
            <i class="fa  fa-download"></i> Import </a>
		<a href="javascript:;" class="btn btn green">
            <i class="fa  fa-upload"></i> Export </a>
    </div><br/>
    <div class="clearfix"></div>
<div class="row">
<div class="col-md-12">
<!-- BEGIN SAMPLE TABLE PORTLET-->
<div class="portlet box green">
<div class="portlet-title">
    <div class="caption">
        <i class="fa fa-list-ul"></i>View all Product Category
    </div>
    <div class="tools">
        <a href="javascript:;" class="collapse">
        </a>
    </div>
</div>
<div class="portlet-body flip-scroll">
    <table class="table table-bordered table-striped table-condensed flip-content dataTable" id="general_table">
        <thead class="flip-content">
        <tr>
            <th class="text-center">
                <input type="checkbox" name="check_all" id="check_all" class="group-checkable width_1" data-set="#general_table .checkboxes"/>
            </th>
            <th class="text-left width_2">
                Sr No
            </th>
            <th class="text-left">
                Category Name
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
        </thead>
        <tbody>
        <?php if(count($results) > 0) { ?>
            <?php foreach($results as $key=>$result) { ?>
                <tr>

                    <td class="text-center"><input type="checkbox" name="data[data_id][]" value="<?php echo
                        $result['Category']['id']; ?>" class="checkboxes"/></td>

                    <td class="text-left">
                        <?php echo $key+1; ?>
                    </td>

                    <td class="text-left">
                        <?php echo $result['Category']['name']; ?>
                    </td>
                    <td class="text-left">
                        <?php echo $result['Category']['sort_order']; ?>
                    </td>
                    <td>

                        <?php
                        echo $this->Form->input('status', array('options' => array($StatusArray), 'default' => $result['Category']['status'], 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                            'div' => FALSE_VALUE, 'id' => 'status_changed', 'data-model' => 'Category', 'data-id' => $result['Category']['id']));
                        ?>
                    </td>
                    <td  class="text-center">
                        <a href="<?php echo Router::url(array('controller' => 'Category',
                            'action' => 'edit', $result['Category']['id'],
                        ))?>" class="btn default btn-xs green">
                            <i class="fa fa-edit"></i> Edit </a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="6" class="text-center">
                    No Record Found
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <div class="dataTables_paginate paging_full_numbers dataTables_info" id="data-table_paginate">
        <div class="paging">
            <?php echo $this->paginator->prev(__('Previous', true), array(), null, array('class' => 'disabled')); ?>
            <?php echo $this->paginator->numbers(); ?>
            <?php echo $this->paginator->next(__('Next', true), array(), null, array('class' => 'disabled')); ?>
        </div>
    </div>
    <div class="dataTables_info" id="data-table_info"><?php
        echo $this->Paginator->counter(array(
            'format' => 'Showing <span>%start%</span> to <span>%end%</span> of <span>%count%</span> entries'));
        ?>
    </div>
</div>
</div>


<!-- END SAMPLE TABLE PORTLET-->

</div>
</div>
<!-- END PAGE CONTENT-->
</div>
</div>
<!-- END CONTENT -->