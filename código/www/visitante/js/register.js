document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('register-form');
    const emailInput = document.getElementById('reg-email');
    const emailConfirmInput = document.getElementById('reg-email-confirm');
    const passInput = document.getElementById('reg-pass');
    const passConfirmInput = document.getElementById('reg-pass-confirm');
    const termsInput = document.getElementById('terms');
    const btnRegister = document.getElementById('btn-register');

    // Divs de error
    const errEmail = document.getElementById('error-email');
    const errEmailConfirm = document.getElementById('error-email-confirm');
    const errPass = document.getElementById('error-pass');
    const errPassConfirm = document.getElementById('error-pass-confirm');
    const errGeneral = document.getElementById('error-general');

    const clearErrors = () => {
        errEmail.style.display = 'none';
        errEmailConfirm.style.display = 'none';
        errPass.style.display = 'none';
        errPassConfirm.style.display = 'none';
        errGeneral.style.display = 'none';
        
        // Reset bordes
        [emailInput, emailConfirmInput, passInput, passConfirmInput].forEach(el => el.style.borderColor = '#ccc');
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors();

        let hasError = false;
        const email = emailInput.value.trim();
        const emailConfirm = emailConfirmInput.value.trim();
        const pass = passInput.value;
        const passConfirm = passConfirmInput.value;

        // 1. VALIDACIÓN EMAIL
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            errEmail.innerText = "Introduce una dirección de correo válida.";
            errEmail.style.display = 'block';
            emailInput.style.borderColor = 'red';
            hasError = true;
        }

        // 2. COINCIDENCIA EMAIL
        if (email !== emailConfirm) {
            errEmailConfirm.innerText = "Los correos electrónicos no coinciden.";
            errEmailConfirm.style.display = 'block';
            emailConfirmInput.style.borderColor = 'red';
            hasError = true;
        }

        // 3. REQUISITOS CONTRASEÑA (8 chars, 1 mayusc, 1 num)
        // Regex: (?=.*\d) -> un numero, (?=.*[A-Z]) -> una mayuscula, .{8,} -> min 8 chars
        const passRegex = /^(?=.*\d)(?=.*[A-Z]).{8,}$/;
        if (!passRegex.test(pass)) {
            errPass.innerText = "La contraseña no cumple los requisitos (8 caracteres, 1 mayúscula, 1 número).";
            errPass.style.display = 'block';
            passInput.style.borderColor = 'red';
            hasError = true;
        }

        // 4. COINCIDENCIA CONTRASEÑA
        if (pass !== passConfirm) {
            errPassConfirm.innerText = "Las contraseñas no coinciden.";
            errPassConfirm.style.display = 'block';
            passConfirmInput.style.borderColor = 'red';
            hasError = true;
        }

        // 5. TÉRMINOS
        if (!termsInput.checked) {
            errGeneral.innerText = "Debes aceptar los términos y condiciones.";
            errGeneral.style.display = 'block';
            hasError = true;
        }

        if (hasError) return;

        // --- ENVIAR AL SERVIDOR ---
        btnRegister.disabled = true;
        btnRegister.innerText = "Registrando...";

        try {
            const formData = new FormData();
            formData.append('correo', email);
            formData.append('password', pass);

            const response = await fetch('api/register.php', {
                method: 'POST',
                body: formData
            });

            const rawText = await response.text();
            let data;
            try {
                data = JSON.parse(rawText);
            } catch (jsonError) {
                console.error("Error PHP:", rawText);
                throw new Error("Error técnico en el servidor.");
            }

            if (data.success) {
                // ÉXITO: Redirigir al formulario de estudiante
                window.location.href = 'student-form.html';
            } else {
                // ERROR DEL SERVIDOR (ej: correo ya existe)
                errGeneral.innerText = data.message;
                errGeneral.style.display = 'block';
                
                // Si el error es específico de duplicado, marcamos el input
                if(data.type === 'exists') {
                    emailInput.style.borderColor = 'red';
                }
            }

        } catch (error) {
            console.error(error);
            errGeneral.innerText = "Error de conexión. Inténtalo más tarde.";
            errGeneral.style.display = 'block';
        } finally {
            btnRegister.disabled = false;
            btnRegister.innerText = "Registrarse";
        }
    });

    // Limpiar errores al escribir
    [emailInput, emailConfirmInput, passInput, passConfirmInput].forEach(input => {
        input.addEventListener('input', () => {
            input.style.borderColor = '#ccc';
            // Ocultamos mensajes cercanos de forma sencilla
            if(input === emailInput) errEmail.style.display = 'none';
            if(input === emailConfirmInput) errEmailConfirm.style.display = 'none';
            if(input === passInput) errPass.style.display = 'none';
            if(input === passConfirmInput) errPassConfirm.style.display = 'none';
        });
    });
});