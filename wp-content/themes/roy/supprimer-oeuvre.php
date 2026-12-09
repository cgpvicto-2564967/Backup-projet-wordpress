<?php
/**
 * Page d'accueil.
 * @author Nicolas Roy
 */

require_once "../../../wp-load.php";
global $wpdb;

// les variables de session seront initialisées à true seulement si tous les tests sont réussis
$_SESSION['nroy_suppression_item_reussie'] = false;
$_SESSION['nroy_nonce_lien_valide'] = false;

$id = $_GET['id'];

// Exemple : vérification en dehors du code ci-dessous (à insérer dans la logique)
if (!wp_verify_nonce($_GET['_wpnonce'], 'supprimer_oeuvre_'.$id)) {
    $_SESSION['nroy_erreur_mise_a_jour_item'] = 'Nonce invalide.';
    wp_redirect(admin_url('admin.php?page=nroy_gestion'));
    exit;
}

$_SESSION['nroy_nonce_lien_valide'] = true;

$table_oeuvres = $wpdb->prefix . 'nroy_oeuvres';


// Pour la suppression de la photo qui était raccordée à cet oeuvre
$cheminPhoto = $wpdb->get_var("SELECT photo FROM $table_oeuvres WHERE id = ".$id);


if ( $wpdb->delete($table_oeuvres, [ 'id' => $id ] ) ) {
    $_SESSION['nroy_suppression_item_reussie'] = true;
} else {
//    monprefixe_log_debug( $wpdb->last_error );
}


// Morceau de code généré par IA pour supprimer la photo rattachée à l'item.
if ($_SESSION['nroy_suppression_item_reussie'] &&
    !empty($cheminPhoto) &&
    is_file(ABSPATH . $cheminPhoto)) {
    unlink(ABSPATH . $cheminPhoto);
}
// Fin du morceau généré par IA


$url_retour = admin_url( "admin.php?page=nroy_gestion" );

wp_redirect( $url_retour );
