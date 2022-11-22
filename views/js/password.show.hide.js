$(document).ready(function(){

    var clicked = 0;
    $(".toggle-password").click(function (e){
        e.preventDefault();

        $(this).toggleClass("toggle-password");
        if (clicked == 0) {
            $(this).html('<span class="material-icons">visibility_off</span>');
            clicked = 1;
        }else{
            $(this).html('<span class="material-icons">visibility</span>');
            clicked = 0;
        }

        var lg = $($(this).attr("toggle"));
        if(lg.attr("type") == "password"){
            lg.attr("type", "text");
        }
        else{
            lg.attr("type", "password");
        }

        var xs = $($(this).attr("for"));
        if(xs.attr("type") == "password"){
            xs.attr("type", "text");
        }
        else{
            xs.attr("type", "password");
        }

    });
});