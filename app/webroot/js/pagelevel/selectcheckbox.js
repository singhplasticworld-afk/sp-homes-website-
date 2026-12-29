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