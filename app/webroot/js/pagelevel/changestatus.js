$(document).on("change", "#changestatus", function(){
   
       
        var this_obj = $(this);
        var status_val = this_obj.val();
        var model = this_obj.attr('data-model');
        var current_id = this_obj.attr('data-id');

        $.ajax({
            type: "POST",
            url: REQUEST_URL+'ChangeStatus/changed_status/'+current_id,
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