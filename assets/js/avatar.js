document.addEventListener('DOMContentLoaded', function() {
  const avatarElements = {
    face: document.getElementById('face'),
    eyes: document.getElementById('eyes'),
    hair: document.getElementById('hair'),
    beard: document.getElementById('beard'),
    mouth: document.getElementById('mouth')
  };

  const optionSections = document.querySelectorAll('.option-section');
  const modifyAvatarBtn = document.getElementById('modifyAvatar');

  optionSections.forEach(function(section) {
    const options = section.querySelectorAll('.option img');
  
    options.forEach(function(option) {
      option.addEventListener('click', function() {
        const category = section.classList[1].split('-')[1];
        avatarElements[category].src = this.src;
        avatarElements[category].classList.remove('default-image');
        document.getElementById(category + 'Input').value = this.src;
      });
    });
  });

  modifyAvatarBtn.addEventListener('click', function() {
    Object.keys(avatarElements).forEach(function(category) {
      avatarElements[category].src = '';
      avatarElements[category].classList.add('default-image');
    });

    optionSections.forEach(function(section) {
      section.classList.remove('inactive');
    });
  });
});
