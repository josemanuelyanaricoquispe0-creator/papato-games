function mostrarError(id, mensaje) {
    const elemento = document.querySelector(id);
    if (elemento) elemento.textContent = mensaje;
}

function limpiarErrores() {
    mostrarError("#errorNombre", "");
    mostrarError("#errorCorreo", "");
    mostrarError("#errorTelefono", "");
    mostrarError("#errorPassword", "");
    mostrarError("#errorConfirmar", "");
    mostrarError("#errorCodigo", "");
}

function validarNombre(nombre) {
    return /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{3,80}$/.test(nombre);
}

function validarCorreo(correo) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo);
}

function validarTelefonoBolivia(telefono) {
    if (telefono.trim() === "") return true;
    return /^[0-9]{8}$/.test(telefono);
}

function validarPasswordSegura(password) {
    return (
        password.length >= 8 &&
        /[A-ZÁÉÍÓÚÑ]/.test(password) &&
        /[a-záéíóúñ]/.test(password) &&
        /[0-9]/.test(password) &&
        /[\W_]/.test(password)
    );
}

function actualizarReglasPassword(password) {
    const reglas = [
        { id: "#ruleLength", valido: password.length >= 8 },
        { id: "#ruleUpper", valido: /[A-ZÁÉÍÓÚÑ]/.test(password) },
        { id: "#ruleLower", valido: /[a-záéíóúñ]/.test(password) },
        { id: "#ruleNumber", valido: /[0-9]/.test(password) },
        { id: "#ruleSymbol", valido: /[\W_]/.test(password) }
    ];

    reglas.forEach((regla) => {
        const elemento = document.querySelector(regla.id);
        if (!elemento) return;

        const icon = elemento.querySelector("i");

        if (regla.valido) {
            elemento.classList.add("valid");
            elemento.classList.remove("invalid");
            if (icon) icon.className = "bi bi-check-circle-fill";
        } else {
            elemento.classList.add("invalid");
            elemento.classList.remove("valid");
            if (icon) icon.className = "bi bi-circle";
        }
    });
}

document.querySelectorAll(".btn-eye").forEach((btn) => {
    btn.addEventListener("click", () => {
        const target = btn.dataset.target;
        const input = document.querySelector(`#${target}`);
        const icon = btn.querySelector("i");

        if (!input) return;

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        }
    });
});

const inputTelefono = document.querySelector("#telefono");

if (inputTelefono) {
    inputTelefono.addEventListener("input", () => {
        inputTelefono.value = inputTelefono.value.replace(/\D/g, "").slice(0, 8);
    });
}

const inputPassword = document.querySelector("#password");

if (inputPassword) {
    inputPassword.addEventListener("input", () => {
        actualizarReglasPassword(inputPassword.value);
    });

    actualizarReglasPassword("");
}

const inputCodigo = document.querySelector("#codigo");

if (inputCodigo) {
    inputCodigo.addEventListener("input", () => {
        inputCodigo.value = inputCodigo.value.replace(/\D/g, "").slice(0, 6);
    });
}

const formLogin = document.querySelector("#formLogin");

if (formLogin) {
    formLogin.addEventListener("submit", (e) => {
        limpiarErrores();

        const correo = document.querySelector("#correo").value.trim();
        const password = document.querySelector("#password").value.trim();

        let valido = true;

        if (correo === "") {
            mostrarError("#errorCorreo", "El correo no puede estar vacío.");
            valido = false;
        } else if (!validarCorreo(correo)) {
            mostrarError("#errorCorreo", "Ingresa un correo válido.");
            valido = false;
        }

        if (password === "") {
            mostrarError("#errorPassword", "La contraseña no puede estar vacía.");
            valido = false;
        }

        if (!valido) e.preventDefault();
    });
}

const formRegistro = document.querySelector("#formRegistro");

if (formRegistro) {
    formRegistro.addEventListener("submit", (e) => {
        limpiarErrores();

        const nombre = document.querySelector("#nombre").value.trim();
        const correo = document.querySelector("#correo").value.trim();
        const telefono = document.querySelector("#telefono").value.trim();
        const password = document.querySelector("#password").value.trim();
        const confirmar = document.querySelector("#confirmar").value.trim();

        let valido = true;

        if (nombre === "") {
            mostrarError("#errorNombre", "El nombre no puede estar vacío.");
            valido = false;
        } else if (!validarNombre(nombre)) {
            mostrarError("#errorNombre", "Solo letras y espacios, mínimo 3 caracteres.");
            valido = false;
        }

        if (correo === "") {
            mostrarError("#errorCorreo", "El correo no puede estar vacío.");
            valido = false;
        } else if (!validarCorreo(correo)) {
            mostrarError("#errorCorreo", "Ingresa un correo válido.");
            valido = false;
        }

        if (!validarTelefonoBolivia(telefono)) {
            mostrarError("#errorTelefono", "El celular debe tener exactamente 8 dígitos.");
            valido = false;
        }

        if (password === "") {
            mostrarError("#errorPassword", "La contraseña no puede estar vacía.");
            valido = false;
        } else if (!validarPasswordSegura(password)) {
            mostrarError("#errorPassword", "Debe tener mayúscula, minúscula, número, signo y 8 caracteres.");
            valido = false;
        }

        if (confirmar === "") {
            mostrarError("#errorConfirmar", "Confirma la contraseña.");
            valido = false;
        } else if (password !== confirmar) {
            mostrarError("#errorConfirmar", "Las contraseñas no coinciden.");
            valido = false;
        }

        if (!valido) e.preventDefault();
    });
}

const formCodigo = document.querySelector("#formCodigo");

if (formCodigo) {
    formCodigo.addEventListener("submit", (e) => {
        limpiarErrores();

        const codigo = document.querySelector("#codigo").value.trim();

        if (!/^[0-9]{6}$/.test(codigo)) {
            mostrarError("#errorCodigo", "El código debe tener exactamente 6 números.");
            e.preventDefault();
        }
    });
}