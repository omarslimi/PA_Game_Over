window.addEventListener('DOMContentLoaded', () => {

if(window.location.href == "http://game-over-game.fr/Projet_annuel_game_over/register2.php"){
  let backBtn1 = document.getElementById('backButton1');
  backBtn1.onclick = () =>{
    window.history.back();
  }
}
if(window.location.href == "http://game-over-game.fr/Projet_annuel_game_over/register3.php"){
  let backBtn2 = document.getElementById('backButton2')
  backBtn2.onclick = () =>{
   window.history.back();
  }
}
  // Variables pour le glisser-déposer
  var currTile;
  var otherTile;
  var solution = [];

  // Gestion du clic sur le bouton "S'inscrire"
  document.querySelector('form').addEventListener('keydown', function(event) {
  if (event.key === 'Enter') {
    modal.classList.remove('hidden');
    event.preventDefault(); 
    attachDragAndDropEventHandlers();
  }
});

  let registerButton = document.querySelector('.loginSubmit');
  let modal = document.querySelector('#captchaModal');

  registerButton.addEventListener('click', (event) => {
      modal.classList.remove('hidden');
      event.preventDefault(); 
      attachDragAndDropEventHandlers();
  });

  function dragStart(e) {
    console.log('dragStart event triggered');
    currTile = this;
    e.dataTransfer.setData('text/plain', this.src);
}

function dragOver(e) {
    console.log('dragOver event triggered');
    e.preventDefault();
}

function dragEnter(e) {
    console.log('dragEnter event triggered');
    e.preventDefault();
}

function dragDrop(e) {
    console.log('dragDrop event triggered');
    e.preventDefault();
    otherTile = this;

    let currImg = currTile.src;
    let otherImg = otherTile.src;
    currTile.src = otherImg;
    otherTile.src = currImg;
}


  function validateCaptcha() {
      var userInput = Array.from(document.getElementById('board').getElementsByClassName('captchaImage')).map(function(img) {
          return img.src.split('/').pop();
      });

      if (JSON.stringify(solution) === JSON.stringify(userInput)) {
          sendFormData();
      } else {
          alert("Puzzle invalide. Veuillez réessayer.");
      }
  }

  function sendFormData() {
    var form = document.querySelector('form');
    var formData = new FormData(form);
  
    fetch('registrationCheck.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.redirect) {
        console.log(`${data.redirect}?message=${data.message}&type=${data.type}${data.sendMail ? `&sendMail=${data.sendMail}` : ''}`);
        window.location.href = `${data.redirect}?message=${data.message}&type=${data.type}${data.sendMail ? `&sendMail=${data.sendMail}` : ''}`;
      }else {
      alert('Une erreur est survenue. Veuillez réessayer.');
    }
    })
    .catch((error) => {
      console.error('Error:', error);
    });
  }

  function attachDragAndDropEventHandlers() {
      var board = document.getElementById('board');
      var captchaImageElements = board.getElementsByClassName('captchaImage');

      for (var i = 0; i < captchaImageElements.length; i++) {
          var img = captchaImageElements[i];
          // Sauvegardez la solution avant de mélanger les images
          solution.push(img.src.split('/').pop());
          img.draggable = true;
          img.addEventListener("dragstart", dragStart);
          img.addEventListener("dragover", dragOver);
          img.addEventListener("dragenter", dragEnter);
          img.addEventListener("drop", dragDrop); 
      }
      let validateButton = document.getElementById('validate');
      validateButton.addEventListener('click', (event) => {
      event.preventDefault();
      validateCaptcha();
});


      // Mélangez les images
      for (let i = captchaImageElements.length - 1; i > 0; i--) {
          const j = Math.floor(Math.random() * (i + 1));
          [captchaImageElements[i].src, captchaImageElements[j].src] = [captchaImageElements[j].src, captchaImageElements[i].src];
      }
  }
});