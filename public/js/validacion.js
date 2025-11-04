/**
 * Validación del formulario de contacto en el lado del cliente
 */

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formContacto');
    const nombreInput = document.getElementById('nombre');
    const correoInput = document.getElementById('correo');
    const mensajeInput = document.getElementById('mensaje');

    // Validación en tiempo real
    nombreInput.addEventListener('blur', () => validarNombre());
    correoInput.addEventListener('blur', () => validarCorreo());
    mensajeInput.addEventListener('blur', () => validarMensaje());

    // Limpiar errores al escribir
    nombreInput.addEventListener('input', () => limpiarError('nombre'));
    correoInput.addEventListener('input', () => limpiarError('correo'));
    mensajeInput.addEventListener('input', () => limpiarError('mensaje'));

    // Validación al enviar el formulario
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const nombreValido = validarNombre();
        const correoValido = validarCorreo();
        const mensajeValido = validarMensaje();

        if (nombreValido && correoValido && mensajeValido) {
            form.submit();
        } else {
            // Hacer scroll al primer error
            const primerError = document.querySelector('.error-input');
            if (primerError) {
                primerError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                primerError.focus();
            }
        }
    });

    /**
     * Valida el campo nombre
     */
    function validarNombre() {
        const nombre = nombreInput.value.trim();
        const errorNombre = document.getElementById('errorNombre');

        if (nombre === '') {
            mostrarError('nombre', 'El nombre es obligatorio');
            return false;
        }

        if (nombre.length < 3) {
            mostrarError('nombre', 'El nombre debe tener al menos 3 caracteres');
            return false;
        }

        if (nombre.length > 100) {
            mostrarError('nombre', 'El nombre no puede exceder 100 caracteres');
            return false;
        }

        // Validar que contenga solo letras y espacios
        const regexNombre = /^[a-záéíóúñA-ZÁÉÍÓÚÑ\s]+$/;
        if (!regexNombre.test(nombre)) {
            mostrarError('nombre', 'El nombre solo puede contener letras y espacios');
            return false;
        }

        limpiarError('nombre');
        return true;
    }

    /**
     * Valida el campo correo electrónico
     */
    function validarCorreo() {
        const correo = correoInput.value.trim();
        const errorCorreo = document.getElementById('errorCorreo');

        if (correo === '') {
            mostrarError('correo', 'El correo electrónico es obligatorio');
            return false;
        }

        // Expresión regular para validar formato de email
        const regexCorreo = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!regexCorreo.test(correo)) {
            mostrarError('correo', 'Por favor, ingresa un correo electrónico válido');
            return false;
        }

        if (correo.length > 100) {
            mostrarError('correo', 'El correo no puede exceder 100 caracteres');
            return false;
        }

        limpiarError('correo');
        return true;
    }

    /**
     * Valida el campo mensaje
     */
    function validarMensaje() {
        const mensaje = mensajeInput.value.trim();
        const errorMensaje = document.getElementById('errorMensaje');

        if (mensaje === '') {
            mostrarError('mensaje', 'El mensaje es obligatorio');
            return false;
        }

        if (mensaje.length < 10) {
            mostrarError('mensaje', 'El mensaje debe tener al menos 10 caracteres');
            return false;
        }

        if (mensaje.length > 1000) {
            mostrarError('mensaje', 'El mensaje no puede exceder 1000 caracteres');
            return false;
        }

        limpiarError('mensaje');
        return true;
    }

    /**
     * Muestra un mensaje de error
     */
    function mostrarError(campo, mensaje) {
        const input = document.getElementById(campo);
        const error = document.getElementById('error' + capitalizar(campo));
        
        input.classList.add('error-input');
        error.textContent = mensaje;
        error.style.display = 'block';
    }

    /**
     * Limpia el mensaje de error
     */
    function limpiarError(campo) {
        const input = document.getElementById(campo);
        const error = document.getElementById('error' + capitalizar(campo));
        
        input.classList.remove('error-input');
        error.textContent = '';
        error.style.display = 'none';
    }

    /**
     * Capitaliza la primera letra de una cadena
     */
    function capitalizar(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }
});
