<?php
// Chargement des fonctionnalités WordPress nécessaires
require_once "../../../wp-load.php";

// Vérification du nonce
if (!isset($_POST['nroy_nonce']) ||
    !wp_verify_nonce($_POST['nroy_nonce'], 'nroy_ajout_oeuvre'))
{
    exit;
}

// TRAITER LE FORMULAIRE:
// 1. Faire les checks et si ça fonctionnes pas, renvoyer à la page d'insertion et afficher ce qu'il faut corriger
// 2. Déplacer la photo au bon dossier en fonction de sa catégorie
// 3. Faire l'insertion SQL du nouvel item

// *** protection XSS ******************************************************************
foreach ($_POST as $cle => $valeur) {
    $_POST[$cle] = htmlspecialchars($valeur, ENT_QUOTES);
}

// *** initialisation des variables pour clarifier le code *****************************
// 1 = Personnage       |       2 = Objet       |       3 = Environnement
$categorie = $_POST['ajout_item_categorie'];
$nom = $_POST['ajout_item_nom'];
$description = $_POST['ajout_item_description'];
// Aide de l'IA pour $_FILES à la place de $_POST
$photo = $_FILES['ajout_item_photo'];

// *** validations côté serveur ********************************************************
$messageErreur = '';

if (($categorie == '') ||
    ($nom == '') ||
    ($description == '') ||
    // Abstraction de l'erreur de téléversement fournie par IA
    ($photo['error'] != UPLOAD_ERR_OK)){
    $messageErreur .= __("ERREUR: Tous les champs de l'insertion d'un oeuvre doit contenir une valeur.", "nroy-localisation");
}

// Si un des champs ne contient pas une valeur:
if ('' != $messageErreur)
{
    // Mettre variable de session avec valeur d'erreur, retourner à la page précédente, arreter l'execution de ce fichier
    $_SESSION['nroy_erreur_sql'] = $messageErreur;
    // https://akua.ca/cours/web2/programmation/tableau-bord-crud-modif-enregistrer/?h=wp_redirect#8-redirection-vers-la-page-dadministration
    // nroy_gestion est le slug dans le fichier tableau_de_bord_menus.php -> reload cette page (abstraction wordpress)
    $url_retour = admin_url('admin.php?page=nroy_gestion');
    wp_redirect($url_retour);
    exit;
}

// Déplacement de l'image dans le bon dossier
switch ($categorie)
{
    case 1: $dossier = "Personnages"; break;
    case 2: $dossier = "Objets"; break;
    case 3: $dossier = "Environnements"; break;
}
// abstraction "basename" fournie par l'IA
$cheminPhoto = "assets/Oeuvres/" . $dossier . "/" . basename($photo['name']);
// abstractions "move_uploaded_file" et 'tmp_name' fournies par l'IA
// ABSPATH -> https://akua.ca/cours/web2/programmation/fonctions-wp/?h=abspath#urls-et-chemins
move_uploaded_file(
    $photo['tmp_name'],
    ABSPATH . $cheminPhoto
);

// Insert dans la table
global $wpdb;
$nom_table_oeuvres = $wpdb->prefix . 'nroy_oeuvres';
$resultat = $wpdb->insert(
    $nom_table_oeuvres,
    [
        'nom' => $nom,
        'description' => $description,
        'photo' => $cheminPhoto,
        'categorie_id' => $categorie
    ],
    [
        '%s',
        '%s',
        '%s',
        '%d'
    ]
);
$erreur_sql = $wpdb->last_error;
if ($resultat === false)
{
    $_SESSION['nroy_erreur_sql'] = __("Erreur lors de l'ajout de l'item.", "nroy-localisation");
}
else
{
    $_SESSION['nroy_message_succes'] = __("Item ajouté avec succès!", "nroy-localisation");
}
$url_retour = admin_url("admin.php?page=nroy_gestion");
wp_redirect($url_retour);
exit;

?>
