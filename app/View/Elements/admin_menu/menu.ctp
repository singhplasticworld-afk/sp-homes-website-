<script type="text/javascript">
    $(document).ready(function(){
        var option_type =  <?php echo $this->request->data['Menu']['content_type']; ?>;
        console.log(option_type);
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

</script>