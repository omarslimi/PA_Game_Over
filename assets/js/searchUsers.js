        document.addEventListener('DOMContentLoaded', function () {
            // Récupération de l'élément de recherche
            let searchInput = document.getElementById('searchInput');

            // Écouteur d'événement pour la saisie dans la barre de recherche
            searchInput.addEventListener('keyup', function () {
                let searchQuery = this.value; // Récupère la valeur de recherche

                // Création d'une requête AJAX
                let xhr = new XMLHttpRequest();
                xhr.open('GET', 'search.php?search=' + encodeURIComponent(searchQuery), true);
                xhr.onload = function () {
                    if (xhr.status === 200) {
                        // Met à jour le contenu de la table des utilisateurs
                        document.getElementById('userTableBody').innerHTML = xhr.responseText;
                    } else {
                        // Gère les erreurs de la requête AJAX
                        document.getElementById('userTableBody').innerHTML = '<tr><td colspan="5">Une erreur s\'est produite lors de la recherche.</td></tr>';
                    }
                };
                xhr.onerror = function () {
                    // Gère les erreurs de la requête AJAX
                    document.getElementById('userTableBody').innerHTML = '<tr><td colspan="5">Une erreur s\'est produite lors de la recherche.</td></tr>';
                };
                xhr.send();
            });
        });
