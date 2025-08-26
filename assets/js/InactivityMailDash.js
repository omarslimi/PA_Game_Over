window.addEventListener("DOMContentLoaded", () => {
  let progNewsletterModal = document.getElementById("progNewsletterModal");
  let btnProgInactivityMail = document.querySelector("#btnProgInactivityMail");
  let closeScheduleNewsletterModalButton = document.querySelector(".closeProgNewsletterModal");
  let secondCloseScheduleNewsletterModalButton = document.querySelector(".secondCloseProgNewsletterModal");

  btnProgInactivityMail.onclick = (event) => {
    event.preventDefault();
    progNewsletterModal.classList.add("show");
    progNewsletterModal.style.display = "block";

    // Mettez à jour le champ caché avec l'ID de la newsletter
    let newsletterId = btn.getAttribute("data-id");
    newsletterIdField.value = newsletterId;
  };

  secondCloseScheduleNewsletterModalButton.onclick = (event) => {
    event.preventDefault();
    progNewsletterModal.classList.remove("show");
    progNewsletterModal.style.display = "none";
  };

  closeScheduleNewsletterModalButton.onclick = (event) => {
    event.preventDefault();
    progNewsletterModal.classList.remove("show");
    progNewsletterModal.style.display = "none";
  };

  let addOrUpdateInactivityModal = document.getElementById('addOrUpdateInactivityModal');
  let btnAddOrUpdateInactivity = document.querySelector('#btnAddOrUpdateInactivity');
  let closeAddOrUpdateInactivityModalButton = document.querySelector('.closeAddOrUpdateInactivityModal');
  
  btnAddOrUpdateInactivity.onclick = (event) => {
      event.preventDefault();
      addOrUpdateInactivityModal.classList.add('show');
      addOrUpdateInactivityModal.style.display = 'block';
  }
  
  closeAddOrUpdateInactivityModalButton.onclick = (event) => {
      event.preventDefault();
      addOrUpdateInactivityModal.classList.remove('show');
      addOrUpdateInactivityModal.style.display = 'none';
  }

  let secondCloseAddOrUpdateInactivityModalButton = document.querySelector('.closeAddOrUpdateInactivityModal2');

    secondCloseAddOrUpdateInactivityModalButton.onclick = (event) => {
    event.preventDefault();
    addOrUpdateInactivityModal.classList.remove('show');
    addOrUpdateInactivityModal.style.display = 'none';
}
});
