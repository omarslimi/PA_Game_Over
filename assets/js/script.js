window.addEventListener('DOMContentLoaded', () => {
let nav = document.getElementById('nav');


let url = document.location.href; 

if(url.endsWith('/index.php')){
    nav.classList.remove('navbarColor2');
    nav.classList.add('navbarColor');
}else{
    nav.classList.remove('navbarColor');
    nav.classList.add('navbarColor2');
}


let links = document.querySelectorAll('.linkAside');

// Parcourir chaque lien et vérifier s'il correspond à l'URL de la page actuelle
links.forEach(function(link) {
    if (link.href === window.location.href) {
        link.classList.add('active');
    }
});

let linkAsideProfile = document.querySelectorAll('.linkAsideProfile');

// Parcourir chaque lien et vérifier s'il correspond à l'URL de la page actuelle
linkAsideProfile.forEach(function(link) {
    if (link.href === window.location.href) {
        link.classList.add('active');
    }
});

let addGame = document.getElementById('addGame');
let gameModal = document.getElementById('gameModal');

addGame.onclick = () => {
    gameModal.classList.add('show');
    gameModal.style.display = 'block';
} 

let closeButton = document.querySelector('.closeModal');
let secondCloseModal = document.querySelector('.secondCloseModal');

closeButton.onclick = () => {
    gameModal.classList.remove('show');
    gameModal.style.display = 'none';
  }

secondCloseModal.onclick = () => {
    gameModal.classList.remove('show');
    gameModal.style.display = 'none';
  }
})