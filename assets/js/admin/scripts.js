/*!
    * Start Bootstrap - SB Admin v7.0.7 (https://startbootstrap.com/template/sb-admin)
    * Copyright 2013-2023 Start Bootstrap
    * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-sb-admin/blob/master/LICENSE)
    */
    // 
// Scripts
// 

window.addEventListener('DOMContentLoaded', event => {

    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    const layoutContent = document.body.querySelector('#layoutSidenav_content');
    const sidebarLinks = document.body.querySelectorAll('#layoutSidenav_nav .sidebar-link');

    const closeMobileSidebar = () => {
        if (window.innerWidth <= 767 && document.body.classList.contains('sb-sidenav-toggled')) {
            document.body.classList.remove('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', 'false');
        }
    };

    if (sidebarToggle) {
        // Uncomment Below to persist sidebar toggle between refreshes
        // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        //     document.body.classList.toggle('sb-sidenav-toggled');
        // }
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
    }

    if (layoutContent) {
        layoutContent.addEventListener('click', closeMobileSidebar);
    }

    sidebarLinks.forEach(link => {
        link.addEventListener('click', closeMobileSidebar);
    });

    window.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeMobileSidebar();
        }
    });

});
