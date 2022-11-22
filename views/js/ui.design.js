jQuery(document).ready(function($){

    // dropdown menu
    $('.sub-menu-dropdown ul').hide();
    $(".sub-menu-dropdown a").click(function () {
        $(this).parent(".sub-menu-dropdown").children("ul").slideToggle("100");
        $(this).find(".right").toggleClass("fa-caret-up fa-caret-down");
    });

});  
 