const botonesFaq = document.querySelectorAll('.contenido-7211, .contenido-7221, .contenido-7231');

botonesFaq.forEach((boton) => {

    boton.addEventListener('click', () => {

        const contenido = boton.nextElementSibling;

        if(contenido.style.display === 'block'){

            contenido.style.display = 'none';

        }else{

            contenido.style.display = 'block';

        }

    });

});

const formularioInicio = document.querySelector('.modulo-82 form');

if(formularioInicio){

    formularioInicio.addEventListener('submit', (evento) => {

        evento.preventDefault();

        const mensajeFormulario = document.querySelector('.contenido-8281');

        if(mensajeFormulario){

            mensajeFormulario.textContent = 'Gracias. Hemos recibido tus datos correctamente.';

        }

    });

}
