(function($) {
    "use strict";

    // Initialisation des paramètres du thème
    new dezSettings({
        typography: "roboto",
        version: "light",
        layout: "Vertical",
        headerBg: "color_8",
        navheaderBg: "color_8",
        sidebarBg: "color_8",
        sidebarStyle: "full",
        sidebarPosition: "fixed",
        headerPosition: "fixed",
        containerLayout: "full",
        direction: "ltr"
    }); 

    // Initialisation du MetisMenu pour le sidebar
    if ($("#menu").length) {
        $("#menu").metisMenu();
    }

    // Détection du clic sur le bouton toggle du sidebar (pour mobile)
    $(".nav-control").on("click", function() {
        $("#main-wrapper").toggleClass("menu-toggle");
    });

    // Animation pour les flèches des sous-menus
    $(".has-arrow").on("click", function() {
        $(this).parent().find(".collapse").collapse('toggle');
    });

    // Active le scroll si le sidebar est long
    if ($(".deznav-scroll").length) {
        $(".deznav-scroll").slimscroll({
            height: "100%",
            position: "right",
            size: "5px",
            color: "#ccc",
            wheelStep: 10
        });
    }

})(jQuery);
