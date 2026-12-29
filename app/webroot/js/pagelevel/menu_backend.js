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




function loadList() {
    console.log("sd");
    $.ajax({
        type: 'post',
        url: REQUEST_URL+"Menu/LoadMenu",
        data: 'getmenus=1',
        cache: false,
        success: function (html) {
            $("#menusort").html(html);
            window.location=REQUEST_URL+"Menu/index";
        }
    });
}

$(document).ready(function(){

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

    $('div#menusort').nestedSortable({
        forcePlaceholderSize: true,
        listType: 'ul',
        handle: 'div',
        helper: 'clone',
        items: 'li',
        opacity: .6,
        placeholder: 'placeholder',
        tabSize: 25,
        tolerance: 'pointer',
        toleranceElement: '> div'
    });



});



