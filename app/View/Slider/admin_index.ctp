      <div class="page-bar">
            <ul class="page-breadcrumb">
                <li>
                    <i class="fa fa-home"></i>
                     <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Home</a>
                    <i class="fa fa-angle-right"></i>
                </li>
                <li>
                    <a href="javascript:void(0);">Slider</a>
                </li>
            </ul>
        </div>
        <!-- END PAGE HEADER-->
        <!-- BEGIN PAGE CONTENT-->
        <?php echo $this->Session->flash(); ?>
        <?php echo $this->Session->flash('auth'); ?>

        <?php
        echo $this->Form->create('Slider' , array('url' => array('controller' => 'Slider', 'novalidate' => 'novalidate', 'action' => 'multiple_delete'
            ) , 'class' => 'form-horizontal text-right',
            )
        );
        ?>
        <input type="hidden" name="data[model]" value="Slider">

      
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12">
                <!-- BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-building"></i>View all Sliders
                        </div>
                        <div class="tools">
                            <a href="javascript:;" class="collapse">
                            </a>
                        </div>

   <div class="actions">
                                
 <!--                                <button type="submit" class="btn delete_btn" disabled="disabled" onclick="return confirm('Are you sure you want to delete this records?');"><i class="fa
            fa-trash-o"></i>&nbsp;Delete</button> -->
           <button type="submit" disabled="disabled" class="btn delete_btn red-stripe" onclick="return confirm('Are you sure you want to delete this records?');"><i class="fa
            fa-trash-o"></i>&nbsp;Delete</button>

                                <div class="btn-group">
                                    <a class="btn default yellow-stripe" href="<?php echo Router::url(array('controller' => 'Slider', 'action' => 'add', 'admin' => true, 'plugin' => false)); ?>">
                                    <span class="hidden-480">
                                    <i class="fa fa-plus"></i> Add </span>
                                    </a>
                                    
                                </div>
                            </div>

                    </div>
                    <div class="portlet-body"><div class="table-responsive">
                        <table class="table table-bordered table-striped table-condensed flip-content dataTable" id="general_table">
                            <thead class="flip-content">
                           <tr role="row" class="heading">
                                <th class="table-checkbox">
                                    <input type="checkbox" name="check_all" id="check_all" class="group-checkable width_1" data-set="#general_table .checkboxes"/>
                                </th>
                                <th class="text-left width_2">
                                    Sr No
                                </th>
                                <th class="text-left">
                                    Title
                                </th>
                                <th class="text-left">
                                    Image
                                </th>
                                <th class="text-left">
                                    Video Link
                                </th>
                                <th class="text-left">
                                    Sort Order
                                </th>
                                <!--<th class="text-right">
                                    Status
                                </th>-->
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
                                            $result['Slider']['id']; ?>" class="checkboxes"/></td>

                                        <td class="text-left">
                                            <?php echo $key+1; ?>
                                        </td>
                                        <td>
                                            <?php echo $result['Slider']['title']; ?>
                                        </td>
                                        <?php if($result['Slider']['option_select'] == "Image") { ?>
                                            <td class="text-center">
                                                <img src="<?php echo $this->General->CropImage($result['Slider']['image'], 150, 100); ?>">
                                            </td>
                                        <?php } else { ?>
                                            <td class="text-center"> </td>
                                        <?php } ?>


                                        <?php if($result['Slider']['option_select'] == "Video") { ?>
                                            <td class="text-left">
                                               <video class="video-fluid" autoplay loop muted width="100">
                                                    <source src="<?php echo SITE_URL.$result['Slider']['video']; ?>" type="video/mp4" />
                                                </video>
                                            </td>
                                        <?php } else { ?>
                                            <td class="text-center"> </td>
                                        <?php } ?>

                                        <td class="text-left">
                                            <?php echo $result['Slider']['sort_order']; ?>
                                        </td>
                                        <!--<td>
                                            <?php

                                                //$StatusArray=array('1'=>'Active','0'=>'Inactive');
                                                // echo $this->Form->input('status', array('options' => array($StatusArray), 'default' => $result['Slider']['status'], 'class' => 'form-control select2me status_changed', 'label' => FALSE_VALUE,'div' => FALSE_VALUE, 'id' => 'status_changed', 'data-model' => 'Slider', 'data-id' => $result['Slider']['id']));
                                            ?>
                                        </td>-->
                                        <td  class="text-center">
                                            <a href="<?php echo Router::url(array('controller' => 'Slider',
                                                'action' => 'edit', $result['Slider']['id'],
                                            ))?>" class="btn default btn-xs green-stripe">
                                                <i class="fa fa-edit"></i> Edit </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="7" class="text-center">
                                        No Record Found
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table></div>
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
<?php echo $this->Form->end(); ?>