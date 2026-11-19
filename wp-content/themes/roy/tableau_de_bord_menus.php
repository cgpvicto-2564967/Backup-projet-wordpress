<?php
/**
 * Ajoute l'option principale du menu de gestion du thème.
 *
 * @author Christiane Lagacé <christiane.lagace@hotmail.com>
 *
 * Utilisation : add_action( "admin_menu", "monprefixe_ajouter_menu_tableau_de_bord" );
 */
// LES FONCTIONS DE RAPPEL SE TROUVENT DANS LE FICHIER "tableau_de_bord_pages"
function nroy_ajouter_menu_tableau_de_bord() {
    add_menu_page(
        __( "Mon site - Gestion des items", "nroy-localisation" ), // Titre de la page (barre d'entête)
        __( "Gestion des items", "nroy-localisation" ), // Titre du menu
        "manage_options", // Droits requis (capacité)
        "nroy_gestion", // Slug (URL : /wp-admin/admin.php?page=monprefixe_gestion)
        "nroy_creer_page_gestion" // Fonction de rappel pour afficher la page
    );

    add_submenu_page(
        "nroy_gestion",
        __("Ajouter un item", "mon-domaine-de-localisation"), // Titre de la page (barre d'entête)
        __("Ajouter un item", "mon-domaine-de-localisation"), // Titre du menu
        "manage_options",  // Droits requis (capacité)
        "nroy_ajout", // Slug (URL : /wp-admin/admin.php?page=monprefixe_gestion)
        "nroy_creer_page_ajout" // Fonction de rappel pour afficher la page
    );
}

add_action( "admin_menu", "nroy_ajouter_menu_tableau_de_bord" );
?>
