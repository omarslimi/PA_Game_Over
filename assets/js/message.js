window.addEventListener('DOMContentLoaded', () => {

        let searchInputUserMessage = document.getElementById('searchInputUserMessage');

        searchInputUserMessage.addEventListener('keyup', function () {
            let searchQuery = this.value; // Récupère la valeur de recherche

            let xhr = new XMLHttpRequest();
            xhr.open('GET', 'searchMsg.php?search=' + encodeURIComponent(searchQuery), true);
            xhr.onload = function () {
                if (xhr.status === 200) {
                    document.getElementById('userTableBodyMessage').innerHTML = xhr.responseText;
                } else {
                    document.getElementById('userTableBodyMessage').innerHTML = '<tr><td colspan="5">Une erreur s\'est produite lors de la recherche.</td></tr>';
                }
            };
            xhr.onerror = function () {
                document.getElementById('userTableBodyMessage').innerHTML = '<tr><td colspan="5">Une erreur s\'est produite lors de la recherche.</td></tr>';
            };
            xhr.send();
        });
});