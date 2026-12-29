<div class="portlet-body form">
<div class="form-body">



<!-- Datepicker Start -->

				<div class="form-group">
				<label class="control-label col-md-3">Upload Excel</label>
				<div class="col-md-3">
 <?php echo $this->Form->create('Category', array('url'=>array('controller'=>'ImportTest','action'=>'index','admin'=>true),'class' => 'form-horizontal', 'type' => "file")); ?>


					<input type="file" name="importfile" required="required">


					<br>
					<input type="submit" class="btn green" name="submit" required="required" value="Upload">
					
 					<?php echo $this->Form->end(); ?>

   			    </div>
</div>







</div>
</div>

