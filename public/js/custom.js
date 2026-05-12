$(document).ready(function () {

    // Navbar scroll effect
    $(window).scroll(function () {
        if ($(this).scrollTop() > 50) {
            $('#mainNavbar').addClass('scrolled');
        } else {
            $('#mainNavbar').removeClass('scrolled');
        }
    });

    // Auto hide alerts after 4 seconds
    setTimeout(function () {
        $('.alert-float').fadeOut('slow');
    }, 4000);

});