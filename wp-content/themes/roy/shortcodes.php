<?php
/**
 * Page d'accueil.
 * @author Nicolas Roy
 */

// Code inspiré des notes de cours
// Aide de chatgpt pour utilisation de __() à l'intérieur du html
function nroy_items_shortcode(){
    // Code assisté par notes de cours: https://akua.ca/cours/web2/programmation/bd-select/#code-php
        // Section: "Exemple avec get_results()"
    global $wpdb;
    $code_html = "";
    $table_oeuvres = $wpdb->prefix . 'nroy_oeuvres';
    $requete_oeuvres = "SELECT nom, photo, description, id, categorie_id
                FROM $table_oeuvres
                ORDER BY categorie_id ASC, id ASC";
    $resultat_oeuvres = $wpdb->get_results( $requete_oeuvres );

    $table_categories = $wpdb->prefix. 'nroy_categories';
    $requete_categories = "SELECT id, nom, description
                            FROM $table_categories
                            ORDER BY id ASC
                            LIMIT 3";
    $resultat_categories = $wpdb->get_results($requete_categories);

//    $requete_objets = "SELECT nom, photo, description, id, categorie_id
//                FROM $table_oeuvres
//                WHERE categorie_id = 2
//                ORDER BY id ASC";
//    $resultat_objets = $wpdb->get_results( $requete_objets );
//
//    $requete_environnements = "SELECT nom, photo, description, id, categorie_id
//                FROM $table_oeuvres
//                WHERE categorie_id = 3
//                ORDER BY id ASC";
//    $resultat_environnements = $wpdb->get_results( $requete_environnements );

    // Vérification de l'erreur SQL
    $erreur_sql = $wpdb->last_error;

    if ( "" == $erreur_sql ) {
        if ( $wpdb->num_rows > 0 ) {
            // Mettre contenu içi
            $iterateur = 0;
            foreach( $resultat_categories as $categorie ){
                $code_html .= "
                <div>".__(htmlspecialchars($categorie->nom), "nroy-localisation")."
                    <div>".__(htmlspecialchars($categorie->description), "nroy-localisation")."
                        <table id='tableauShortcode'>
                            <tr>
                                <th>".__("Nom", "nroy-localisation")."</th>
                                <th>".__("Aperçu", "nroy-localisation")."</th>
                                <th>".__("Détails", "nroy-localisation")."</th>
                            </tr>";
                // Je ne peux pas faire htmlspecialchars pour la description sinon ça brise les charactères spéciaux de mes traductions et donc elles ne se font pas
                foreach( $resultat_oeuvres as $enregistrement ){
                    if ($enregistrement->categorie_id == $categorie->id)
                    {
                        $code_html = $code_html . "
                        <tr>
                            <td>". __(htmlspecialchars($enregistrement->nom), "nroy-localisation"). "</td>
                            <td>". "<img class='imagePreview' src='../../../".htmlspecialchars($enregistrement->photo)."'></td>
                            <td>". __($enregistrement->description, "nroy-localisation"). "</td>
                        </tr>";
                    }
                }
//                elseif ($iterateur == 1){
//                    foreach( $resultat_objets as $enregistrement ){
//                        $code_html = $code_html . "
//                            <tr>
//                                <td>". __(htmlspecialchars($enregistrement->nom), "nroy-localisation"). "</td>
//                                <td>". "<img class='imagePreview' src='../../../".htmlspecialchars($enregistrement->photo)."'></td>
//                                <td>". __($enregistrement->description, "nroy-localisation"). "</td>
//                            </tr>";
//                    }
//                }
//                elseif ($iterateur == 2){
//                    foreach( $resultat_environnements as $enregistrement ){
//                        $code_html = $code_html . "
//                            <tr>
//                                <td>". __(htmlspecialchars($enregistrement->nom), "nroy-localisation"). "</td>
//                                <td>". "<img class='imagePreview' src='../../../".htmlspecialchars($enregistrement->photo)."'></td>
//                                <td>". __($enregistrement->description, "nroy-localisation"). "</td>
//                            </tr>";
//                    }
//                }

            $code_html .= "
                        </table>
                    </div>
                </div>";

            $iterateur = $iterateur + 1;
            }

        } else {
            echo '<div class="message-avertissement">';
            _e( 'Aucune donnée ne correspond aux critères demandés.', 'mon-domaine-de-localisation' );
            echo '</div>';
        }
    } else {
        echo '<div class="message-erreur">';
        _e( 'Oups ! Un problème a été rencontré.', 'mon-domaine-de-localisation' );
        echo '</div>';

        // Affichage de l’erreur uniquement en mode débogage
        monprefixe_echo_debug( $erreur_sql );
    }


    return $code_html;
}
// Création du shortcode. On rattache l'éxécution de nroy_test_shortcode à la rencontre de [nroytestshortcode] dans la page
add_shortcode( 'nroyitemsshortcode', 'nroy_items_shortcode' );




function nroy_formulaire_contact(){
    // Enregistrer url du formulaire (source ChatGPT)
    $_SESSION['urlFormulaire'] = get_permalink(get_queried_object_id());

    $code_html = "";

    // Si on accède au formulaire par erreur d'envoi de formulaire,
    // montrer message d'erreur.
    // Source isset: https://www.w3schools.com/php/php_sessions.asp
    // Source unset: https://stackoverflow.com/questions/37586585/php-unset-session-variable
    if(isset($_SESSION["messageErreur"])){
        $code_html .= "ERREUR(S): <br>";
        // Source fonction location.reload(): ChatGPT
        $code_html .= $_SESSION['messageErreur'];
        unset($_SESSION['messageErreur']);
    }

    $code_html .= "
        <form method='post' action='" . get_stylesheet_directory_uri() . "/envoyer-courriel-contact.php'>
            <label for='nomComplet'>Nom Complet: </label>
            <input type='text' name='nomComplet' required>

            <label for='courriel'>Courriel: </label>
            <input type='text' name='courriel' required>

            <label for='telephone'>Numéro de téléphone: </label>
            <input type='text' name='telephone'>

            <label for='message'>Message: </label>
            <textarea name='message' required></textarea>

            <br>
            <input type='submit' value='Envoyer' />
        </form>";
    return $code_html;
}
add_shortcode('nroyformulairecontact', 'nroy_formulaire_contact');


function nroy_message_succes(){
    $code_html = "";
    if(isset($_SESSION["messageSucces"])){
        $code_html .= "SUCCES: <br>";
        $code_html .= $_SESSION['messageSucces'];
        unset($_SESSION['messageSucces']);
    }

    return $code_html;
}

add_shortcode('nroymessagesucces', 'nroy_message_succes');


// AJAX #1. ON CRÉE LE SHORTCODE QUI AFFICHE LE FORMULAIRE AVEC LE SELECT DE AJAX
function nroy_ajax(){
    $provinces = [
        "Alberta",
        "Colombie-Britanique",
        "Île-du-Prince-Édouard",
        "Manitoba",
        "Nouveau-Brunswick",
        "Nouvelle-Écosse",
        "Nunavut",
        "Ontario",
        "Québec",
        "Saskatchewan",
        "Terre-Neuve-et-Labrador",
        "Territoires du Nord-Ouest",
        "Yukon"
    ];

    $code_html = "";
    $code_html .= "

    <form>
        <label for='nomComplet'>".__("Nom :", "nroy-localisation")."</label>
        <input id='nomComplet' name='nomComplet' type='text' required>

        <label for='province'>".__("Province :", "nroy-localisation")."</label>
        <select id='province' name='province'>";
            foreach($provinces as $province)
            {
                $code_html .= "<option value='$province'>$province</option>";
            };
        $code_html .="
        </select>

        <label for='ville'>".__("Ville :", "nroy-localisation")."</label>
        <select id='ville' name='ville'></select>

        <label for='numeroCivique'>".__("Numéro civique :", "nroy-localisation")."</label>
        <input id='numeroCivique' name='numeroCivique' type='number'>
    </form>


    ";

    return $code_html;
}

add_shortcode('nroyajax', 'nroy_ajax');



function nroy_shortcode_chat() {
    $code_html = '';
    // Clé API dans courriel: 2564967@etudiant.cegepvicto.ca
    $url = 'https://api.thecatapi.com/v1/images/search?api_key=live_hH12UGN2fmvHOpaQ1rdKQLmxatCQnT4xdivAwaDb8zSjahJaVIFrrFA4rZg6GXaW';

    // appel du service Web
    $response = wp_remote_get( $url );

    // réagit en cas d'erreur
    if ( is_wp_error( $response ) ) {
        $message = __( "Un problème nous empêche d'afficher l'image.", "nroy-localisation" );
        $code_html .= "<div class='messageerreur'>$message</div>";
//        nroy_log_debug( $response->get_error_message() );
    } else {
        // traite la réponse
        $body = json_decode( wp_remote_retrieve_body( $response ) );
        //monprefixe_log_debug( $body );

        if ( $response['response']['code'] != 200 ) {
            $code_html .= "<div class='messageerreur'>" . __( "Un problème nous empêche d'afficher l'image.", "nroy-localisation" ) . "</div>";
            // ce service Web est conçu pour retourner directement un objet avec le message d'erreur lorsqu'il ne peut pas retrouver l'image
//            nroy_log_debug( $body->message );
        } else {
            $url_image = $body[0]->url;
            $code_html .= "<img class='imagearticle' src='$url_image' alt='chat'>";
        }
    }

    return $code_html;
}

add_shortcode('nroyshortcodechat', 'nroy_shortcode_chat');



function nroy_chuck_norris() {
    $code_html = '';
    // https://api.chucknorris.io/
    $url = 'https://api.chucknorris.io/jokes/random';

    $response = wp_remote_get( $url );



    // ATTENTION: Code paste de l'API du chat. Il se peut que ça ne fonctionnes pas.
    // réagit en cas d'erreur
    if ( is_wp_error( $response ) ) {
        $message = __( "Un problème nous empêche d'afficher l'image.", "nroy-localisation" );
        $code_html .= "<div class='messageerreur'>$message</div>";
//        nroy_log_debug( $response->get_error_message() );
    } else {
        // traite la réponse
        $body_json = wp_remote_retrieve_body( $response );

        $body = json_decode( $body_json );

        $joke = $body->value;
        $code_html = $joke;
    }

    return $code_html;
}


add_shortcode('nroychucknorris', 'nroy_chuck_norris');

?>
