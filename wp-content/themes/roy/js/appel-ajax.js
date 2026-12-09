// le DOMContentLoaded est requis seulement si ce fichier JavaScript n'est pas chargé avec l'attribut defer
document.addEventListener("DOMContentLoaded", function(event) {

    // province = l'id du select de province
    let selectProvince = document.getElementById('province');

    // puisque c'est un select html, pas onclick mais onchange
    if (selectProvince != null) {
        selectProvince.onchange = effectuerAppelAjax;
    }

    function effectuerAppelAjax(event) {
        // Bloque le comportement de l'input HTML
        event.preventDefault();

        // Référence au sélect de la ville
        const selectVille = document.getElementById('ville');

        if (selectVille != null) {
            // Rendu içi; faut fetch l'url de initialiser-villes avec dans l'URL la valeur de selectProvince

            fetch(nroyUrlThemeEnfant + '/initialiser-villes.php?province=' + selectProvince.value)
                // response = réponse http
                .then((response) => {
                    if (!response.ok) {
                        throw new Error("Problème - code d'état HTTP : " + response.status);
                    }
                    return response.json();
                })
                // body = contenu du json (ce qu'on json encode dans initialiser-villes.php)
                .then((body) => {
                    // 1. Reset le innerHTML de selectVille pour clear si on change de province
                    selectVille.innerHTML = "";
                    // 2. Boucler sur la réponse du body pour ajouter au html les options
                    for (let i = 0; i < body.length; i++) {
                        selectVille.innerHTML += "<option value='" + body[i] + "'>" + body[i] + "</option>";
                    }
                })
                .catch((e) => {
                    console.log(e.toString());
                });
        }
        else {
            console.log("Erreur : la division reponseAjax n'existe pas.");
        }
    }
});
