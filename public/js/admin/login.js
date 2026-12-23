/* ================================
   Admin Neumorphism Login Script
   ================================ */
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('adminLoginForm');
    const phoneInput = document.getElementById('phone');
    const passwordInput = document.getElementById('password');
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const errorMsg = document.getElementById('loginErrorMsg');

    /* 1. Toggle password visibility */
    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';

            const icon = togglePasswordBtn.querySelector('i');
            if (icon) {
                icon.className = isHidden ? 'ti ti-eye-off' : 'ti ti-eye';
            }

            togglePasswordBtn.setAttribute(
                'aria-label',
                isHidden ? 'Hide password' : 'Show password'
            );
        });
    }

    /* 2. Client-side validation on submit */
    if (form && phoneInput && passwordInput && errorMsg) {
        form.addEventListener('submit', function (event) {
            const phone = phoneInput.value.trim();
            const password = passwordInput.value.trim();

            if (!phone) {
                event.preventDefault();
                errorMsg.textContent = 'Please enter your phone number.';
                phoneInput.focus();
                return;
            }

            if (!password) {
                event.preventDefault();
                errorMsg.textContent = 'Please enter your password.';
                passwordInput.focus();
                return;
            }

            errorMsg.textContent = '';
        });

        [phoneInput, passwordInput].forEach(function (input) {
            input.addEventListener('input', function () {
                if (errorMsg.textContent) {
                    errorMsg.textContent = '';
                }
            });
        });
    }
});
