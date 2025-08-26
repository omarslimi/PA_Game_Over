window.addEventListener("DOMContentLoaded", () => {
    let modifyInfos = document.getElementById('modifyInfos');
    let modifyPassword = document.getElementById('modifyPassword');
  
    let inputInfos = document.querySelectorAll('.inputInfos');
    modifyInfos.onclick = (event) => {
      event.preventDefault(); // Empêche le comportement par défaut du formulaire
  
      inputInfos.forEach((input) => {
        input.removeAttribute('disabled');
      });
    };


});