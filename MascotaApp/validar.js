const nombre = document.querySelector(".input-nombre");
const correo = document.querySelector(".input-correo");
const contraseña = document.querySelector(".input-contraseña");
const btnEnviar = document.querySelector('.btn-enviar'); 

function validarRegtistro(e) {
    if (nombre.value !== "" && correo.value !== "" && contraseña.value !== "") {
        let nombreValido = /^[A-Za-zÁÉÍÓÚáéíóú\s]+$/; 
        let correoValido = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let contraseñaValido = /^\S+$/;

        if (!nombreValido.test(nombre.value)) {
            e.preventDefault();
            alert("El nombre no es válido, digite solo letras y espacios.");
        } else if (!correoValido.test(correo.value)) {
            e.preventDefault();
            alert("El correo no es válido.");
        } else if (!contraseñaValido.test(contraseña.value)) {
            e.preventDefault();
            alert("La contraseña no debe incluir espacios.");
        } else if (nombre.value.trim().length > 10) {
            e.preventDefault();
            alert("El nombre es demasiado largo, digite uno menor a 11 digitos.");
        } 
    } else {
        e.preventDefault();
        alert("Todos los campos son obligatorios.");
    }
};

btnEnviar.addEventListener('click', validarRegtistro);