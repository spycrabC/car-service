const downMenu = document.querySelector('.down-menu');
const btnMenu = document.querySelector('.btnmenu');

btnMenu.addEventListener('click', function(event) {
    event.stopPropagation(); 

    downMenu.classList.toggle('active');
});

document.addEventListener('click', function() {
    downMenu.classList.remove('active');
});