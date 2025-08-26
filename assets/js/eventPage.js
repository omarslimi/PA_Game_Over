window.addEventListener('DOMContentLoaded', () => {

    let eventModal = document.getElementById('eventModal');

    let editEventButtons = document.querySelectorAll('.addEvent');

    editEventButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            let name = event.currentTarget.getAttribute('data-event-name');
            let description = event.currentTarget.getAttribute('data-event-description');
            let date = event.currentTarget.getAttribute('data-event-date');
            let idEvent = event.currentTarget.getAttribute('data-event-id');
            
            document.getElementById('name').value = name;
            document.getElementById('description').value = description;
            document.getElementById('eventDate').value = date;
            document.getElementById('idEvent').value = idEvent;
    
            // Ouvre le modal
            eventModal.classList.add('show');
            eventModal.style.display = 'block';
        });
    });
  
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
});