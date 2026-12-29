<div class="portlet-body form">
<div class="form-body">



<!-- Datepicker Start -->

<div class="form-group">
				<label class="control-label col-md-3">Simple Datepicker</label>
				<div class="col-md-3">
					<div class="input-group input-medium date date-picker" data-date-format="dd-mm-yyyy">
						<input type="text" class="form-control" readonly>
						<span class="input-group-btn">
						<button class="btn default" type="button"><i class="fa fa-calendar"></i></button>
						</span>
					</div>
					<!-- /input-group -->
					<span class="help-block">
					Select date </span>
   			    </div>
</div>



<div class="clearfix"></div>





<div class="form-group">
					<label class="control-label col-md-3">Disable past date Datepicker</label>
					<div class="col-md-3">
						<div class="input-group input-medium date date-picker" data-date-format="dd-mm-yyyy" data-date-start-date="+0d">
							<input type="text" class="form-control" readonly>
							<span class="input-group-btn">
							<button class="btn default" type="button"><i class="fa fa-calendar"></i></button>
							</span>
						</div>
						<!-- /input-group -->
						<span class="help-block">
						Select date </span>
					</div>
</div>
<div class="clearfix"></div>

<div class="form-group">
					<label class="control-label col-md-3">Disable future date Datepicker</label>
					<div class="col-md-3">
						<div class="input-group input-medium date date-picker" data-date-format="dd-mm-yyyy" data-date-end-date="+0d">
							<input type="text" class="form-control" readonly>
							<span class="input-group-btn">
							<button class="btn default" type="button"><i class="fa fa-calendar"></i></button>
							</span>
						</div>
						<!-- /input-group -->
						<span class="help-block">
						Select date </span>
					</div>
</div>

<!-- Datepicker End -->



<div class="clearfix"></div>
	

<!--  Tag  Start-->

 <div class="form-group">
                  <label class="control-label col-md-3">Tags</label>
                  <div class="col-md-3">
                    <?php echo $this->Form->input('tags', array('type' => 'text','id'=>'tags_1','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control tags')); ?> 
                  
                  </div>
                </div>
<link rel="stylesheet" type="text/css" href="<?php echo ASSETS_URL;?>global/plugins/jquery-tags-input/jquery.tagsinput.css"/>
<script src="<?php echo ASSETS_URL;?>global/plugins/jquery-tags-input/jquery.tagsinput.min.js" type="text/javascript"></script>

<script type="text/javascript">
jQuery(document).ready(function() {       
           
      $('#tags_1').tagsInput({
            width: 'auto',
            'onAddTag': function () {
                //alert(1);
            },
        });

        }); 
</script>
<!--  Tag  End-->





</div>
</div>




<!-- Calendar Start -->
    	    <div class="row">
				<div class="col-md-6">
					<div class="portlet box green-meadow calendar">
						<div class="portlet-title">
							<div class="caption">
								<i class="fa fa-gift"></i>Calendar
							</div>
						</div>
						<div class="portlet-body">
							<div class="row">
					
								<div class="col-md-6 col-sm-6">
									<div id="calendar" class="has-toolbar">
									</div>
								</div>
							</div>
							<!-- END CALENDAR PORTLET-->
						</div>
					</div>
				</div>
			</div>
<?php echo $this->element('admin_pagelevel_js_css/calendar'); ?>

<!-- Calendar End -->
