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


$('#ProductProductName').autocomplete({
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



/*var image_row = 0;

function addImage() {

    html  = '<tr id="image-row' + image_row + '">';
    html += '  <td class="text-left"><a href="" id="thumb-image' + image_row + '"data-toggle="image" class="img-thumbnail"><img src="'+JS_SITEURL+'/files/no_image.png" alt="" title="" data-placeholder="'+JS_SITEURL+'/files/no_image.png" /><input type="hidden" name="gallery_image[' + image_row + '][image]" value="" id="input-image' + image_row + '" /></td>';
    html += '  <td class="text-right"><input type="text" name="gallery_image[' + image_row + '][image_sort_order]" value="" placeholder="Sort Order" class="form-control" /></td>';
    html += '  <td class="text-right"><input type="text" name="gallery_image[' + image_row + '][image_name]" value="" placeholder="Image Name" class="form-control" /></td>';
    html += '  <td class="text-right"><input type="text" name="gallery_image[' + image_row + '][image_detail]" value="" placeholder="Image Detail" class="form-control" /></td>';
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
    html += '  <td class="text-left"><a href="" id="thumb-image' + edit_image_row + '"data-toggle="image" class="img-thumbnail"><img src="'+JS_SITEURL+'/files/no_image.png" alt="" title="" data-placeholder="'+JS_SITEURL+'/files/no_image.png" /><input type="hidden" name="gallery_image[' + edit_image_row + '][image]" value="" id="input-image' + edit_image_row + '" /></td>';
    html += '  <td class="text-right"><input type="text" name="gallery_image[' + edit_image_row + '][image_sort_order]" value="" placeholder="Sort Order" class="form-control" /></td>';
    html += '  <td class="text-right"><input type="text" name="gallery_image[' + edit_image_row + '][image_name]" value="" placeholder="Image Name" class="form-control" /></td>';
    html += '  <td class="text-right"><input type="text" name="gallery_image[' + edit_image_row + '][image_detail]" value="" placeholder="Image Detail" class="form-control" /></td>';
    html += '  <td class="text-left"><button type="button" onclick="$(\'#image-row' + edit_image_row  + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
    html += '</tr>';
    $('#images tbody').append(html);
    $('.edit_add_image').attr('onclick', 'editImage("'+edit_image_rows+'");');

}*/


var image_row_slider_add = 0;
function addHomeSlider() {

    html  = '<tr id="image-row1' + image_row_slider_add + '">';

    html += '  <td class="text-left"><a href="" id="thumb-image' + image_row_slider_add + '"data-toggle="image" class="img-thumbnail"><img src="'+JS_SITEURL+'/files/no_image.png" alt="" title="" data-placeholder="'+JS_SITEURL+'/files/no_image.png" /><input type="hidden" name="slider_images[' + image_row_slider_add + '][slider_image]" value="" id="input-image' + image_row_slider_add + '" /></td>';
    html += '  <td class="text-right"><input type="text" name="slider_images[' + image_row_slider_add + '][slider_sort_order]" value="" placeholder="Sort Order" class="form-control" /></td>';
    html += '  <td class="text-left"><button type="button" onclick="$(\'#image-row1' + image_row_slider_add  + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
    html += '</tr>';
    $('#HomeSlider tbody').append(html);
    image_row_slider_add++;
}

var slider_edit_image_rows = 0;
function editHomeSlider(slider_edit_image_row) {
    if(slider_edit_image_row == 2)
    {
        slider_edit_image_rows = slider_edit_image_row;
    } else if(slider_edit_image_row == 1 && slider_edit_image_rows == 0) {
        slider_edit_image_rows = 1;
    } else if(slider_edit_image_row > 2)
    {
        slider_edit_image_rows = slider_edit_image_row;
    }
    slider_edit_image_rows++;
    html  = '<tr id="image-row1' + slider_edit_image_row + '">';

    html += '  <td class="text-left"><a href="" id="thumb-image' + slider_edit_image_row + '"data-toggle="image" class="img-thumbnail"><img src="'+JS_SITEURL+'/files/no_image.png" alt="" title="" data-placeholder="'+JS_SITEURL+'/files/no_image.png" /><input type="hidden" name="slider_images[' + slider_edit_image_row + '][slider_image]" value="" id="input-image' + slider_edit_image_row + '" /></td>';
    html += '  <td class="text-right"><input type="text" name="slider_images[' + slider_edit_image_row + '][slider_sort_order]" value="" placeholder="Sort Order" class="form-control" /></td>';
    html += '  <td class="text-left"><button type="button" onclick="$(\'#image-row1' + slider_edit_image_row  + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
    html += '</tr>';
    $('#HomeSlider tbody').append(html);
    $('.homeslider_edit_add_image').attr('onclick', 'editHomeSlider("'+slider_edit_image_rows+'");');

}

var image_row_plan_add = 0;
function addplan() {

    html  = '<tr id="image-row2' + image_row_plan_add + '">';
    html += '  <td class="text-right"><input type="text" name="plan_floor_img[' + image_row_plan_add + '][plan_title]" value="" placeholder="Plan Name" class="form-control" /></td>';
    html += '  <td class="text-right"><input type="text" name="plan_floor_img[' + image_row_plan_add + '][plan_content]" value="" placeholder="Plan Detail" class="form-control" /></td>';
    html += '  <td class="text-right"><input type="text" name="plan_floor_img[' + image_row_plan_add + '][plan_sort_order]" value="" placeholder="Sort Order" class="form-control" /></td>';
    /*html += '  <td class="text-right"><input type="checkbox" name="plan_floor_img[' + image_row_plan_add + '][plan_display_more]" value="1" default="" class="form-control"/></td>';*/
    html += '  <td class="text-left"><a href="" id="thumb-image0' + image_row_plan_add + '"data-toggle="image" class="img-thumbnail"><img src="'+JS_SITEURL+'/files/no_image.png" alt="" title="" data-placeholder="'+JS_SITEURL+'/files/no_image.png" /><input type="hidden" name="plan_floor_img[' + image_row_plan_add + '][plan_image]" value="" id="input-image0' + image_row_plan_add + '" /></td>';
    html += '  <td class="text-left"><button type="button" onclick="$(\'#image-row2' + image_row_plan_add  + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
    html += '</tr>';
    $('#Add_Plan tbody').append(html);
    image_row_plan_add++;
}

var plan_edit_image_rows = 0;
function editplan(plan_edit_image_row) {
    if(plan_edit_image_row == 2)
    {
        plan_edit_image_rows = plan_edit_image_row;
    } else if(plan_edit_image_row == 1 && plan_edit_image_rows == 0) {
        plan_edit_image_rows = 1;
    } else if(plan_edit_image_row > 2)
    {
        plan_edit_image_rows = plan_edit_image_row;
    }
    plan_edit_image_rows++;
    html  = '<tr id="image-row2' + plan_edit_image_row + '">';
    html += '  <td class="text-right"><input type="text" name="plan_floor_img[' + plan_edit_image_row + '][plan_title]" value="" placeholder="Plan Name" class="form-control" /></td>';
    html += '  <td class="text-right"><input type="text" name="plan_floor_img[' + plan_edit_image_row + '][plan_content]" value="" placeholder="Plan Detail" class="form-control" /></td>';
    html += '  <td class="text-right"><input type="text" name="plan_floor_img[' + plan_edit_image_row + '][plan_sort_order]" value="" placeholder="Sort Order" class="form-control" /></td>';
    /*html += '  <td class="text-right"><input type="checkbox" name="plan_floor_img[' + plan_edit_image_row + '][plan_display_more]" value="1" class="form-control" /></td>';*/
    html += '  <td class="text-left"><a href="" id="thumb-image0' + plan_edit_image_row + '"data-toggle="image" class="img-thumbnail"><img src="'+JS_SITEURL+'/files/no_image.png" alt="" title="" data-placeholder="'+JS_SITEURL+'/files/no_image.png" /><input type="hidden" name="plan_floor_img[' + plan_edit_image_row + '][plan_image]" value="" id="input-image0' + plan_edit_image_row + '" /></td>';
    html += '  <td class="text-left"><button type="button" onclick="$(\'#image-row2' + plan_edit_image_row  + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
    html += '</tr>';
    $('#planfloor_images tbody').append(html);
    $('.plan_edit_add_image').attr('onclick', 'editplan("'+plan_edit_image_rows+'");');
}


var material_edit_image_rows = 0;
function editMaterial(material_edit_image_row) {
    if(material_edit_image_row == 2)
    {
        material_edit_image_rows = material_edit_image_row;
    } else if(material_edit_image_row == 1 && material_edit_image_rows == 0) {
        material_edit_image_rows = 1;
    } else if(material_edit_image_row > 2)
    {
        material_edit_image_rows = material_edit_image_row;
    }
    material_edit_image_rows++;
    html  = '<tr id="image-row3' + material_edit_image_row + '">';
    html += '  <td class="text-left"><a href="" id="thumb-image00' + material_edit_image_row + '"data-toggle="image" class="img-thumbnail"><img src="'+JS_SITEURL+'/files/no_image.png" alt="" title="" data-placeholder="'+JS_SITEURL+'/files/no_image.png" /><input type="hidden" name="material_mul_image[' + material_edit_image_row + '][image]" value="" id="input-image00' + material_edit_image_row + '" /></td>';
    html += '  <td class="text-right"><input type="text" name="material_mul_image[' + material_edit_image_row + '][sort_order]" value="" placeholder="Sort Order" class="form-control" /></td>';
    html += '  <td class="text-left"><button type="button" onclick="$(\'#image-row3' + material_edit_image_row  + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
    html += '</tr>';
    $('#material_ami_images tbody').append(html);
    $('.material_edit_add_image').attr('onclick', 'editMaterial("'+material_edit_image_rows+'");');
}



function remove_img(selector_id)
{
    console.log(selector_id);
    document.getElementById(selector_id).remove();
}
    
