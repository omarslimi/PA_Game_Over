window.addEventListener('DOMContentLoaded', () => {

  //modal add newsletter
  let addNewsletter = document.getElementById('addNewsletter');
  let newsletterModal = document.getElementById('newsletterModal');

  addNewsletter.onclick = (event) => {
    event.preventDefault();
    newsletterModal.classList.add('show');
    newsletterModal.style.display = 'block';
  }

  let closeNewsletterModalButton = document.querySelector('.closeNewsletterModal');
  let secondCloseNewsletterModalButton = document.querySelector('.secondCloseNewsletterModal');

  closeNewsletterModalButton.onclick = (event) => {
    event.preventDefault();
    newsletterModal.classList.remove('show');
    newsletterModal.style.display = 'none';
  }

  secondCloseNewsletterModalButton.onclick = (event) => {
    event.preventDefault();
    newsletterModal.classList.remove('show');
    newsletterModal.style.display = 'none';
  }

  //modal send newsletter

  let btnsSendNewsletter = document.querySelectorAll('.btnSendNewsletter');
  let newsletterIdField = document.getElementById('newsletter_id');

  btnsSendNewsletter.forEach(btn => {
    btn.onclick = (event) => {
      event.preventDefault();
      sendNewsletterModal.classList.add('show');
      sendNewsletterModal.style.display = 'block';

      // Mettez à jour le champ caché avec l'ID de la newsletter
      let newsletterId = btn.getAttribute('data-id');
      newsletterIdField.value = newsletterId;

    }
  });

  let sendNewsletterModal = document.getElementById('sendNewsletterModal');
  let closeSendNewsletterModalButton = document.querySelector('.closeSendNewsletterModal');
  let secondCloseSendNewsletterModalButton = document.querySelector('.secondCloseSendNewsletterModal');

  secondCloseSendNewsletterModalButton.onclick = (event) => {
    event.preventDefault();
    sendNewsletterModal.classList.remove('show');
    sendNewsletterModal.style.display = 'none';
  }

  closeSendNewsletterModalButton.onclick = (event) => {
    event.preventDefault();
    sendNewsletterModal.classList.remove('show');
    sendNewsletterModal.style.display = 'none';
  }


});