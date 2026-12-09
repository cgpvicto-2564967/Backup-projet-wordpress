<?php
/**
 * Page d'accueil.
 * @author Nicolas Roy
 */

// https://php-dictionary.readthedocs.io/en/latest/index/dictionary.html
// https://www.canada.ca/fr/immigration-refugies-citoyennete/services/setablir-canada/provinces-territoires.html
// Villes fournies par IA
$provinces_villes = [
    "Alberta" => ["Edmonton", "Calgary", "Red Deer"],
    "Colombie-Britanique" => ["Victoria", "Vancouver", "Surrey"],
    "Île-du-Prince-Édouard" => ["Charlottetown", "Summerside", "Stratford"],
    "Manitoba" => ["Winnipeg", "Brandon", "Steinbach"],
    "Nouveau-Brunswick" => ["Fredericton", "Moncton", "Saint John"],
    "Nouvelle-Écosse" => ["Halifax", "Sydney", "Truro"],
    "Nunavut" => ["Iqaluit", "Rankin Inlet", "Arviat"],
    "Ontario" => ["Toronto", "Ottawa", "Kingston"],
    "Québec" => ["Québec", "Montréal", "Victoriaville"],
    "Saskatchewan" => ["Regina", "Saskatoon", "Prince Albert"],
    "Terre-Neuve-et-Labrador" => ["St. John's", "Corner Brook", "Mount Pearl"],
    "Territoires du Nord-Ouest" => ["Yellowknife", "Inuvik", "Hay River"],
    "Yukon" => ["Whitehorse", "Dawson City", "Watson Lake"]
];

if (isset($_GET["province"])) {
    // remarquez que les paramètres JSON_PRETTY_PRINT, JSON_UNESCAPED_UNICODE et JSON_UNESCAPED_SLASHES assurent que les caractères spéciaux seront correctement encodés.
    echo json_encode($provinces_villes[$_GET["province"]], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
else {
    // ici, j'ai choisi de retourner une erreur 500. J'aurais aussi pu retourner une chaîne du genre "Bonjour, inconnu!"
    http_response_code(500);
}
