<?php
// VARIABLE DE DÉVELOPPEMENT POUR AFFICHER À LA CONSOLE CE QUI SE PRODUIT.
// À METTRE À FALSE LORSQUE FINI DE DÉVELOPPER POUR NE PAS AFFICHER AUX
// HACKERS DANS LE BROWSER CLIENT TOUT CE QUI SE PASSE AU BACKEND
$DEV = false;

// Chargement des fonctionnalités WordPress nécessaires
require_once "../../../wp-load.php";

if ($DEV){
    console_log("Test fonctionnes. Appeler console_log() pour print à la console.");
}

// *** protection XSS ******************************************************************
foreach ($_POST as $cle => $valeur) {
    $_POST[$cle] = htmlspecialchars($valeur, ENT_QUOTES);
}

// *** initialisation des variables pour clarifier le code *****************************
$nomComplet = $_POST['nomComplet'];
$courriel = $_POST['courriel'];
$telephone = $_POST['telephone'];
$message = $_POST['message'];

// Tester si le data du formulaire se rends (OK)
if ($DEV){
    console_log($nomComplet);
    console_log($courriel);
    console_log($telephone);
    console_log($message);}



// *** validations côté serveur ********************************************************
$messageErreur = '';
// Validation des champs obligatoires:
if ('' == $nomComplet) {
    $messageErreur .= __('- Veuillez entrer votre nom (champ requis).<br>', "nroy-localisation");}
// format attendu : champs obligatoires
if ('' == $courriel) {
    $messageErreur .= __('- Veuillez entrer votre courriel (champ requis).<br>', "nroy-localisation");}
// format attendu : champs obligatoires
if ('' == $message) {
    $messageErreur .= __('- Veuillez inscrire votre message. (champ requis)<br>', "nroy-localisation");}

// Validation de la longueur des inputs de l'utilisateur:
if (mb_strlen($nomComplet) > 63) {
    $messageErreur .= __('- Votre nom ne doit pas comporter plus de 63 caractères.<br>', "nroy-localisation");}
if (mb_strlen($courriel) > 127) {
    $messageErreur .= __('- Votre courriel ne doit pas comporter plus de 127 caractères.<br>', "nroy-localisation");}
if (mb_strlen($telephone) > 15) {
    $messageErreur .= __('- Votre numéro de téléphone ne doit pas comporter plus de 15 caractères.<br>', "nroy-localisation");}
if (mb_strlen($message) > 1023) {
    $messageErreur .= __('- Votre message ne doit pas comporter plus de 1023 caractères.<br>', "nroy-localisation");}

// Validation du courriel
$courriel = filter_var($courriel, FILTER_SANITIZE_EMAIL);   // on commence par enlever les caractères non acceptés
if (!filter_var( $courriel, FILTER_VALIDATE_EMAIL)) {
    $messageErreur .= __('- Le courriel n\'est pas valide. Il doit être au format unnom@undomaine.uneextension.<br> &nbsp; &nbsp; Il doit comporter un seul caractère @.<br> &nbsp; &nbsp; Ce caractère doit être suivi d\'un nom de domaine qui contient au moins un point puis une extension.<br> &nbsp; &nbsp; Les caractères spéciaux ne sont pas acceptés.<br>', "nroy-localisation");}

// Validation du téléphone
if(!preg_match("/^[0-9]{3} [0-9]{3}-[0-9]{4}$/", $telephone) &&
    ($telephone != "")) {
    $messageErreur .= __('- Le téléphone n\'est pas valide. Il doit être au format 999 999-9999.<br>');}

// Si il y a des erreurs, les afficher à l'utilisateur
if ('' != $messageErreur) {
    $_SESSION['messageErreur'] = $messageErreur;

    // Fonction de ChatGPT pour revenir au formulaire (fait plusieurs heures que j'essaie...)
    // Fais une nouvelle requête pour aller à la page du formulaire (ce que <script>history.go(-1);</script> ne faisait pas donc les messages d'erreur ne s'affichaient pas...)
    echo '<script>window.location.replace(' . wp_json_encode($_SESSION['urlFormulaire']) . ');</script>';
    exit;
}
else {
    // enregistrement des données avec mécanisme pour indiquer à l'usager si l'enregistrement a fonctionné

    // S'assurer de la création de la table
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();
    $nom_table_messages = $wpdb->prefix . 'nroy_messages';
    $sql_table_messages = "CREATE TABLE $nom_table_messages (
    id bigint(20) unsigned NOT NULL auto_increment,
    nomComplet VARCHAR(63) NOT NULL,
    courriel VARCHAR(127) NOT NULL,
    telephone VARCHAR(15),
    message VARCHAR(1023) NOT NULL,
    date DATETIME NOT NULL,
    adresseIp VARCHAR(15) NOT NULL,
    PRIMARY KEY  (id)
) $charset_collate;";
    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql_table_messages );

    $visitor_ip = $_SERVER['REMOTE_ADDR'];
    // Abstraction current_time('mysql') fournie par l'IA
    $dateTimeMaintenant = current_time('mysql');

    $resultat = $wpdb->insert(
        $nom_table_messages,
        [
            'nomComplet' => $nomComplet,
            'courriel' => $courriel,
            'telephone' => $telephone,
            'message'  => $message,
            'date' => $dateTimeMaintenant,
            'adresseIp' => $visitor_ip
        ],
        [
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s'
        ]
    );
    $erreur_sql = $wpdb->last_error;
    if ($resultat === false){
        $_SESSION['messageErreur'] = __("Il semble y avoir eu une erreur lors de l'envoi de votre message.", "nroy-localisation");
        echo '<script>window.location.replace(' . wp_json_encode($_SESSION['urlFormulaire']) . ');</script>';
        exit;
    }
    else {
        $messageCourriel =
            "Nom complet : " . $nomComplet . "\n" .
            "Courriel : " . $courriel . "\n" .
            "Telephone : " . $telephone . "\n" .
            "Date : " . $dateTimeMaintenant . "\n" .
            "Adresse IP : " . $visitor_ip . "\n" .
            "Message : " . $message . "\n";

        $headers[] = "Reply-To: <$courriel>";
        $envoi_reussi = wp_mail( "wp2564967@gmail.com", "Message Utilisateur", $messageCourriel, $headers );

        if (!$envoi_reussi) {
            $_SESSION['messageErreur'] = __("Erreur lors de l'envoi du courriel.", "nroy-localisation");
            echo '<script>window.location.replace(' . wp_json_encode($_SESSION['urlFormulaire']) . ');</script>';
            exit;
        }
    }

    $_SESSION['messageSucces'] = __("Votre message a été envoyé avec succès!", "nroy-localisation");
    $url_retour = get_site_url();
    wp_redirect($url_retour);
}


