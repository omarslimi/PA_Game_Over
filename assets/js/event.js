window.addEventListener('DOMContentLoaded', () => {

  let addEvent = document.getElementById('addEvent');
  let eventModal = document.getElementById('eventModal');
  
  addEvent.onclick = () => {
      eventModal.classList.add('show');
      eventModal.style.display = 'block';
  } 
  
  let closeButtonEvent = document.querySelector('.closeModalEvent');
  let secondCloseModalEvent = document.querySelector('.secondCloseModalEvent');
  
  closeButtonEvent.onclick = () => {
      eventModal.classList.remove('show');
      eventModal.style.display = 'none';
    }
  
  secondCloseModalEvent.onclick = () => {
      eventModal.classList.remove('show');
      eventModal.style.display = 'none';
    }
  })