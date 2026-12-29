     <div id="NextDateModel" class="modal fade" role="dialog" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                                            <h4 class="modal-title text-left">Case Next Date</h4>
                                        </div>
        <?php echo $this->Form->create('CourtCase',array('url' => array('controller' => 'CourtCase', 'action' => 'update_nextdate'),'class'=>'form-horizontal')); ?>
        


                    <div class="modal-body">
                       <input type="hidden" id="set_case_id" name="case_id">   

                        <div class="form-group">
                                <label class="control-label col-md-4"> Case Number</label>
                                <div class="col-md-8">
                                    <div class="input-group input-medium">
                                        <input type="text" id="set_case_number" name="case_number" class="form-control" readonly>
                                        <span class="input-group-btn">
                                        
                                        </span>
                                    </div>
                                    <!-- /input-group -->
                                   
                                </div>
                        </div>



                        <div class="form-group">
                            <label class="control-label col-md-4"> Next Date</label>
                            <div class="col-md-8">
                                <div class="input-group input-medium date date-picker" data-date-format="dd-mm-yyyy" data-date-start-date="+0d">
                                    <input type="text" id="set_next_updated_date" name="nextdate_updated" class="form-control" readonly>
                                    <span class="input-group-btn">
                                    <button class="btn default" type="button"><i class="fa fa-calendar"></i></button>
                                    </span>
                                </div>
                                
                               
                            </div>
                        </div>
                       

                                        </div>
                                <div class="modal-footer">
                                    <button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
                   
                     <button class="btn green" type="submit" aria-hidden="true">Submit</button>                 


                                   
                                </div>
    <?php echo $this->Form->end(); ?>

                                       
                                    </div>
                                </div>
                            </div>
 

