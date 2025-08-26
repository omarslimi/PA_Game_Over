window.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('toggleDark'); // bouton qui active le dark mode
    const body = document.querySelector('main');
    const sections = document.querySelectorAll('section:not(#banner)');
    const sectionsG = document.querySelectorAll('.sectionGrey');
    const tables = document.querySelectorAll('table');
    const asides = document.querySelectorAll('.linkAside');
    const active = document.querySelectorAll('.linkAside active');
    const buttons = document.querySelectorAll('button');
    const m = document.querySelectorAll('.modal');
    const modals = document.querySelectorAll('.modal-body');
    const modalsHead = document.querySelectorAll('.modal-header');
    const cards = document.querySelectorAll('.card-body');
    const cardsHeader = document.querySelectorAll('.card-header');
    const spanDateEvent = document.querySelectorAll('.spanDateEvent');

    let darkModeEnabled = localStorage.getItem('darkMode') === 'true';
    if(localStorage.getItem('darkMode') === null) {
        localStorage.setItem('darkMode', 'false');
        darkModeEnabled = false;
    }

    if (darkModeEnabled) {
        enableDarkMode();
    } else {
        disableDarkMode();
    }



    toggle.addEventListener('click', () => {
        darkModeEnabled = !darkModeEnabled; // Inverse l'état du dark mode

        localStorage.setItem('darkMode', darkModeEnabled.toString());

        if (darkModeEnabled) {
            enableDarkMode(); // Activer le mode sombre
        } else {
            disableDarkMode(); // Désactiver le mode sombre
        }
    });

    function enableDarkMode() {
        
        body.style.background = '#1f1f1f';
        body.style.color = '#f2f2f2';

        sections.forEach(section => {
            section.style.background = '#1f1f1f';
            section.style.color = '#f2f2f2';
            section.style.borderTopStyle = 'solid';
            section.style.borderColor = '#454545';
        });


        cards.forEach(card => {
            card.style.background = '#393939';
            card.style.color = '#f2f2f2';
            card.style.borderColor = 'black';
        });

        modals.forEach(modal => {
            modal.style.background = '#393939';
            modal.style.color = '#f2f2f2';
            modal.style.borderColor = 'black';
        });

        // m.forEach(modal => {
        //     modal.style.background = '#454545';
        // });

        modalsHead.forEach(modalH => {
            modalH.style.background = '#454545';
            modalH.style.color = '#f2f2f2';
            modalH.style.borderColor = 'black';
        });

        cardsHeader.forEach(head => {
            head.style.background = '#454545';
            head.style.color = '#f2f2f2';
        });

        spanDateEvent.forEach(span => {
            span.setAttribute('text-muted');
            span.style.color = '#f2f2f2';
        });

        tables.forEach(table => {
            table.classList.remove('table-striped');
            table.style.color = '#f2f2f2';
        });

        asides.forEach(aside => {
            aside.style.color = '#f2f2f2';
        });

        buttons.forEach(button => {
            button.style.background = '#0E1D55';
            button.style.color = '#f2f2f2';
        });
   }

    function disableDarkMode() {
        body.style.background = '#f2f2f2';
        body.style.color = 'black';

        sections.forEach(section => {
            section.style.background = 'white';
            section.style.color = 'black';
            section.style.borderTopStyle = 'none';
            section.style.borderColor = 'transparent';
        });

        sectionsG.forEach(sectionG => {
            sectionG.style.background = '#f8f8f8';
        });

        active.forEach(active => {
            active.style.background = '#0E1D55';
            active.style.color = 'red';
        });

        cards.forEach(card => {
            card.style.background = 'white';
            card.style.color = 'black';
            card.style.borderColor = '#ccc';
        });

        cardsHeader.forEach(head => {
            head.style.background = '#f7f7f7';
            head.style.color = 'black';
        });

        modals.forEach(modal => {
            modal.style.background = 'white';
            modal.style.color = 'black';
            modal.style.borderColor = 'black';
        });

        modalsHead.forEach(modalH => {
            modalH.style.background = '#f1f1f1';
            modalH.style.color = 'black';
            modalH.style.borderColor = 'black';
        });

        spanDateEvent.forEach(span => {
            span.setAttribute('text-muted', 'true');
            span.style.color = '#6c757d';
        });

        tables.forEach(table => {
            table.classList.add('table-striped');
            table.style.color = 'black';
        });

        asides.forEach(aside => {
            aside.style.color = 'black';
        });

        buttons.forEach(button => {
            button.style.background ="#0E1D55";
            button.style.color = "white";
        });
    }
});