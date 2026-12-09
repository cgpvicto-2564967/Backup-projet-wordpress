<?php
// Inclure le fichier des shortcodes (code provenant des notes de cours)
// Le nom de l'abstraction fait aucun sense mais ça retournes le chemin du dossier du thème actif
// require_once est l'équivalent de: using en c#, #include en c/c++, import en typescript (aide de chatgpt pour ce commentaire)
require_once get_stylesheet_directory() . '/shortcodes.php';

// Source: https://akua.ca/cours/web2/programmation/bd-ajouter-tables/?h=Ajout+de+tables+personnalis%C3%A9es#fonctionnement-de-dbdelta
//      -> section: "Où placer ce code?"
require_once get_stylesheet_directory() . '/tableau-de-bord-tables.php';

require_once get_stylesheet_directory() . '/tableau_de_bord_menus.php';

require_once get_stylesheet_directory() . '/tableau_de_bord_pages.php';

/**
 * Fonctions à mettre dans le fichier functions.php
 * du dossier de thème enfant.
 *
 * Ceci charge correctement les styles du thème parent et enfant
 */

// Empêcher l'accès direct au fichier
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue les styles du thème parent et enfant
 * Méthode recommandée par WordPress
 */
function charger_styles_theme_enfant() {
    // Obtenir le nom du répertoire du thème parent
    $theme_parent = get_template();

    // Charger le style du thème parent
    wp_enqueue_style(
        $theme_parent . '-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->parent()->get('Version') // Version du thème parent
    );

    // Charger le style du thème enfant (dépend du style parent)
    wp_enqueue_style(
        get_stylesheet() . '-style',
        get_stylesheet_uri(),
        array($theme_parent . '-style'), // Dépendance du style parent
        wp_get_theme()->get('Version') // Version du thème enfant
    );
}

// Hook pour charger les styles avec la bonne priorité
add_action('wp_enqueue_scripts', 'charger_styles_theme_enfant', 15);

/**
 * Version alternative si le thème parent utilise un nom de handle spécifique
 * Décommentez cette fonction si la méthode ci-dessus ne fonctionne pas
 */
/*
function charger_styles_theme_enfant_alternatif() {
    // Charger le style du thème parent avec un handle générique
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css',
        array(),
        filemtime(get_template_directory() . '/style.css') // Timestamp pour le cache
    );

    // Charger le style du thème enfant
    wp_enqueue_style(
        'child-style',
        get_stylesheet_uri(),
        array('parent-style'),
        filemtime(get_stylesheet_directory() . '/style.css') // Timestamp pour le cache
    );
}
add_action('wp_enqueue_scripts', 'charger_styles_theme_enfant_alternatif', 15);
*/

/**
 * Fonction pour vérifier que le thème enfant est correctement configuré
 * Utile pour le débogage
 */
function verifier_theme_enfant() {
    if (is_child_theme()) {
        // Le thème enfant est actif
        $theme_enfant = wp_get_theme();
        $theme_parent = $theme_enfant->parent();

        // Ajouter des informations en commentaire HTML (visible dans le code source)
        echo "\n<!-- Thème enfant actif: " . $theme_enfant->get('Name') . " v" . $theme_enfant->get('Version') . " -->\n";
        echo "<!-- Thème parent: " . $theme_parent->get('Name') . " v" . $theme_parent->get('Version') . " -->\n";
    }
}
add_action('wp_head', 'verifier_theme_enfant');

/**
 * Support pour les fonctionnalités du thème
 * Ajoutez ici les supports nécessaires si le thème parent ne les inclut pas
 */
function support_theme_enfant() {
    // Exemples de supports (décommentez selon vos besoins)
    // add_theme_support('post-thumbnails');
    // add_theme_support('custom-logo');
    // add_theme_support('title-tag');
    // add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
}
add_action('after_setup_theme', 'support_theme_enfant');








/**
 * Fonction de rappel du hook after_setup_theme, exécutée après que le thème ait été initialisé.
 * @author Christiane Lagacé <christiane.lagace@hotmail.com>
 *
 * Utilisation : add_action( 'after_setup_theme', 'monprefixe_apres_initialisation_theme' );
 */
function monprefixe_apres_initialisation_theme() {
// Retirer la balise <meta name="generator">
    remove_action( 'wp_head', 'wp_generator' );
}

add_action( 'after_setup_theme', 'monprefixe_apres_initialisation_theme' );

/**
 * Change l'attribut ?ver des .css et des .js pour utiliser celui de la version de style.css.
 * @author Christiane Lagacé <christiane.lagace@hotmail.com>
 *
 * Utilisation : add_filter( 'style_loader_src', 'monprefixe_attribut_version_style', 9999 );
 *               add_filter( 'script_loader_src', 'monprefixe_attribut_version_style', 9999 );
 * Suppositions critiques : dans l'entête du fichier style.css du thème enfant, le numéro de version
 *                          à utiliser est inscrit à la ligne Version (ex : Version: ...)
 *
 * @return String Url de la ressource, se terminant par ?ver= suivi du numéro de version lu dans style.css
 */
function monprefixe_attribut_version_style( $src ) {
    $version = monprefixe_version_style();
    if ( strpos( $src, 'ver=' . get_bloginfo( 'version' ) ) ) {
        $src = remove_query_arg( 'ver', $src );
        $src = add_query_arg( 'ver', $version, $src );
    }
    return $src;
}

add_filter( 'style_loader_src', 'monprefixe_attribut_version_style', 9999 );
add_filter( 'script_loader_src', 'monprefixe_attribut_version_style', 9999 );

/**
 * Retrouve le numéro de version de la feuille de style.
 * @author Christiane Lagacé <christiane.lagace@hotmail.com>
 *
 * Utilisation : $version = monprefixe_version_style();
 * Suppositions critiques : dans l'entête du fichier style.css du thème enfant, le numéro de version
 *                          à utiliser est inscrit à la ligne Version (ex : Version: ...)
 *
 * @return String Le numéro de version lu dans style.css ou, s'il est absent, le numéro 1.0
 */
function monprefixe_version_style() {
    $default_headers =  array( 'Version' => 'Version' );
    $fichier = get_stylesheet_directory() . '/style.css';
    $data = get_file_data( $fichier, $default_headers );
    if ( empty( $data['Version'] ) ) {
        return "1.0";
    } else {
        return $data['Version'];
    }
}



function fonctionTestDebug() {
    nroy_echo_debug('TEST QUE LE DEBUG FONCTIONNES YOUPI!');
}
add_action('wp_footer', function() {
//    nroy_echo_debug("Ceci est un test dans le footer, bande de
//nerds.");
});
// ATTENTION: les hooks ont besoin d'une fonction anonyme function(){}
// car si on lui passe directement la fonction, il execute la fonction directement...
// Par exemple, voici ce qu'il ne faut pas faire:
// add_action('wp_footer', nroy_echo_debug('test de debug'));


// IA (chatgpt 29-09-2026) dit que le hook à utiliser est wp_head
// Code provenant des notes de cours: https://akua.ca/cours/web2/programmation/hooks-appel/#ce-quil-faut-eviter
function portfolio_3d_favicon() {
    echo '<link rel="icon" href="/assets/favicon/favicon.ico">';
}
add_action("wp_head", "portfolio_3d_favicon");



// Code provenant des notes de cours:
/**
 * Charge les scripts et feuilles de style propres au thème.
 * @author Christiane Lagacé <christiane.lagace@hotmail.com>
 * Utilisation : add_action('wp_enqueue_scripts', 'monprefixe_charger_css_js_web');
 */
function nroy_charger_css_shortcodes()
{
    // Le premier argument est un "handle" qui sert juste à donner un nom pour wordpress
    wp_enqueue_style(
        'nroyshortcodes',
        get_stylesheet_directory_uri() . '/css/shortcodes.css'
    );
}

add_action('wp_enqueue_scripts', 'nroy_charger_css_shortcodes');


/**
 * Bannière permettant d'avertir l'usager qu'une maintenance du site est prévue prochainement.
 * Affiche un message en haut de toutes les pages du site.
 *
 * @author François Mercier
 *
 * Utilisation : add_action( 'wp_body_open', 'monprefixe_avertir_maintenance' );
 */
function monprefixe_avertir_maintenance()
{
    echo '<div class="messagegeneral">Attention: le 29 novembre entre 20h00 et 21h00, le site ne sera pas disponible.</div>';
}

// add_action('wp_body_open', 'monprefixe_avertir_maintenance');

// JE SUIS TANNÉ DE NE PAS POUVOIR CONSOLE.LOG
// Source: https://stackoverflow.com/questions/4323411/how-can-i-write-to-the-console-in-php
function console_log($data) {
    echo "<script>console.log('$data')</script>";
}


/*** Active les variables de session.
 * @author Christiane Lagacé <christiane.lagace@hotmail.com>
 *
 * Utilisation : add_action( 'init', 'monprefixe_session_start', 1 );*/
function nroy_session_start() {
    if ( ! session_id() ) {
        @session_start();}}
add_action( 'init', 'nroy_session_start', 1 );



/**
 * Fonction de test pour le message admin
 * Son ajout au hook "admin_notices" a été mis en commentaire pour désactiver la fonction
 * Mais je la conserve dans le code source pour garder un exemple
 */
function nroy_test_message_admin() {
    echo '<div class="notice notice-info is-dismissible"><p>';
    _e( "Test message admin", 'nroy-localisation' );
    echo '</p></div>';
    echo '<div class="notice notice-info is-dismissible"><p>';
    _e( "Test message admin 2e notice?", 'nroy-localisation' );
    echo '</p></div>';
}
// add_action( 'admin_notices', 'nroy_test_message_admin' );

/**
 * ATTENTION: Ne pas appeler la fonction quand on a un erreur.
 * La fonction est liée au hook et appelée constamment.
 * Ce qui décides de si on affiche une erreur ou pas, c'est la variable globale de l'erreur.
 */
function nroy_erreur_message_admin(){
    if (isset($_SESSION['nroy_erreur_sql'])){
        echo '<div class="notice notice-error is-dismissible"><p>';
        _e( $_SESSION['nroy_erreur_sql'], 'nroy-localisation' );
        echo '</p></div>';
        unset($_SESSION['nroy_erreur_sql']);
    }
    if (isset($_SESSION['nroy_message_succes'])) {
        echo '<div class="notice notice-success is-dismissible"><p>';
        _e($_SESSION['nroy_message_succes'], 'nroy-localisation');
        echo '</p></div>';
        unset($_SESSION['nroy_message_succes']);
    }

    // Gestion des variables de session pour le modify du crud
    if (isset($_SESSION['nroy_mise_a_jour_item_reussie'])) {
        echo '<div class="notice notice-success is-dismissible"><p>';
        _e($_SESSION['nroy_mise_a_jour_item_reussie'], 'nroy-localisation');
        echo '</p></div>';
        unset($_SESSION['nroy_mise_a_jour_item_reussie']);
    }
    if (isset($_SESSION['nroy_erreur_mise_a_jour_item'])) {
        echo '<div class="notice notice-error is-dismissible"><p>';
        _e($_SESSION['nroy_erreur_mise_a_jour_item'], 'nroy-localisation');
        echo '</p></div>';
        unset($_SESSION['nroy_erreur_mise_a_jour_item']);
    }

    // Gestion des variables de session pour le delete du crud (supprimer-oeuvre.php)
    if (isset($_SESSION['nroy_suppression_item_reussie']))
    {
        if ($_SESSION['nroy_suppression_item_reussie'] == true)
        {
            echo '<div class="notice notice-success is-dismissible"><p>';
            _e("Succès lors de la suppression de l'item.", 'nroy-localisation');
            echo '</p></div>';
            unset($_SESSION['nroy_suppression_item_reussie']);
        }
        elseif ($_SESSION['nroy_suppression_item_reussie'] == false)
        {
            echo '<div class="notice notice-error is-dismissible"><p>';
            _e("Erreur lors de la suppression de l'item.", 'nroy-localisation');
            echo '</p></div>';
            unset($_SESSION['nroy_suppression_item_reussie']);
        }
    }
    if (isset($_SESSION['nroy_nonce_lien_valide']))
    {
        if ($_SESSION['nroy_nonce_lien_valide'] == true)
        {
            echo '<div class="notice notice-success is-dismissible"><p>';
            _e("Nonce valide lors de la suppression de l'item.", 'nroy-localisation');
            echo '</p></div>';
            unset($_SESSION['nroy_nonce_lien_valide']);
        }
        elseif ($_SESSION['nroy_nonce_lien_valide'] == false)
        {
            echo '<div class="notice notice-error is-dismissible"><p>';
            _e("Nonce invalide lors de la suppression de l'item.", 'nroy-localisation');
            echo '</p></div>';
            unset($_SESSION['nroy_nonce_lien_valide']);
        }
    }
}
add_action( 'admin_notices', 'nroy_erreur_message_admin' );



/**
 * Charge des scripts et des feuilles de style dans le tableau de bord.
 * @author Christiane Lagacé <christiane.lagace@hotmail.com>
 *
 * Utilisation : add_action( 'admin_enqueue_scripts', 'monprefixe_charger_css_js_admin' );
 */
function nroy_charger_css_js_admin() {
    // Fichiers à charger pour toutes les pages du tableau de bord
    wp_enqueue_style( 'nroy-admin', get_stylesheet_directory_uri() . '/css/admin.css' );
    wp_enqueue_script( 'nroy-admin', get_stylesheet_directory_uri() . '/js/admin.js' );
}

add_action( 'admin_enqueue_scripts', 'nroy_charger_css_js_admin' );




/**
 * Charge les scripts et feuilles de style propres au thème.
 * @author Christiane Lagacé <christiane.lagace@hotmail.com>
 *
 * Utilisation : add_action('wp_enqueue_scripts', 'monprefixe_charger_css_js_web');
 */
// AJAX #2; SI ON RENCONTRE LE SHORTCODE 'nroyajax', LOADER LE JAVASCRIPT
// ET LUI ENVOYER LA VARIABLE 'nroyUrlThemeEnfant'
function nroy_charger_css_js_web() {
    global $post;

    // charge les fichiers seulement si le shortcode est utilisé sur la page
    if ( has_shortcode( $post->post_content, 'nroyajax' )) {

        wp_enqueue_script( 'nroyshortcodes', get_stylesheet_directory_uri() . '/js/appel-ajax.js' );

        $javascript_a_injecter = 'const nroyUrlThemeEnfant = "' . get_stylesheet_directory_uri() . '";';
        wp_add_inline_script( 'nroyshortcodes', $javascript_a_injecter, 'before' );
    }
}
add_action('wp_enqueue_scripts', 'nroy_charger_css_js_web');
