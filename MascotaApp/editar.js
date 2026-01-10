const nombre = document.querySelector('.nombre');
const correo = document.querySelector('.correo');
const contrasena = document.querySelector('.contrasena');
const btnGuardar = document.querySelector('.btnGuardar');

function validar(e) {
    let nombreValido = /^[A-Za-zÁÉÍÓÚáéíóú\s]+$/;
    let correoValido = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    let contrasenaValida = /^\S+$/;

    if (nombre.value === "" || correo.value === "" || contrasena.value === "") {
        e.preventDefault();
        alert("Por favor, completa todos los campos.");
    } else if (nombre.value.length > 10) {
        e.preventDefault();
        alert("El nombre es demasiado largo.");
    } else if (correo.value.length > 15) {
        e.preventDefault();
        alert("El correo es demasiado largo.");
    } else if (contrasena.value.length > 10) {
        e.preventDefault();
        alert("La contraseña es demasiado larga.");
    } else if (!nombreValido.test(nombre.value)) {
        e.preventDefault();
        alert("El nombre no es válido. Escribe solo letras y espacios.");
    } else if (!correoValido.test(correo.value)) {
        e.preventDefault();
        alert("El correo no es válido.");
    } else if (!contrasenaValida.test(contrasena.value)) {
        e.preventDefault();
        alert("La contraseña no debe contener espacios.");
    }
}

btnGuardar.addEventListener('click', validar);
