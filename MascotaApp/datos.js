const nombre = document.querySelector('.nombre');
const especie = document.querySelector('.especie');
const edad = document.querySelector('.edad');
const peso = document.querySelector('.peso');
const btnGuardar = document.querySelector('.btn-guardar-datos');

function datos(e) {
    if (nombre.value.length > 10) {
        e.preventDefault();
        alert("Nombre demasiado largo (10 caracteres o menos)");
    } else if (especie.value.length > 10) {
        e.preventDefault();
        alert("Especie demasiado larga (10 caracteres o menos)");
    } else if (edad.value.length > 2) {
        e.preventDefault();
        alert("Edad demasiado larga (2 caracteres o menos)");
    } else if (peso.value.length > 3) {
        e.preventDefault();
        alert("Peso demasiado largo (3 caracteres o menos)");
    } else if (nombre.value === "") {
        e.preventDefault();
        alert("Por favor complete todos los campos");
    } else if (especie.value === "") {
        e.preventDefault();
        alert("Por favor complete todos los campos");
    } else if (edad.value === "") {
        e.preventDefault();
        alert("Por favor complete todos los campos");
    } else if (peso.value === "") {
        e.preventDefault();
        alert("Por favor complete todos los campos");
    }
}

btnGuardar.addEventListener('click', datos);
