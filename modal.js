document.addEventListener("DOMContentLoaded", function() {
    // Obtener el modal
    var modal = document.getElementById('myModal');
    if (!modal) return; // La página no tiene ventana de imagen ampliada

    // Obtener todas las imágenes que deben abrir el modal
    var images = document.querySelectorAll('.img-plato-carta img');

    // Obtener la imagen grande dentro del modal
    var modalImg = document.getElementById('img01');

    // Recorrer todas las imágenes y agregar el evento onclick
    images.forEach(function(image) {
        image.onclick = function() {
            modal.style.display = 'block';
            modalImg.src = this.src;
        }
    });

    // Obtener el elemento de cierre y agregar el evento onclick para cerrar el modal
    var span = document.getElementsByClassName('close')[0];
    span.onclick = function() {
        modal.style.display = 'none';
    }

    // Cerrar el modal haciendo clic fuera de él
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
});
