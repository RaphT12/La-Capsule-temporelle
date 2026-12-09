let menuBouton = document.querySelector('#menu-bouton');
let menu = document.querySelector('#menu');

menuBouton.addEventListener('click', function() {
  menu.classList.toggle('show-menu');
  menuBouton.classList.toggle('close');
});

