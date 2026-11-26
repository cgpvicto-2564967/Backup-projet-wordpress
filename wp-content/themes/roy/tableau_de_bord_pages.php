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
        $requete_personnages = "SELECT nom, photo, description, id, categorie_id
                FROM $table_oeuvres
                WHERE categorie_id = 1
                ORDER BY id ASC";
        $resultat_personnages = $wpdb->get_results( $requete_personnages );
        array_push($erreurs_sql, $wpdb->last_error);
        $nb_trucs_a_afficher += $wpdb->num_rows;

        $table_categories = $wpdb->prefix. 'nroy_categories';
        $requete_categories = "SELECT id, nom, description
                            FROM $table_categories
                            ORDER BY id ASC";
        $resultat_categories = $wpdb->get_results($requete_categories);
        array_push($erreurs_sql, $wpdb->last_error);

        $requete_objets = "SELECT nom, photo, description, id, categorie_id
                FROM $table_oeuvres
                WHERE categorie_id = 2
                ORDER BY id ASC";
        $resultat_objets = $wpdb->get_results( $requete_objets );
        array_push($erreurs_sql, $wpdb->last_error);
        $nb_trucs_a_afficher += $wpdb->num_rows;

        $requete_environnements = "SELECT nom, photo, description, id, categorie_id
                FROM $table_oeuvres
                WHERE categorie_id = 3
                ORDER BY id ASC";
        $resultat_environnements = $wpdb->get_results( $requete_environnements );
        array_push($erreurs_sql, $wpdb->last_error);
        $nb_trucs_a_afficher += $wpdb->num_rows;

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
        $iterateur = 0;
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
                if ($iterateur == 0)
                {
                    foreach($resultat_personnages as $enregistrement)
                    {
                        echo "<tr>";
                        echo "<td>". __(htmlspecialchars($enregistrement->nom), "nroy-localisation"). "</td>";
                        echo "<td>". "<img class='imagePreview' src='../../../".htmlspecialchars($enregistrement->photo)."'></td>";
                        echo "<td>". __($enregistrement->description, "nroy-localisation"). "</td>";
                        echo "</tr>";
                    }
                }
                elseif ($iterateur == 1)
                {
                    foreach($resultat_objets as $enregistrement)
                    {
                        echo "<tr>";
                        echo "<td>". __(htmlspecialchars($enregistrement->nom), "nroy-localisation"). "</td>";
                        echo "<td>". "<img class='imagePreview' src='../../../".htmlspecialchars($enregistrement->photo)."'></td>";
                        echo "<td>". __($enregistrement->description, "nroy-localisation"). "</td>";
                        echo "</tr>";
                    }
                }
                elseif ($iterateur == 2)
                {
                    foreach($resultat_environnements as $enregistrement)
                    {
                        echo "<tr>";
                        echo "<td>". __(htmlspecialchars($enregistrement->nom), "nroy-localisation"). "</td>";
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


?>
