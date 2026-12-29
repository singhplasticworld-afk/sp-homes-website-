 <div class="page-bar">
            <ul class="page-breadcrumb">
                <li>
                    <i class="fa fa-home"></i>
                      <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Home</a>
                    <i class="fa fa-angle-right"></i>
                </li>
                <li>
                    <a href="<?php echo Router::url(array('controller' => 'Slider', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">Slider</a>
                    <i class="fa fa-angle-right"></i>
                </li>
                <li>
                    <a href="javascript:void(0);">Edit</a>
                </li>
            </ul>
         
        </div>
        <!-- END PAGE HEADER-->
        <!-- BEGIN PAGE CONTENT-->
        <?php echo $this->Session->flash(); ?>
        <?php // echo $this->Session->flash('auth'); ?>
        <div class="row">
            <div class="col-md-12">
                <!-- BEGIN VALIDATION STATES-->
                <div class="portlet">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-building"></i>Edit Slider Image
                        </div>
                        <div class="tools">
                            <a href="javascript:;" class="collapse">
                            </a>
                        </div>
                    </div>
                    <div class="portlet-body SliderAdminAddForm form">
                        <!-- BEGIN FORM-->
                        <?php echo $this->Form->create('Slider', array('class' => 'form-horizontal SliderFormClass', 'type' => "file",'enctype'=>'multipart/form-data')); ?>
                        <?php echo $this->Form->input("id", array('type' => 'hidden', 'label' => false, 'div' => false)) ?>
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Select Option<span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php
                                                $option = array(
                                                    'Image' => 'Image',
                                                    'Video' => 'Video',
                                                );
                                                echo $this->Form->input('option_select', array('options' => array($option), 'default' => 1, 'class' => 'form-control select2me', 'label' => FALSE_VALUE,'div' => FALSE_VALUE, 'id' => 'drop_down'));
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                 <div class="col-md-6" id="image_box">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Image Upload</label>
                                        <div class="col-md-9"><a href="" id="thumb-image1" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['Slider']['thumb1']) ? $this->request->data['Slider']['thumb1'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                                            <?php echo $this->Form->input("image", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image1')) ?>
                                            <br><strong><small>Upload image of 1920(W)px X 758(H)px size</small></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6" id="video_link">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Video </label>
                                        <div class="col-md-9">
                                            
                                        <input type="file" class="form-control form-file" name="video">
                                        <video class="video-fluid" autoplay loop muted height="100" width="100">
                                            <source src="<?php echo SITE_URL.$this->request->data['Slider']['video']; ?>" type="video/mp4" />
                                        </video> <br>
                                        
                                        <strong>
                                            <b>
                                            <?php $video_name = pathinfo($this->request->data['Slider']['video'], PATHINFO_BASENAME);
                                                 echo $video_name; 
                                            ?>
                                            </b>
                                        </strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Title</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Content</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('content', array('type' => 'textarea','rows' =>2,'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Sort Order </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('sort_order', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers')); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Status<span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php
                                                //$StatusArray=array('1'=>'Active','0'=>'Inactive');
                                                echo $this->Form->input('status', array('options' => array($this->General->Status()), 'default' => 1, 'class' => 'form-control select2me', 'label' => FALSE_VALUE,'div' => FALSE_VALUE));
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-offset-action-btn col-md-12 custom_margin">
                                    <button type="submit" class="btn default">Save</button>
                                    <a href ="<?php echo Router::url(array('controller' => 'Slider', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>"><li class="btn default">Back</li></a>
                                </div>
                            </div>
                        </div>
                      <?php echo $this->Form->end(); ?>
                        <!-- END FORM-->
                    </div>
                    <!-- END VALIDATION STATES-->
                </div>
            </div>
        </div>
        <!-- END PAGE CONTENT-->
<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/jquery.validate.js"></script>
<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/additional-methods.min.js"></script>

<script type="text/javascript">
    $(document).ready(function(){

        <?php if($this->request->data['Slider']['option_select'] == 'Image') { ?>
             $('#video_link').hide();
        <?php } else { ?>
             $('#image_box').hide();
        <?php } ?>

        $('#drop_down').change(function(){
            var name = $('#drop_down').val();
            
            if(name == 'Image') {

                $('#image_box').show();
                $('#video_link').hide(); 

            } 
            else
            {
                $('#video_link').show(); 
                $('#image_box').hide();
            }

        });
    });

</script>

<style type="text/css">
  .error_message_yns{
    color: red;
  }

</style>
<script>

 var file_image_types = ['image/jpeg', 'image/jpg', 'image/png'];
 var file_video_types = ['video/mp4'];
 var error_video_size_message = 'File is too large(Max 6 MB)';
 var error_image_size_message = 'File is too large(Max 5 MB)';
 var error_video_message = 'Invalid File Type(.mp4 Allow)';
 var error_image_message = 'Invalid File Type(.jpg / .jpeg / .png Allow)';
 

    jQuery.validator.addMethod("uploadVideoFileSize", function(val, element) {
        if (element.files.length != 0) {
            var size = element.files[0].size;
            if (size <= 6000000 && size >= 6000 ) {
                error_video_size_message = '';
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }, error_video_size_message);
    
    jQuery.validator.addMethod("uploadImageFileSize", function(val, element) {
        if (element.files.length != 0) {
            var size = element.files[0].size;
            ///console.log(size);
            if (size <= 5000000 && size >= 5000 ) {
                error_image_size_message = '';
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }, error_image_size_message);




      jQuery.validator.addMethod("uploadVideoFileType", function(val, element) {
        if (element.files.length != 0) {
            var type = element.files[0].type;
            var file_type = jQuery.inArray(type, file_video_types);
            if (file_type != -1) {
                error_video_message = '';
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }, error_video_message);
    
    jQuery.validator.addMethod("uploadImageFileType", function(val, element) {
        if (element.files.length != 0) {
            var type = element.files[0].type;
            var file_type = jQuery.inArray(type, file_image_types);
            if (file_type != -1) {
                error_image_message = '';
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }, error_image_message);



     $(".SliderFormClass").validate({
    ignore: "", //for multiple tabs 
    errorElement: 'label', //which element
    errorClass: 'error_message_yns', //Error class Name 
highlight: function(element, errorClass, validClass) {
      $(element).parents("div.form-group").addClass("has-error");
      $(element).parents("div.form-group").addClass("shake animated");
    },
    unhighlight: function(element, errorClass, validClass) {
      $(element).parents("div.form-group").removeClass("has-error");
    },
   
        rules: {
            "data[Slider][option_select]": {
                required : true,
                 /*depends: function(element) {
                        var drop_down = $("#drop_down").val();
                        console.log(drop_down);
                    }*/
            },
            "data[Slider][sort_order]": {
                required : true,
            },
            "data[Slider][status]": {
                required : true
            },
            "video": {
                uploadVideoFileType: true,
                uploadVideoFileSize : 6,
                required: false
            },
            "image": {
                uploadImageFileType: true,
                uploadImageFileSize : 5,
                required: {
                    depends: function(element) {
                        var drop_down = $("#drop_down").val();
                        if ((drop_down != "") && (drop_down == 'Image')) { 
                            return true;
                        } else {
                            return false;
                        }
                    }
                }  
            },
         
        },
        messages: {
            "data[Slider][option_select]": {
                required: "Please select option for image or video",
                
            },
            "data[Slider][sort_order]": {
                required: "Please Enter Order",
              
            },
            "data[Slider][status]": {
                required: "Please Select Status",
              
            },
            
        }
    });

</script>

<script src="<?php echo SITE_URL;?>js/pagelevel/catalog.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_URL; ?>css/animatedshake.css">