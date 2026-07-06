const botonMenu = document.querySelector('.contenido-m131');
const menuPrincipal = document.querySelector('.menu');

if(botonMenu && menuPrincipal){

    botonMenu.addEventListener('click', () => {

        menuPrincipal.classList.toggle('activo');

    });

}