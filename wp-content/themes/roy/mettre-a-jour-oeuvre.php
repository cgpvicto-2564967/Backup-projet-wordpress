<?php
/**
 * Page d'accueil.
 * @author Nicolas Roy
 */

// https://akua.ca/cours/web2/programmation/tableau-bord-crud-ajout-formulaire/?h=wp_load()#1-chargement-de-wp-loadphp
// wp_load(); cause erreur
require_once "../../../wp-load.php";
global $wpdb;

if (($_POST['nom'] == "") ||
    ($_POST['description'] == "") ||
    ($_POST['categorie_id'] == ""))
{
    $_SESSION['nroy_erreur_mise_a_jour_item'] = 'Les champs de la mise à jour doivent contenir quelque chose.';
    wp_redirect(admin_url('admin.php?page=nroy_gestion'));
    exit;
}

// Exemple : vérification en dehors du code ci-dessous (à insérer dans la logique)
if (!wp_verify_nonce($_POST['_wpnonce'], 'nroy_edit_item')) {
    $_SESSION['nroy_erreur_mise_a_jour_item'] = 'Nonce invalide.';
    wp_redirect(admin_url('admin.php?page=nroy_gestion'));
    exit;
}

// Suppression des slashs (ex: \" ou \\)
$_POST = stripslashes_deep($_POST);

$table_oeuvres = $wpdb->prefix . 'nroy_oeuvres';

$reussite = $wpdb->update(
    $table_oeuvres,
    array(
        'nom'          => $_POST['nom'],
        'categorie_id' => $_POST['categorie_id'],
        'description'  => $_POST['description'],
    ),
    array( 'id' => $_POST['id'] ),
    array(
        '%s',
        '%d',
        '%s',
    ),
    array( '%d' )
);

if ($reussite === false) {
    $_SESSION['nroy_erreur_mise_a_jour_item'] = 'Erreur lors de la mise à jour. Vérifiez les données.';
} else {
    $_SESSION['nroy_mise_a_jour_item_reussie'] = "Mise à jour réussie.";
}

$url_retour = admin_url('admin.php?page=nroy_gestion');
wp_redirect($url_retour);
exit;
