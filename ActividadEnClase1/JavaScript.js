let modal;

document.addEventListener("DOMContentLoaded", () => {
    modal = new bootstrap.Modal(document.getElementById('modalEditar'));
});

function abrirModal() {
    document.getElementById("editNombre").value = datos.nombre;
    document.getElementById("editPeso").value = datos.peso;
    document.getElementById("editEstatura").value = datos.estatura;

    modal.show();
}

function guardarEdicion() {
    let nombre = document.getElementById("editNombre").value;
    let peso = document.getElementById("editPeso").value;
    let estatura = document.getElementById("editEstatura").value;

    // Crear formulario dinámico para reenviar datos a PHP
    let form = document.createElement("form");
    form.method = "POST";

    form.innerHTML = `
        <input name="nombre" value="${nombre}">
        <input name="peso" value="${peso}">
        <input name="estatura" value="${estatura}">
    `;

    document.body.appendChild(form);
    form.submit();
}

function limpiar() {
    document.querySelector("form").reset();

    let resultado = document.getElementById("resultado");
    if (resultado) {
        resultado.style.display = "none";
    }
}