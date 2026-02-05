$(document).on('click', '#sidebarToggle', function() {
    $('.icon_class').toggleClass('icon_moved');
    $('.title_class').toggleClass('title_hidden');
    $('.sb-sidenav-collapse-arrow').toggleClass('title_hidden');
    $('.nav.sb-sidenav-menu-nested.nav.down .nav-link ').toggleClass('me-0');

    
});
