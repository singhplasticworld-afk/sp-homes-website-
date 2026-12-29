var ComponentsFormTools = function () {
  
    var handleTagsInput = function () {
        if (!jQuery().tagsInput) {
            return;
        }
        $('#tags_1').tagsInput({
            width: 'auto',
            'onAddTag': function () {
                //alert(1);
            },
        });
        $('#tags_2').tagsInput({
            width: 300
        });
    }
   
    return {
        //main function to initiate the module
        init: function () {
           
            handleTagsInput();
          
        }
    };

}();