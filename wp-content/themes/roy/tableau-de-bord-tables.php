<?php
/**
 * @author Nicolas Roy
 */

// Source: https://akua.ca/cours/web2/programmation/bd-ajouter-tables/?h=Ajout+de+tables+personnalis%C3%A9es#exemple-complet-de-creation-de-table
//      section: "Exemple complet de création de table"
require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );

function nroy_creer_tables() {
    global $wpdb;
    $erreurs_sql = [];

    $charset_collate = $wpdb->get_charset_collate();

    // En gros ça fait juste construire les string "wp_nroy_categories" et "wp_nroy_oeuvres"
    $table_categories = $wpdb->prefix . 'nroy_categories';
    $table_oeuvres = $wpdb->prefix . 'nroy_oeuvres';

    $sql_categories = "CREATE TABLE $table_categories (
        id bigint(20) unsigned NOT NULL auto_increment,
        nom VARCHAR(50),
        description VARCHAR(255),
        PRIMARY KEY  (id)
    ) $charset_collate;";

    $sql_oeuvres = "CREATE TABLE $table_oeuvres (
        id bigint(20) unsigned NOT NULL auto_increment,
        categorie_id bigint(20) unsigned NOT NULL,
        nom VARCHAR(50),
        description VARCHAR(1023),
        photo VARCHAR(255),
        PRIMARY KEY  (id)
    ) $charset_collate;";

    dbDelta($sql_categories);
    // array_push est une abstraction explicite que l'IA (chatgpt) m'a donné pour ajouter dans mon tableau d'erreurs l'erreur SQL s'il y a lieu
    array_push($erreurs_sql, $wpdb->last_error);

    dbDelta($sql_oeuvres);
    array_push($erreurs_sql, $wpdb->last_error);

// Source: https://akua.ca/cours/web2/programmation/bd-select/#exemple-avec-get_var
    $valeur = $wpdb->get_var( "SELECT COUNT(*) FROM $table_categories" );
    array_push($erreurs_sql, $wpdb->last_error);

    // Source: https://akua.ca/cours/web2/programmation/bd-ajouter-tables/#exemple-insertion-dun-enregistrement
        // Section: "Solution pour éviter les doublons"
    if ( is_null( $valeur ) ) {
        $valeur = 0; // en cas d'erreur de requête
    }
    // Si la table n'a pas de données:
    if ($valeur == 0)
    {
        // Source: https://akua.ca/cours/web2/programmation/bd-insert/#types-supportes
        $resultat = $wpdb->insert(
            $table_categories,
            [
                'nom' => 'Personnage(s)',
                'description' => 'Oeuvres concernant des personnages 3D pouvant être animés.'
            ],
            [
                '%s',
                '%s'
            ]
        );
        array_push($erreurs_sql, $wpdb->last_error);

        $resultat = $wpdb->insert(
            $table_categories,
            [
                'nom' => 'Objet(s)',
                'description' => 'Oeuvres concernant des objets 3D pouvant être placé dans des scènes ou bien utilisés par des personnages.'
            ],
            [
                '%s',
                '%s'
            ]
        );
        array_push($erreurs_sql, $wpdb->last_error);

        $resultat = $wpdb->insert(
            $table_categories,
            [
                'nom' => 'Environnement(s)',
                'description' => 'Oeuvres concernant des environnements 3D dans lesquels des personnages peuvent se déplacer et des objets peuvent y être placés.'
            ],
            [
                '%s',
                '%s'
            ]
        );
        array_push($erreurs_sql, $wpdb->last_error);
    }

    // Source: https://akua.ca/cours/web2/programmation/bd-select/#exemple-avec-get_var
    $valeur = $wpdb->get_var( "SELECT COUNT(*) FROM $table_categories" );
    array_push($erreurs_sql, $wpdb->last_error);

    // Source: https://akua.ca/cours/web2/programmation/bd-select/#exemple-avec-get_var
    $valeur_oeuvres = $wpdb->get_var( "SELECT COUNT(*) FROM $table_oeuvres" );
    array_push($erreurs_sql, $wpdb->last_error);

    // Source: https://akua.ca/cours/web2/programmation/bd-ajouter-tables/#exemple-insertion-dun-enregistrement
    // Section: "Solution pour éviter les doublons"
    if ( is_null( $valeur_oeuvres ) ) {
        $valeur_oeuvres = 0; // en cas d'erreur de requête
    }

    if (($valeur != 0) && ($valeur_oeuvres == 0))
    {
        $resultat = $wpdb->insert(
            $table_oeuvres,
            [
                'categorie_id' => 1,
                'nom' => 'Goblin',
                'description' => "Petite créature malicieuse vivant dans les cavernes sous la terre.
                Modèle 3D avec très peu de polygones (environ 2000 triangles) et peu de textures à faible résolution.
                Idéal pour être instancié à grand nombre et en faire une armée.
                Muni d'une armature, ce modèle peut être animé.",
                'photo' => 'assets/Oeuvres/Personnages/Goblin.png'
            ],
            [
                '%d',
                '%s',
                '%s',
                '%s'
            ]
        );
        array_push($erreurs_sql, $wpdb->last_error);

        $resultat = $wpdb->insert(
            $table_oeuvres,
            [
                'categorie_id' => 1,
                'nom' => 'Chevalier',
                'description' => "Chevalier humain equipé d'une épée et d'un bouclier.
                Modèle 3D avec très peu de polygones (environ 2000 triangles) et peu de textures à faible résolution.
                Idéal pour être instancié à grand nombre et en faire une armée.
                Muni d'une armature, ce modèle peut être animé.",
                'photo' => 'assets/Oeuvres/Personnages/DarkFantasyKnight.png'
            ],
            [
                '%d',
                '%s',
                '%s',
                '%s'
            ]
        );
        array_push($erreurs_sql, $wpdb->last_error);

        $resultat = $wpdb->insert(
            $table_oeuvres,
            [
                'categorie_id' => 1,
                'nom' => 'Orc',
                'description' => "Orc nomade sauvage errant la surface de la terre à la recherche de nouvelles victimes.
                Modèle de héro avec environ 40000 triangles conçu pour être un personnage jouable ou un boss d'un jeu.
                Muni d'une armature, ce modèle peut être animé.",
                'photo' => 'assets/Oeuvres/Personnages/DarkFantasyOrc.png'
            ],
            [
                '%d',
                '%s',
                '%s',
                '%s'
            ]
        );
        array_push($erreurs_sql, $wpdb->last_error);

        $resultat = $wpdb->insert(
            $table_oeuvres,
            [
                'categorie_id' => 1,
                'nom' => 'Mais Pourquoi?',
                'description' => "Il a décidé de quitter.
                Vers de plus grands horizons.
                Mais Pourquoi?",
                'photo' => 'assets/Oeuvres/Personnages/DarkFantasyPenguin.png'
            ],
            [
                '%d',
                '%s',
                '%s',
                '%s'
            ]
        );
        array_push($erreurs_sql, $wpdb->last_error);

        $resultat = $wpdb->insert(
            $table_oeuvres,
            [
                'categorie_id' => 2,
                'nom' => 'Arbre Mort',
                'description' => "Modèle 3D d'un arbre mort fantaisie noire. Générateur Geometry Node pouvant générer plusieurs sortes.",
                'photo' => 'assets/Oeuvres/Objets/GeoNodeTree.png'
            ],
            [
                '%d',
                '%s',
                '%s',
                '%s'
            ]
        );
        array_push($erreurs_sql, $wpdb->last_error);

        $resultat = $wpdb->insert(
            $table_oeuvres,
            [
                'categorie_id' => 3,
                'nom' => 'Pont',
                'description' => "Rendu 3D d'une scène dans Unreal Engine où un dragon a attaqué un village viking.",
                'photo' => 'assets/Oeuvres/Environnements/VikingPont.png'
            ],
            [
                '%d',
                '%s',
                '%s',
                '%s'
            ]
        );
        array_push($erreurs_sql, $wpdb->last_error);
    }



    foreach($erreurs_sql as $erreur){
        if ($erreur != ""){
            $_SESSION['nroy_erreur_sql'] = "ERREUR(S) LORS DE LA CRÉATION DES TABLES INITIALES ET/OU INSERTION DES DONNÉES INTIALSE POUR LE THÈME";
        }
    }
}


// Source: https://akua.ca/cours/web2/programmation/bd-ajouter-tables/?h=Ajout+de+tables+personnalis%C3%A9es#ou-placer-ce-code
//      section: Quand créer les tables personnalisées ?
// C'est un "hook" où quand "after_switch_theme" event trigger de Wordpress se déclenche, on appel la fonction "nroy_creer_tables()"
// Pour trigger l'event, faut que dans wordpress on active un autre thème et puis qu'on réactives son thème
add_action( "after_switch_theme", "nroy_creer_tables" );

?>
