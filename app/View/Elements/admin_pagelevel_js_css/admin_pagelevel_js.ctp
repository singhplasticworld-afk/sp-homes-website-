
<?php 
$MENU_CONTROLLER=array('Menu');
$MENU_ACTION=array('admin_index','admin_edit');

if(in_array($this->params['controller'], $MENU_CONTROLLER) && in_array($this->params['action'], $MENU_ACTION)) {?>

<script src="<?php echo SITE_URL;?>js/pagelevel/jquery.tree.js" type="text/javascript"></script>
<script src="<?php echo SITE_URL;?>js/pagelevel/menu_backend.js" type="text/javascript"></script>


<?php if($this->params['action']=='admin_edit') {?> 

<?php echo $this->element('admin_menu/menu'); ?>

<?php }

 } ?>

<?php 
$INDEX_DELETE_CONTROLLER=array('Slider','Gallary','Brochure','Media','Document');
$INDEX_DELETE_ACTION=array('admin_index');

 if(in_array($this->params['controller'], $INDEX_DELETE_CONTROLLER) && in_array($this->params['action'], $INDEX_DELETE_ACTION)) {?>
<script src="<?php echo SITE_URL;?>js/pagelevel/selectcheckbox.js" type="text/javascript"></script>
<?php } ?>

<!-- ========================MULTIPLE DELETE END================================ -->





<!-- <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.4/angular.min.js"></script> -->


