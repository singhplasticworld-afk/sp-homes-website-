var dataString = '';

function clearForm(form_id)
{
    $(form_id+ " .form-control").each(function() {
        $(this).val('');
    });
}


var images_rows = 0;

function addAdditionalImage() {

    html  = '<tr id="images-row' + images_rows + '">';
    html += '  <td class="text-left"><a href="" id="addthumb-image' + images_rows + '"data-toggle="image" class="img-thumbnail"><img src="'+JS_SITEURL+'/files/no_image.png" alt="" title="" data-placeholder="'+JS_SITEURL+'/files/no_image.png" /><input type="hidden" name="additional_image[' + images_rows + '][image]" value="" id="addinput-images' + images_rows + '" /></td>';
    html += '  <td class="text-right"><input type="text" name="additional_image[' + images_rows + '][image_title]" value="" placeholder="Image Title " class="form-control" /></td>';
    html += '  <td class="text-left"><button type="button" onclick="$(\'#images-row' + images_rows  + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
    html += '</tr>';

    $('#additional_image tbody').append(html);

    images_rows++;
}

var additional_edit_image_rows = 0;

function feature_editImage(additional_edit_row) {
    if(additional_edit_row == 2)
    {
        additional_edit_image_rows = additional_edit_row;
    } else if(additional_edit_row == 1 && additional_edit_image_rows == 0) {
        additional_edit_image_rows = 1;
    } else if(additional_edit_row > 2)
    {
        additional_edit_image_rows = additional_edit_row;
    }
    additional_edit_image_rows++;
    html  = '<tr id="images-row' + additional_edit_row + '">';
    html += '  <td class="text-left"><a href="" id="addthumb-image' + additional_edit_row + '"data-toggle="image" class="img-thumbnail"><img src="'+JS_SITEURL+'/files/no_image.png" alt="" title="" data-placeholder="'+JS_SITEURL+'/files/no_image.png" /><input type="hidden" name="additional_image[' + additional_edit_row + '][image]" value="" id="addinput-image' + additional_edit_row + '" /></td>';
    html += '  <td class="text-right"><input type="text" name="additional_image[' + additional_edit_row + '][image_title]" value="" placeholder="Image Title" class="form-control" /></td>';
    html += '  <td class="text-left"><button type="button" onclick="$(\'#images-row' + additional_edit_row  + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
    html += '</tr>';
    $('#additional_image tbody').append(html);
    $('.feat_edit_add_image').attr('onclick', 'feature_editImage("'+additional_edit_image_rows+'");');

}


var image_row = 0;

function addImage() {

    html  = '<tr id="image-row' + image_row + '">';
    html += '  <td class="text-left"><a href="" id="thumb-image' + image_row + '"data-toggle="image" class="img-thumbnail"><img src="'+JS_SITEURL+'/files/no_image.png" alt="" title="" data-placeholder="'+JS_SITEURL+'/files/no_image.png" /><input type="hidden" name="product_image[' + image_row + '][image]" value="" id="input-image' + image_row + '" /></td>';
    html += '  <td class="text-right"><input type="text" name="product_image[' + image_row + '][sort_order]" value="" placeholder="Sort Order" class="form-control" /></td>';
    html += '  <td class="text-left"><button type="button" onclick="$(\'#image-row' + image_row  + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
    html += '</tr>';

    $('#images tbody').append(html);

    image_row++;
}

var edit_image_rows = 0;

function editImage(edit_image_row) {
    if(edit_image_row == 2)
    {
        edit_image_rows = edit_image_row;
    } else if(edit_image_row == 1 && edit_image_rows == 0) {
        edit_image_rows = 1;
    } else if(edit_image_row > 2)
    {
        edit_image_rows = edit_image_row;
    }
    edit_image_rows++;
    html  = '<tr id="image-row' + edit_image_row + '">';
    html += '  <td class="text-left"><a href="" id="thumb-image' + edit_image_row + '"data-toggle="image" class="img-thumbnail"><img src="'+JS_SITEURL+'/files/no_image.png" alt="" title="" data-placeholder="'+JS_SITEURL+'/files/no_image.png" /><input type="hidden" name="product_image[' + edit_image_row + '][image]" value="" id="input-image' + edit_image_row + '" /></td>';
    html += '  <td class="text-right"><input type="text" name="product_image[' + edit_image_row + '][sort_order]" value="" placeholder="Sort Order" class="form-control" /></td>';
    html += '  <td class="text-left"><button type="button" onclick="$(\'#image-row' + edit_image_row  + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
    html += '</tr>';
    $('#images tbody').append(html);
    $('.edit_add_image').attr('onclick', 'editImage("'+edit_image_rows+'");');

}


function option_image(option_image_row) {
    html  = '<tr id="image-row' + option_image_row + '">';
    html += '  <td class="text-left"><a href="" id="option-thumb-image' + option_image_row + '"data-toggle="image" class="img-thumbnail"><img src="'+JS_SITEURL+'files/no_image.png" alt="" title="" data-placeholder="'+JS_SITEURL+'files/no_image.png" /><input type="hidden" name="data[Product][option][upload_option_image][' + option_image_row + ']" value="" id="option-input-image' + option_image_row + '" /></td>';
    html += '</tr>';

    return html;
}

function remove_img(selector_id)
{
    console.log(selector_id);
    document.getElementById(selector_id).remove();
}

function insert_data(form_data, url, redirect_url, form_id, success, form_mode)
{
    dataString = form_data;
    $.ajax({
        type: "POST",
        url: JS_SITEURL+url,
        data: dataString,
        dataType: "html",
        success: function(data) {
            if(data == 1){
                success.show().fadeOut(4000);
                if(form_mode == 'add') {
                    clearForm(form_id);
                }
                return true;
            } else {
                return false;
            }
        },
        beforeSend: function(){
            Metronic.blockUI({target: form_id, iconOnly: true});
        },
        error : function (xhr, textStatus, errorThrown) {
            //other stuff
        },
        complete : function (){
            Metronic.unblockUI(form_id);
        }
    });
    //form.submit();
    // $(form).ajaxSubmit();
}

function changed_status(element, path)
{
    var $this = element, url = path
    var mode = $($this).attr('data-mode');
    $.ajax({
        type: "POST",
        url: url,
        data: 'mode='+mode,
        dataType: "html",
        success: function(result) {
            if(result == 1){
                if(mode == 0) {
                    $($this).removeClass('green').addClass('red');
                    $($this).attr('data-mode', '1');
                    $($this).attr('data-original-title', 'Click Here To Active');
                    $($this).text('Inactive');

                } else if(mode == 1) {
                    $($this).removeClass('red').addClass('green');
                    $($this).attr('data-mode', '0');
                    $($this).attr('data-original-title', 'Click Here To Inactive');
                    $($this).text('Active');
                }
            }
        },
        beforeSend: function(){
            Metronic.blockUI({target: $($this).parent().parent().parent().parent().parent(), iconOnly: true});
        },
        error : function (xhr, textStatus, errorThrown) {
            //other stuff
        },
        complete : function (){
            Metronic.unblockUI($($this).parent().parent().parent().parent().parent());
        }
    });
}

function pay_commision(element, path)
{
    var $this = element, url = path
    var mode = $($this).attr('data-mode');
    $.ajax({
        type: "POST",
        url: url,
        data: 'mode='+mode,
        dataType: "html",
        success: function(result) {
            if(result == 1){
                if(mode == 0) {
                    $($this).removeClass('greenc').addClass('redc');
                    $($this).attr('data-mode', '1');
                    $($this).attr('data-original-title', 'Click Here To Active');
                    $($this).text('Un-Paid');

                } else if(mode == 1) {
                    $($this).removeClass('red').addClass('greenc');
                    $($this).removeAttr('onclick');
                    $($this).attr('data-mode', '0');
                    $($this).text('Paid');
                }
            }
        },
        beforeSend: function(){
            Metronic.blockUI({target: $($this).parent().parent().parent().parent().parent(), iconOnly: true});
        },
        error : function (xhr, textStatus, errorThrown) {
            //other stuff
        },
        complete : function (){
            Metronic.unblockUI($($this).parent().parent().parent().parent().parent());
        }
    });
}

function changed_cash_flow_status(element, path)
{
    var $this = element, url = path
    var mode = $($this).attr('data-mode');
    var $next = $($this).parent().next().children('button');
    $.ajax({
        type: "POST",
        url: url,
        data: 'mode='+mode,
        dataType: "html",
        success: function(result) {
            if(result == 1){
                if(mode == 0) {
                    $($this).removeClass('green').addClass('red');
                    $($this).attr('data-mode', '1');
                    $($this).attr('data-original-title', 'Click Here To Confirm');
                    $($this).text('Not Confirmed');

                    $($next).removeClass('green').addClass('red');
                    $($next).text('Not Received');

                } else if(mode == 1) {
                    $($this).removeClass('red').addClass('green').addClass('disable_link');
                    $($this).removeAttr('data-mode', '0');
                    $($this).removeAttr('data-original-title');
                    $($this).text('Confirmed');
                    $($this).removeAttr('onclick');
                    $($next).removeClass('red').addClass('green').addClass('disable_link');
                    $($next).text('Received');
                }
            }
        },
        beforeSend: function(){
            Metronic.blockUI({target: $($this).parent().parent().parent().parent().parent(), iconOnly: true});
        },
        error : function (xhr, textStatus, errorThrown) {
            //other stuff
        },
        complete : function (){
            Metronic.unblockUI($($this).parent().parent().parent().parent().parent());
        }
    });
}

function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#profile_image_preview').attr('src', e.target.result);
        };

        reader.readAsDataURL(input.files[0]);
        $('#profile_image_preview').show();
    }
}

function showConfirmDlg(message, url)
{
    var returnValue = window.showModalDialog("dialog.html",message,"dialogHeight:150px;dialogWidth:200px");

    if(returnValue == 'yes') {
        window.location.href = url;
    } else {
        return false;
    }
}

function yesnodialog(button1, button2, element){
    var btns = {};
    btns[button1] = function(){
        console.log(element);
        element.parent().parent().hide();
        var menu_id = element.attr('data-id');
        $.ajax({
            type: 'post',
            url: REQUEST_URL+"Menu/RemoveMenu",
            data: 'menu_id='+menu_id,
            cache: false,
            success: function (html) {
                $("#menusort").html(html);
            }
        });
        $(this).dialog("close");
    };
    btns[button2] = function(){
        // Do nothing
        $(this).dialog("close");
    };
    $("<div><i class='fa fa-warning'></i><p>Are you sure you want to delete this record?<br><strong>This action cannot be undone!!!</strong></p></div>").dialog({
        autoOpen: true,
        title: 'Condition',
        modal:true,
        buttons:btns
    });
}
$('.delete').on('click', function(){
    yesnodialog('Yes', 'No', $(this));
});


$("#photoupload").change(function(){
    readURL(this);
});

function loadList() {
    console.log("sd");
    $.ajax({
        type: 'post',
        url: REQUEST_URL+"Menu/LoadMenu",
        data: 'getmenus=1',
        cache: false,
        success: function (html) {
            $("#menusort").html(html);
        }
    });
}


$(document).ready(function(){
	
	$('.open_modal').on('click', function(event) {
        var content = $(this).attr('data-value');
        var customer_id = $(this).attr('customer-id');
        var set_id = $(this).attr('set-id');
       
       console.log(set_id);
          // console.log(customer_id);
          //    console.log(content);
        $("#set_id").text(set_id);      
        $("#set_id").val(set_id);      
        $("#setcustomer_id").val(customer_id);  
        $("#credit_amount").val(content);
    });
	




    // Reset Function For All Elements
    $("button[type='reset']").on("click", function(event){
        event.preventDefault();
        var myForm = $(this).closest('form').get(0);
        myForm.reset();
        $("select", myForm).each(
            function () {
                $(this).select2('val',$(this).find('option:selected').val())
            }
        );
    });


    // content_link
    $("#MenuType").on("change", function(event){
        var option_type =  $(this).find('option:selected').val();
        if(option_type == 0)
        {
            $(".content_link").show();
            $(".external_link").hide();
            $(".external_target").hide();
        } else if(option_type == 1) {
            $(".external_link").show();
            $(".content_link").hide();
            $(".external_target").show();
        } else {
            $(".external_link").hide();
            $(".content_link").hide();
            $(".external_target").hide();
        }
    });

    $("button[name='domenu']").click(function () {
        $(".wojo.form").addClass("loading");
        var str = $('#wojo_form').serialize();
        $.ajax({
            type: "post",
            url: REQUEST_URL+"Menu/SortMenu",
            dataType: 'json',
            data: str,
            cache: false,
            success: function (json) {
                if (json.type == "success") {
                    $(".wojo.form").removeClass("loading");
                    $("#msgholder").html(json.message);
                    loadList();
                } else {
                    $(".wojo.form").removeClass("loading");
                    $("#msgholder").html(json.message);
                }
            }
        });
    });

    $('body').on('click', "#serialize", function () {
        serialized = $('#menusort').nestedSortable('serialize');
        serialized += '&doMenuSort=1';
        $.ajax({
            type: 'post',
            url: REQUEST_URL+"Menu/SortMenu",
            data: serialized,
            success: function (msg) {
                $("#msgalt").html(msg);
                setTimeout(function () {
                    $(loadList()).fadeIn("slow");
                }, 2000);
                $("html, body").animate({
                    scrollTop: 0
                }, 600);
            }
        });
    });

   


    $('.only_numbers').keyup(function(e)
    {
        if (/\D/g.test(this.value))
        {
            // Filter non-digits from input value.
            this.value = this.value.replace(/\D/g, '');
        }
    });

    $(".float_numbers").keyup(function() {
        var $this = $(this);
        $this.val($this.val().replace(/[^\d.]/g, ''));
    });

    $('.delete_btn').attr('disabled', 'disabled');

    $('.checkboxes').change(function () {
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
            $('#delivery_status').removeAttr('disabled');
        } else {
            $(this).attr("checked", false);
            if(sList == false) {
                $('.delete_btn').attr('disabled', 'disabled');
                 $('#delivery_status').attr('disabled', 'disabled');
                
            }
        }
        $.uniform.update(set);
    });

    $(function() {
        $(".multiselect").multiselect();
    });

    $.fn.multiselect = function() {
        $(this).each(function() {
            var checkboxes = $(this).find(".select_fees");
            checkboxes.each(function() {
                var checkbox = $(this);
                // Highlight pre-selected checkboxes
                if (checkbox.prop("checked"))
                    checkbox.parent().addClass("multiselect-on");

                // Highlight checkboxes that the user selects
                checkbox.click(function() {
                    if (checkbox.prop("checked"))
                        checkbox.parent().addClass("multiselect-on");
                    else
                        checkbox.parent().removeClass("multiselect-on");
                });
            });
        });
    };

    $('#general_table .group-checkable').change(function () {
        var set = $(this).attr("data-set");
        var checked = $(this).is(":checked");
        $(set).each(function () {
            if (checked) {
                $(this).attr("checked", true);
                $('.delete_btn').removeAttr('disabled');
                 $('#delivery_status').removeAttr('disabled');
                // $(this).parents('tr').addClass("active");
            } else {
                $(this).attr("checked", false);
                $('.delete_btn').attr('disabled', 'disabled');
                $('#delivery_status').attr('disabled', 'disabled');
               
                // $(this).parents('tr').removeClass("active");
            }
        });
        $.uniform.update(set);
    });


    $('.status_changed').on('change', function() {
        var this_obj = $(this);
        var status_val = this_obj.val();
        var model = this_obj.attr('data-model');
        var current_id = this_obj.attr('data-id');

        $.ajax({
            type: "POST",
            url: REQUEST_URL+'Department/changed_status/'+current_id,
            data: 'model='+model+'&status='+status_val,
            dataType: "html",
            beforeSend: function(){
                Metronic.blockUI({target: $(this_obj).parents('.form-horizontal'), iconOnly: false});
            },
            success: function(result) {
                if(result == 1) {
                    window.location.reload();
                }
            },
            complete : function (){

                Metronic.unblockUI($(this_obj).parents('.form-horizontal'));
            },
            error : function (xhr, textStatus, errorThrown) {
                //other stuff
            }

        });
    });

    $('.approve_status_changed').on('change', function() {
        var this_obj = $(this);
        var status_val = this_obj.val();
        var model = this_obj.attr('data-model');
        var current_id = this_obj.attr('data-id');

        $.ajax({
            type: "POST",
            url: REQUEST_URL+'Department/changed_approve_status/'+current_id,
            data: 'model='+model+'&status='+status_val,
            dataType: "html",
            beforeSend: function(){
                Metronic.blockUI({target: $(this_obj).parents('.form-horizontal'), iconOnly: false});
            },
            success: function(result) {
                if(result == 1) {
                    window.location.reload();
                }
            },
            complete : function (){

                Metronic.unblockUI($(this_obj).parents('.form-horizontal'));
            },
            error : function (xhr, textStatus, errorThrown) {
                //other stuff
            }

        });
    });



    window.setTimeout(function() {
        $('.alert').hide('slow');
    }, 3000);


    $('.add_new_feature').on('click', function() {

        var feature_block = $('.hidefeaturesection').html();

        $(this).before(feature_block);

    });

    $('body').on('click', 'a.delete_feature_section', function() {
        $(this).parent().parent().remove();
    });

    $('.add_new_standard_specification').on('click', function() {

        var standard_specification_block = $('.hidestandardspecification').html();

        $(this).before(standard_specification_block);

    });

    $('body').on('click', 'a.delete_standard_specification', function() {
        $(this).parent().parent().remove();
    });

    $('.add_new_technical_specification').on('click', function() {

        var technical_specification_block = $('.hidetechnicalspecification').html();

        $(this).before(technical_specification_block);

    });

    $('body').on('click', 'a.delete_technical_specification', function() {
        $(this).parent().parent().remove();
    });
	
	  $('.add_new_extra_hq').on('click', function() {

        var extra_hq_block = $('.hidehqextra').html();

        $(this).before(extra_hq_block);

    });

    $('body').on('click', 'a.delete_extra_hq', function() {
        $(this).parent().parent().parent().remove();
        // add_new_opt_edit--;
        //  add_new_opt--;
    });


    var add_new_opt = 0;
    $('.add_new_option').on('click', function() {
        var option_block = $('.hideoption').html();
        $(this).before(option_block);
        var img_html = option_image(add_new_opt);
        $(this).prev().attr("id", "opt_block_"+add_new_opt);
        $("#opt_block_"+add_new_opt).find('.my_group').attr("id", "opt_img_"+add_new_opt);
        $("#opt_img_"+add_new_opt).html(img_html);
        add_new_opt++;
    });

    var add_new_opt_edit = 0;
    var second_click = 0;
    $('.add_new_option_edit').on('click', function() {
        // console.log(add_new_opt_edit);
        if(second_click == 0) {
            add_new_opt_edit = $('.add_option_block').attr("id");
            second_click++;
        }
        var option_block = $('.hideoption').html();
        $(this).before(option_block);
        var img_html = option_image(add_new_opt_edit);
        $(this).prev().attr("id", "opt_block_"+add_new_opt_edit);
        $("#opt_block_"+add_new_opt_edit).find('.my_group').attr("id", "opt_img_"+add_new_opt_edit);
        $("#opt_img_"+add_new_opt_edit).html(img_html);
        add_new_opt_edit++;
    });

    $('body').on('click', 'a.delete_option', function() {
        $(this).parent().parent().parent().parent().remove();
        // add_new_opt_edit--;
        //  add_new_opt--;
    });

    $('.add_new_image').on('click', function() {

        var image_block = $('.hideimage').html();

        $(this).before(image_block);

    });

    $('body').on('click', 'a.delete_image', function() {
        $(this).parent().parent().remove();
    });


    $(".start_date").datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true
    }).on('changeDate', function (selected) {
        var startDate = new Date(selected.date.valueOf());
        $('.end_date').datepicker('setStartDate', startDate);

    }).on('clearDate', function (selected) {
        $('.end_date').datepicker('setStartDate', null);

    });

    $(".end_date").datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true
    }).on('changeDate', function (selected) {
        var endDate = new Date(selected.date.valueOf());
        $('.start_date').datepicker('setEndDate', endDate);

    }).on('clearDate', function (selected) {
        $('.start_date').datepicker('setEndDate', null);

    });

    $("#OfferOfferType").change(function () {
        var offerTypeId = this.value;

        if(offerTypeId == 1)
        {
            $('.fixedsection').hide();
            $('.discountsection').hide();

            $('.productsection').show();
        }
        else if(offerTypeId == 2)
        {
            $('.productsection').hide();
            $('.discountsection').hide();

            $('.fixedsection').show();
        }
        else if(offerTypeId == 3)
        {
            $('.productsection').hide();
            $('.fixedsection').hide();

            $('.discountsection').show();
        }

    });


    $('button[data-event=\'showImageDialog\']').attr('data-toggle', 'image').removeAttr('data-event');

    $(document).delegate('button[data-toggle=\'image\']', 'click', function() {
        $('#modal-image').remove();

        $(this).parents('.note-editor').find('.note-editable').focus();

        $.ajax({
            url: JS_SITEURL+'FileManager/?index',
            dataType: 'html',
            beforeSend: function() {
                $('#button-image i').replaceWith('<i class="fa fa-circle-o-notch fa-spin"></i>');
                $('#button-image').prop('disabled', true);
            },
            complete: function() {
                $('#button-image i').replaceWith('<i class="fa fa-upload"></i>');
                $('#button-image').prop('disabled', false);
            },
            success: function(html) {
                $('body').append('<div id="modal-image" class="modal">' + html + '</div>');

                $('#modal-image').modal('show');
            }
        });
    });

    // Image Manager
    $(document).delegate('a[data-toggle=\'image\']', 'click', function(e) {
        e.preventDefault();

        var element = this;

        $(element).popover({
            html: true,
            placement: 'right',
            trigger: 'manual',
            content: function() {
                return '<button type="button" id="button-image" class="btn btn-primary"><i class="fa fa-pencil"></i></button> <button type="button" id="button-clear" class="btn btn-danger"><i class="fa fa-trash-o"></i></button>';
            }
        });

        $(element).popover('toggle');

        $('#button-image').on('click', function() {
            $('#modal-image').remove();

            $.ajax({
                url: JS_SITEURL+'FileManager/?index' + '&target=' + $(element).parent().find('input').attr('id') + '&thumb=' + $(element).attr('id'),
                dataType: 'html',
                beforeSend: function() {
                    $('#button-image i').replaceWith('<i class="fa fa-circle-o-notch fa-spin"></i>');
                    $('#button-image').prop('disabled', true);
                },
                complete: function() {
                    $('#button-image i').replaceWith('<i class="fa fa-upload"></i>');
                    $('#button-image').prop('disabled', false);
                },
                success: function(html) {
                    $('body').append('<div id="modal-image" class="modal">' + html + '</div>');

                    $('#modal-image').modal('show');
                }
            });

            $(element).popover('hide');
        });

        $('#button-clear').on('click', function() {
            $(element).find('img').attr('src', $(element).find('img').attr('data-placeholder'));

            $(element).parent().find('input').attr('value', '');

            $(element).popover('hide');
        });
    });


});

function resetForm(myFormId)
{
    var myForm = document.getElementById(myFormId);

    for (var i = 0; i < myForm.elements.length; i++)
    {
        if ('submit' != myForm.elements[i].type && 'reset' != myForm.elements[i].type)
        {
            myForm.elements[i].checked = false;
            myForm.elements[i].value = '';
            myForm.elements[i].selectedIndex = 0;
        }
    }
}

// Autocomplete */
(function($) {
    $.fn.autocomplete = function(option) {
        return this.each(function() {
            this.timer = null;
            this.items = new Array();

            $.extend(this, option);

            $(this).attr('autocomplete', 'off');

            // Focus
            $(this).on('focus', function() {
                this.request();
            });

            // Blur
            $(this).on('blur', function() {
                setTimeout(function(object) {
                    object.hide();
                }, 200, this);
            });

            // Keydown
            $(this).on('keydown', function(event) {
                switch(event.keyCode) {
                    case 27: // escape
                        this.hide();
                        break;
                    default:
                        this.request();
                        break;
                }
            });

            // Click
            this.click = function(event) {
                event.preventDefault();

                value = $(event.target).parent().attr('data-value');

                if (value && this.items[value]) {
                    this.select(this.items[value]);
                }
            }

            // Show
            this.show = function() {
                var pos = $(this).position();

                $(this).siblings('ul.dropdown-menu').css({
                    top: pos.top + $(this).outerHeight(),
                    left: pos.left
                });

                $(this).siblings('ul.dropdown-menu').show();
            }

            // Hide
            this.hide = function() {
                $(this).siblings('ul.dropdown-menu').hide();
            }

            // Request
            this.request = function() {
                clearTimeout(this.timer);

                this.timer = setTimeout(function(object) {
                    object.source($(object).val(), $.proxy(object.response, object));
                }, 200, this);
            }

            // Response
            this.response = function(json) {
                html = '';

                if (json.length) {
                    for (i = 0; i < json.length; i++) {
                        this.items[json[i]['value']] = json[i];
                    }

                    for (i = 0; i < json.length; i++) {
                        if (!json[i]['category']) {
                            html += '<li data-value="' + json[i]['value'] + '"><a href="#">' + json[i]['label'] + '</a></li>';
                        }
                    }

                    // Get all the ones with a categories
                    var category = new Array();

                    for (i = 0; i < json.length; i++) {
                        if (json[i]['category']) {
                            if (!category[json[i]['category']]) {
                                category[json[i]['category']] = new Array();
                                category[json[i]['category']]['name'] = json[i]['category'];
                                category[json[i]['category']]['item'] = new Array();
                            }

                            category[json[i]['category']]['item'].push(json[i]);
                        }
                    }

                    for (i in category) {
                        html += '<li class="dropdown-header">' + category[i]['name'] + '</li>';

                        for (j = 0; j < category[i]['item'].length; j++) {
                            html += '<li data-value="' + category[i]['item'][j]['value'] + '"><a href="#">&nbsp;&nbsp;&nbsp;' + category[i]['item'][j]['label'] + '</a></li>';
                        }
                    }
                }

                if (html) {
                    this.show();
                } else {
                    this.hide();
                }

                $(this).siblings('ul.dropdown-menu').html(html);
            }

            $(this).after('<ul class="dropdown-menu"></ul>');
            $(this).siblings('ul.dropdown-menu').delegate('a', 'click', $.proxy(this.click, this));

        });
    }
})(window.jQuery);

$('#CategoryPath').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Category/SearchCategory/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                json.unshift({
                    id: 0,
                    name: '--- None ---'
                });

                response($.map(json, function(item) {
                    return {
                        value: item['id'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('#CategoryPath').val(item['label']);
        $('#CategoryParentId').val(item['value']);
    }
});

$('#ProductPath').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Category/SearchCategory/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                json.unshift({
                    id: 0,
                    name: '--- None ---'
                });

                response($.map(json, function(item) {
                    return {
                        value: item['id'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {

        $('input[name=\'path\']').val('');

        $('#product-category' + item['value']).remove();

        $('#product-category').html('<div id="product-category' + item['value'] + '"><i class="fa fa-minus-circle"></i> ' + item['label'] + '<input type="hidden" name="data[Product][category_id]" value="' + item['value'] + '" /></div>');

    }
});

$('#product-category').delegate('.fa-minus-circle', 'click', function() {
    $(this).parent().remove();
});


$('#ProductName').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Product/SearchProductName/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                json.unshift({
                    id: 0,
                    name: '--- None ---'
                });

                response($.map(json, function(item) {
                    return {
                        value: item['name'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('#ProductName').val(item['label']);
        $('#ProductProductName').val(item['value']);
    }
});


$('#ProductCode').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Product/SearchProductCode/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                json.unshift({
                    id: 0,
                    name: '--- None ---'
                });

                response($.map(json, function(item) {
                    return {
                        value: item['name'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('#ProductCode').val(item['label']);
        $('#ProductProductCode').val(item['value']);
    }
});


$('#UserFirmName').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'User/SearchFirmName/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {          

                response($.map(json, function(item) {
                    return {
                        value: item['name'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('#UserFirmName').val(item['label']);
        $('#UserFirmNameFilter').val(item['value']);
    }
});

$('#UserDistributorName').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'User/SearchDistributorName/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                response($.map(json, function(item) {
                    return {
                        value: item['name'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('#UserDistributorName').val(item['label']);
        $('#UserDistributorNameHidden').val(item['value']);
    }
});


$('#SchemeBuyProd').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Product/SearchProduct/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                response($.map(json, function(item) {
                    return {
                        value: item['id'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('input[name=\'buy_prod\']').val('');

        $('#SchemeBuyProd').val(item['label']);

        $('#buy-product' + item['value']).remove();

        $('#buy-product').html('<div id="buy-product' + item['value'] + '"><i class="fa fa-minus-circle"></i> ' + item['label'] + '<input type="hidden" name="data[Scheme][buy_prod_id]" value="' + item['value'] + '" /></div>');
    }
});


$('#SchemeGetProd').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Product/SearchProduct/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                response($.map(json, function(item) {
                    return {
                        value: item['id'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('input[name=\'get_prod\']').val('');

        $('#SchemeGetProd').val(item['label']);

        $('#get-product' + item['value']).remove();

        $('#get-product').html('<div id="get-product' + item['value'] + '"><i class="fa fa-minus-circle"></i> ' + item['label'] + '<input type="hidden" name="data[Scheme][get_prod_id]" value="' + item['value'] + '" /></div>');
    }
});


$('#OfferProduct').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Product/SearchProduct/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                response($.map(json, function(item) {
                    return {
                        value: item['id'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('#OfferProduct').val(item['label']);
        $('#OfferOfferProduct').val(item['value']);
    }
});

$('#TimeLimitOfferProduct').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Product/SearchProductName/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                response($.map(json, function(item) {
                    return {
                        value: item['id'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('#TimeLimitOfferProduct').val('');

        $('#product' + item['value']).remove();

        $('#product').append('<div id="product' + item['value'] + '"><i class="fa fa-minus-circle"></i> ' + item['label'] + '<input type="hidden" name="product_id[]" value="' + item['value'] + '" /></div>');
    }
});

    $(".start_time").datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true
    }).on('changeDate', function (selected) {
        var startDate = new Date(selected.date.valueOf());
        $('.end_time').datepicker('setStartDate', startDate);
    }).on('clearDate', function (selected) {
        $('.end_time').datepicker('setStartDate', null);
    });

    $(".end_time").datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true
    }).on('changeDate', function (selected) {
        var endDate = new Date(selected.date.valueOf());
        $('.start_time').datepicker('setEndDate', endDate);

    }).on('clearDate', function (selected) {
        $('.start_time').datepicker('setEndDate', null);

    });
	
	$('.party_code').on('change', function() {
    var this_obj = $(this);
    var party_val = this_obj.val();

    $.ajax({
        type: "POST",
        url: REQUEST_URL+'Order/tfat_order/'+party_val,
        //data: 'party_id='+party_val,
        dataType: 'html',
        beforeSend: function(){
            Metronic.blockUI({target: $('.page-content'), iconOnly: false});
        },
        success: function(html) {
            $('.list').html(html);
        },
        complete : function (){
            Metronic.unblockUI($('.page-content'));
        },
        error : function (xhr, textStatus, errorThrown) {
            //other stuff
        }

    });
});

$('.ledger_code').on('change', function() {
    var this_obj = $(this);
    var ledger_val = this_obj.val();

    $.ajax({
        type: "POST",
        url: REQUEST_URL+'Order/tfat_ledger/'+ledger_val,
        dataType: 'html',
        beforeSend: function(){
            Metronic.blockUI({target: $('.page-content'), iconOnly: false});
        },
        success: function(html) {
            $('.list').html(html);
        },
        complete : function (){
            Metronic.unblockUI($('.page-content'));
        },
        error : function (xhr, textStatus, errorThrown) {
            //other stuff
        }

    });
});

$('.outstanding_code').on('change', function() {
    var this_obj = $(this);
    var outstand_val = this_obj.val();

    $.ajax({
        type: "POST",
        url: REQUEST_URL+'Order/tfat_outstanding/'+outstand_val,
        dataType: 'html',
        beforeSend: function(){
            Metronic.blockUI({target: $('.page-content'), iconOnly: false});
        },
        success: function(html) {
            $('.list').html(html);
        },
        complete : function (){
            Metronic.unblockUI($('.page-content'));
        },
        error : function (xhr, textStatus, errorThrown) {
            //other stuff
        }

    });
});

$('#verify_btn').on('click', function(event) {
    var verify_id = $(this).attr('data-value');
    $.ajax({
        type: "POST",
        url: REQUEST_URL+'ProductRegistration/is_verify/'+verify_id,
        dataType: 'html',
        beforeSend: function(){
            Metronic.blockUI({target: $('.portlet-body'), iconOnly: false});
        },
        success: function(result) {
            if(result == 1) {
                window.location.reload();
            }
        },
        complete : function (){
            Metronic.unblockUI($('.portlet-body'));
        },
        error : function (xhr, textStatus, errorThrown) {
            //other stuff
        }

    });
});


$('#product').delegate('.fa-minus-circle', 'click', function() {
    $(this).parent().remove();
});

function addFeatureSection(e)
{

    var feature_html = $('.hidefeaturesection').html();
    $(this).before(feature_html);
}

function uploadChange(){
    $('#ProductAdminIndexForm button[type="submit"]').click();
}

function uploadServiceCenter(){
    $('#ServiceCenterAdminIndexForm button[type="submit"]').click();
}

function uploadRetailer(){
    $('#RetailerAdminIndexForm button[type="submit"]').click();
}

function uploadCustomers(){
    $('#UserAdminIndexForm button[type="submit"]').click();
}

function printDiv(divName) {
    var printContents = document.getElementById(divName).innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;

    window.print();

    document.body.innerHTML = originalContents;

    window.location.reload();
}