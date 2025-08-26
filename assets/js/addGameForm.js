window.addEventListener("DOMContentLoaded", () => {
  const fieldRequired = (element) => {
    if (element.value === "") {
      element.style.borderColor = "red";
    } else {
      element.style.borderColor = "black";
    }
  };

  let allRequiredFields = document.querySelectorAll("#name, #price, #releaseDate, #developer, #editor, #stock, #description #system");

  allRequiredFields.forEach((element) => {
    element.addEventListener("input", () => {
      fieldRequired(element);
    });
  });

  //vérifie la valeur du champ prix
  let price = document.querySelector("#price");
  let regexPrice = /^(?!0+(\.00?)?$)([1-9][0-9]*|0)(\.[0-9]{2})?$/;

  price.addEventListener("input", () => {
    if (regexPrice.test(price.value)) {
      price.style.borderColor = "black";
    } else {
      price.style.borderColor = "red";
    }
  });

  //vérifie la valeur du champ date de sortie
  let releaseDate = document.querySelector("#releaseDate");
  let regexDate = /^\d{4}-\d{2}-\d{2}$/;

  releaseDate.addEventListener("input", () => {
    if (regexDate.test(releaseDate.value)) {
      releaseDate.style.borderColor = "black";
    } else {
      releaseDate.style.borderColor = "red";
    }
  });

  //verification du select stock
  let stockSelect = document.querySelector("#stock");

  stockSelect.addEventListener("change", () => {
    let selectedValue = stockSelect.value;
    let allowedValues = ["1", "2"];
    
    if (selectedValue === "" || !allowedValues.includes(selectedValue)) {
        stockSelect.style.borderColor = "red";
    }else{
        stockSelect.style.borderColor = "black";   
    }

  });

  //variable qui prend le select system
  let systemSelect = document.querySelector("#system");
  //variable qui prend la div du select platform pour l'afficher et le cacher 
  let platformDisplay = document.querySelector('.platform');
    //variable qui prend le select system
  let platformSelect = document.querySelector('#platform');
  let categorySelect = document.querySelector('#category');

  systemSelect.addEventListener("change", () => {
    let selectedValue = systemSelect.value;
    let allowedValues = ["1","2","3","4"];
    
    if (selectedValue === "" || !allowedValues.includes(selectedValue)) {
        systemSelect.style.borderColor = "red";
        platformDisplay.classList.add('d-none');
    }else if(selectedValue === "1"){
        systemSelect.style.borderColor = "black";   
        platformDisplay.classList.remove('d-none');
    }else{
        systemSelect.style.borderColor = "black";   
        platformDisplay.classList.add('d-none');   
    }

  });

  platformSelect.addEventListener("change", () => {
    let selectedValue = platformSelect.value;
    let allowedValues = ["1","2","3","4"];
    
    if (selectedValue === "" || !allowedValues.includes(selectedValue)) {
        platformSelect.style.borderColor = "red";
    }else{
        platformSelect.style.borderColor = "black";   
    }

  });

  categorySelect.addEventListener("change", () => {
    let selectedValue = categorySelect.value;
    let allowedValues = ["1","2","3","4","5"];
    
    if (selectedValue === "" || !allowedValues.includes(selectedValue)) {
        categorySelect.style.borderColor = "red";
    }else{
        categorySelect.style.borderColor = "black";   
    }

  });


  let allImage = document.querySelectorAll("#mainPicture, #bigPictureVisuals, #firstPictureVisuals, #secondPictureVisuals, #thirdPictureVisuals, #fourthPictureVisuals");

  allImage.forEach((element) => {
    element.addEventListener("input", () => {
        gameImage(element);
    });
  });

  const gameImage = (element) => {
    let validExtensions = ['image/jpeg', 'image/png', 'image/jpg'];
    let maxSizeInBytes = 2 * 1024 * 1024;
    let img = element.files[0];

    if(!img || !validExtensions.includes(img.type) || img.size > maxSizeInBytes){
        element.style.borderColor = "red";
    }else{
        element.style.borderColor = "black";
    }

  };



});