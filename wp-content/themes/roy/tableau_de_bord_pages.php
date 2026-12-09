<?php
/**
 * Crée la page de gestion des items dans le tableau de bord.
 *
 * @author Christiane Lagacé <christiane.lagace@hotmail.com>
 *
 * Utilisation : add_menu_page(..., ..., ..., ..., "monprefixe_creer_page_gestion");
 */
function nroy_creer_page_gestion()
{
    // Si variable de l'URL "action" existe et est "edit"
    if ( isset( $_GET['action'] ) && $_GET['action'] == 'edit' ) {
        // Si variable de l'URL "id" set
        if ( isset( $_GET['id'] ) ) {
            $id = $_GET['id'];
            // On appelle la fonction du formulaire de modification
            nroy_creer_page_edition( $id );
            // Retour prématuré de la fonction on affiche seulement le formulaire d'édition.
            // Car tout mettre le reste dans un if $afficher_liste c'est terrible...
            return;
        }
        // Si on modifie mais qu'on modifie pas d'ID, erreur
        else {
            echo '<div class="notice notice-warning"><p>';
            _e( "La provenance du lien d'édition semble poser problème.", "nroy-localisation" );
            echo '</p></div>';
        }
    }

    global $title;
    global $wpdb;
    // Construit l'URL du formulaire d'ajout et affiche le bouton.
    $url_ajout = admin_url( 'admin.php?page=nroy_ajout' ); // slug défini dans la création du menu
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline"><?php echo esc_html( $title ); ?></h1>
        <!-- Contenu de la page ici (formulaires, tables, etc.) -->
        <a href="<?php echo $url_ajout; ?>" class="page-title-action">
            <?php _e('Ajouter', 'nroy-localisation'); ?>
        </a>
        <div> Voici les items du site:</div>

        <hr class="wp-header-end">

        <?php

        $erreurs_sql = [];
        $nb_trucs_a_afficher = 0;

        $table_oeuvres = $wpdb->prefix . 'nroy_oeuvres';
        $requete_oeuvres = "SELECT nom, photo, description, id, categorie_id
                FROM $table_oeuvres
                ORDER BY categorie_id ASC, id ASC";
        $resultat_oeuvres = $wpdb->get_results( $requete_oeuvres );
        array_push($erreurs_sql, $wpdb->last_error);
        $nb_trucs_a_afficher += $wpdb->num_rows;

        $table_categories = $wpdb->prefix. 'nroy_categories';
        $requete_categories = "SELECT id, nom, description
                            FROM $table_categories
                            ORDER BY id ASC";
        $resultat_categories = $wpdb->get_results($requete_categories);
        array_push($erreurs_sql, $wpdb->last_error);

        $il_y_a_une_erreur = false;

        foreach($erreurs_sql as $erreur){
            if ($erreur != ""){
                $_SESSION['nroy_erreur_sql'] = "ERREUR(S) LORS DE LA LECTURE DES DONNÉES";
                $il_y_a_une_erreur = true;
            }
        }

        // Si on n'a pas d'erreurs SQL, afficher les résultat des selects
        if ($il_y_a_une_erreur == false)
        {
            if ($nb_trucs_a_afficher != 0)
            {
            $iterateur = 1;
                foreach( $resultat_categories as $categorie )
                {
                    // Afficher les données içi:
                    ?>
                    <div><?php _e(htmlspecialchars($categorie->nom), "nroy-localisation"); ?></div>
                    <div><?php _e(htmlspecialchars($categorie->description), "nroy-localisation"); ?></div>
                    <table class="widefat">
                        <thead>
                        <tr>
                            <th><?php _e("Nom", "nroy-localisation"); ?></th>
                            <th><?php _e("Aperçu", "nroy-localisation"); ?></th>
                            <th><?php _e("Détails", "nroy-localisation"); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        foreach($resultat_oeuvres as $enregistrement)
                        {
                            // https://akua.ca/cours/web2/programmation/tableau-bord-crud-liens/#fonction-de-rappel
                            // chaîne au format https://mondomaine.com/wp-admin/admin.php?page=monprefixe_gestion&id=3&action=edit
                            // ici, monprefixe_gestion est le SLUG de la page de gestion tel que défini dans le menu
                            $url_edition = admin_url( "admin.php?page=nroy_gestion&id=$enregistrement->id&action=edit" );
                            // chaîne au format https://mondomaine.com/wp-content/themes/monthemeenfant/supprimer-item.php?id=3
                            $url_suppression = get_stylesheet_directory_uri() . "/supprimer-oeuvre.php?id=$enregistrement->id";
                            // chaîne au format https://mondomaine.com/wp-content/themes/monthemeenfant/supprimer-item.php?id=3&_wpnonce=95b1af2ea2
                            $url_suppression_protege = wp_nonce_url( $url_suppression, "supprimer_oeuvre_$enregistrement->id" );
                            if ($enregistrement->categorie_id == $categorie->id)
                            {
                                echo "<tr>";
                                echo "<td class='title column-title has-row-actions column-primary'>";
                                echo "<strong>".__(htmlspecialchars($enregistrement->nom), "nroy-localisation")."</strong>";

                                // Ajout de l'option pour modifier un item
                                echo "<div class='row-actions'>";
                                echo "<span class='edit'><a href='$url_edition'>";
                                _e( "Modifier", "nroy-localisation" );
                                echo "</a></span> |";
                                echo "<span class='trash'><a href='$url_suppression_protege' class='submitdelete'>";
                                _e( "Corbeille", "nroy-localisation" );
                                echo "</a></span>";
                                echo "</div>";

                                echo "</td>";

                                echo "<td>". "<img class='imagePreview' src='../../../".htmlspecialchars($enregistrement->photo)."'></td>";
                                echo "<td>". __($enregistrement->description, "nroy-localisation"). "</td>";
                                echo "</tr>";
                            }
                        }

                        ?>
                        </tbody>
                        <tfoot>
                        <tr>
                            <th><?php _e("Nom", "nroy-localisation"); ?></th>
                            <th><?php _e("Aperçu", "nroy-localisation"); ?></th>
                            <th><?php _e("Détails", "nroy-localisation"); ?></th>
                        </tr>
                        </tfoot>
                    </table>
                    <br>
                    <?php
                    $iterateur = $iterateur + 1;
                }
            }
            else
            {
                echo '<div class="notice notice-warning"><p>';
                _e("Aucune donnée ne correspond aux critères demandés.", "nroy-localisation");
                echo '</p></div>';
            }
        }
        else
        {
            echo '<div class="notice notice-error"><p>';
            _e("Oups ! Un problème a été rencontré.", "nroy-localisation");
            echo '</p></div>';
        }
        ?>
        <!-- Fin de la page -->
    </div>
    <?php
}


// Fonction qui affiches le formulaire pour ajouter un item
/** Aide de l'IA (chatgpt) pour l'envoi d'images:
 *  <form method="POST" enctype="multipart/form-data">
 *  <input type="file" accept="image/*">
 *  move_uploaded_file($source, $destination);
 *  $photo["tmp_name"] -> Emplacement temporaire sur le serveur
 */
function nroy_creer_page_ajout()
{
    ?>
        <form method="POST" enctype="multipart/form-data" action="<?php echo get_stylesheet_directory_uri(); ?>/enregistrer-oeuvre.php">
            <?php // Création d'un nonce, on l'insère dans le formulaire
            wp_nonce_field( 'nroy_ajout_oeuvre', 'nroy_nonce');
            ?>
            <br>
            <label for="ajout_item_categorie"><?php _e("Catégorie: ", "nroy-localisation")?></label>
            <select id="ajout_item_categorie" name="ajout_item_categorie" required>
                <option value="1"><?php _e("Personnage", "nroy-localisation")?></option>
                <option value="2"><?php _e("Objet", "nroy-localisation")?></option>
                <option value="3"><?php _e("Environnement", "nroy-localisation")?></option>
            </select>
            <br>

            <br>
            <label for="ajout_item_nom"><?php _e("Nom: ", "nroy-localisation")?></label>
            <input id="ajout_item_nom" name="ajout_item_nom" required>
            <br>

            <br>
            <label for="ajout_item_description"><?php _e("Description: ", "nroy-localisation")?></label>
            <textarea id="ajout_item_description" name="ajout_item_description" required></textarea>
            <br>

            <br>
            <label for="ajout_item_photo"><?php _e("Photo: ", "nroy-localisation")?></label>
            <input type="file" accept="image/*" id="ajout_item_photo" name="ajout_item_photo" required>
            <br>

            <br>
            <button type="submit">Envoyer</button>
            <br>
        </form>
    <?php
}


function nroy_creer_page_edition($id)
{
    $nonce = wp_nonce_field( "nroy_edit_item", '_wpnonce', true, false );

    // Faut faire un select de l'oeuvre par son ID et faut le nom de sa catégorie aussi
    global $wpdb;
    $erreurs_sql = [];
    $table_oeuvres = $wpdb->prefix . 'nroy_oeuvres';
    $table_categories = $wpdb->prefix.'nroy_categories';
    $requete_oeuvre = "SELECT   $table_oeuvres.nom as oeuvre_nom,
                                $table_oeuvres.photo as oeuvre_photo,
                                $table_oeuvres.description as oeuvre_description,
                                $table_oeuvres.id as oeuvre_id,
                                $table_oeuvres.categorie_id as oeuvre_categorie_id,
                                $table_categories.id as categorie_id,
                                $table_categories.nom as categorie_nom
                FROM $table_oeuvres
                JOIN $table_categories ON $table_oeuvres.categorie_id = $table_categories.id
                WHERE $table_oeuvres.id = $id";
    $resultat_oeuvre = $wpdb->get_row( $requete_oeuvre );
    array_push($erreurs_sql, $wpdb->last_error);

    $resultat_categories = $wpdb->get_results("SELECT id, nom FROM $table_categories");
    array_push($erreurs_sql, $wpdb->last_error);

    echo "<form method='POST' action='".get_stylesheet_directory_uri()."/mettre-a-jour-oeuvre.php'>";
    echo $nonce;
        ?>
        <input type="hidden" id="id" name="id" value="<?php echo $id; ?>" />
        <?php


        // Affichage des données du select pour vérification
//        echo"<div>$resultat_oeuvre->oeuvre_nom</div>";
//        echo"<div>$resultat_oeuvre->oeuvre_photo</div>";
//        echo"<div>$resultat_oeuvre->oeuvre_description</div>";
//        echo"<div>$resultat_oeuvre->oeuvre_id</div>";
//        echo"<div>$resultat_oeuvre->oeuvre_categorie_id</div>";
//        echo"<div>$resultat_oeuvre->categorie_id</div>";
//        echo"<div>$resultat_oeuvre->categorie_nom</div>";

        ?>
        <label for="nom">
            <?php _e("Description", "nroy-localisation"); ?>
        </label>
        <input
                type="text"
                id="nom"
                name="nom"
                maxlength="50"
                value="<?php echo esc_attr($resultat_oeuvre->oeuvre_nom); ?>"
                required
        />
        <label for="description">
            <?php _e("Description", "nroy-localisation"); ?>
        </label>

        <textarea
                id="description"
                name="description"
                maxlength="1023"
                required
        ><?php
            // esc_textarea provient de l'IA
            echo esc_textarea($resultat_oeuvre->oeuvre_description); ?></textarea>

        <label for="categorie_id">
            <?php _e("Catégorie", "nroy-localisation"); ?>
        </label>
        <select id="categorie_id" name="categorie_id" required>
            <?php foreach ($resultat_categories as $categorie) { ?>
                <option value="<?php echo $categorie->id; ?>">
                    <?php echo esc_html($categorie->nom); ?>
                </option>
            <?php } ?>
        </select>
        <?php


    echo "<button type='submit'>Modifier</button>";

    echo "</form>";
}

?>
