const cookieBox = document.querySelector(".wrapper");
const acceptBtn = document.getElementById("acceptBtn");
const declineBtn = document.getElementById("declineBtn");

// Fonction pour vérifier l'existence du cookie
const checkCookie = () => {
    if (document.cookie.split('; ').find(row => row.startsWith('cookieConsent='))?.split('=')[1] === "true") {
        cookieBox.classList.add("hide");
    } else {
        cookieBox.classList.remove("hide");
    }
};

const executeCodes = () => {

    acceptBtn.addEventListener("click", () => {
        // Créer un cookie qui expire dans 30 jours
        const now = new Date();
        const expirationDate = new Date(now.getTime() + 30 * 24 * 60 * 60 * 1000); // 30 jours
        document.cookie = "cookieConsent=true; expires=" + expirationDate.toUTCString() + "; path=/";

        // Vérifier à nouveau le cookie
        checkCookie();
    });

    declineBtn.addEventListener("click", () => {
        // Faire disparaitre le popup sans créer de cookie
        cookieBox.classList.add("hide");
    });

    // Vérifier le cookie initialement
    checkCookie();
};

// Appeler la fonction executeCodes au chargement de la page
window.addEventListener("load", executeCodes);