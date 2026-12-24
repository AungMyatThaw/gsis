/* ================================
   Admin Forgot Password (4 Steps)
   ================================ */
document.addEventListener('DOMContentLoaded', function () {
    const formContainer = document.querySelector('.neu-login-form');
    const sendOtpUrl = formContainer?.dataset.sendOtpUrl || '';
    const verifyOtpUrl = formContainer?.dataset.verifyOtpUrl || '';
    const resetUrl = formContainer?.dataset.resetUrl || '';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const stepPanels = document.querySelectorAll('.neu-step-panel');
    const stepDots = document.querySelectorAll('[data-step-indicator]');

    const step1Form = document.getElementById('forgotStep1Form');
    const step2Form = document.getElementById('forgotStep2Form');
    const step3Form = document.getElementById('forgotStep3Form');

    const emailInput = document.getElementById('resetEmail');
    const displayEmail = document.getElementById('displayEmail');
    const otpInputs = Array.from(document.querySelectorAll('.neu-otp-input'));
    const resendOtpBtn = document.getElementById('resendOtpBtn');
    const changeEmailBtn = document.getElementById('changeEmailBtn');

    const newPasswordInput = document.getElementById('newPassword');
    const confirmPasswordInput = document.getElementById('confirmPassword');

    const step1Error = document.getElementById('step1Error');
    const step2Info = document.getElementById('step2Info');
    const step2Error = document.getElementById('step2Error');
    const step3Error = document.getElementById('step3Error');

    let currentEmail = '';

    async function postJson(url, payload) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(payload),
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            const firstError = data.errors ? Object.values(data.errors).flat()[0] : null;
            throw new Error(firstError || data.message || 'Something went wrong. Please try again.');
        }

        return data;
    }

    /* 1. Step Navigation Helper */
    function goToStep(stepNumber) {
        stepPanels.forEach(function (panel) {
            panel.classList.toggle('is-active', Number(panel.dataset.step) === stepNumber);
        });

        stepDots.forEach(function (dot) {
            const dotStep = Number(dot.dataset.stepIndicator);
            dot.classList.toggle('is-active', dotStep === stepNumber);
            dot.classList.toggle('is-done', dotStep < stepNumber);
        });
    }

    /* 2. Step 1: Send OTP */
    if (step1Form && emailInput && step1Error) {
        step1Form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const email = emailInput.value.trim();
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(email)) {
                step1Error.textContent = 'Please enter a valid email address.';
                emailInput.focus();
                return;
            }

            step1Error.textContent = '';
            const submitBtn = step1Form.querySelector('button[type="submit"]');
            const labelSpan = submitBtn?.querySelector('span');
            const originalText = labelSpan ? labelSpan.textContent : 'Send OTP';

            if (submitBtn) submitBtn.disabled = true;
            if (labelSpan) labelSpan.textContent = 'Sending...';
            if (typeof window.showLoadingModal === 'function') {
                window.showLoadingModal('Please wait while we send your OTP code.');
            }

            try {
                const data = await postJson(sendOtpUrl, { email });
                currentEmail = email;

                if (displayEmail) {
                    displayEmail.textContent = email;
                }
                if (step2Info) {
                    step2Info.textContent = data.message || '';
                }
                if (step2Error) {
                    step2Error.textContent = '';
                }

                goToStep(2);
                if (otpInputs[0]) {
                    otpInputs[0].focus();
                }
            } catch (error) {
                step1Error.textContent = error.message;
            } finally {
                if (typeof window.hideLoadingModal === 'function') {
                    window.hideLoadingModal();
                }
                if (submitBtn) submitBtn.disabled = false;
                if (labelSpan) labelSpan.textContent = originalText;
            }
        });

        emailInput.addEventListener('input', function () {
            if (step1Error.textContent) {
                step1Error.textContent = '';
            }
        });
    }

    /* 3. Step 2: 6-Digit OTP Input Handling & Verification */
    otpInputs.forEach(function (input, index) {
        input.addEventListener('input', function () {
            input.value = input.value.replace(/\D/g, '').slice(0, 1);
            if (step2Error && step2Error.textContent) {
                step2Error.textContent = '';
            }
            if (input.value && otpInputs[index + 1]) {
                otpInputs[index + 1].focus();
            }
        });

        input.addEventListener('keydown', function (event) {
            if (event.key === 'Backspace' && !input.value && otpInputs[index - 1]) {
                otpInputs[index - 1].focus();
            }
        });

        input.addEventListener('paste', function (event) {
            event.preventDefault();
            const pasted = (event.clipboardData || window.clipboardData)
                .getData('text')
                .replace(/\D/g, '')
                .slice(0, otpInputs.length);

            pasted.split('').forEach(function (char, offset) {
                if (otpInputs[offset]) {
                    otpInputs[offset].value = char;
                }
            });

            const focusIdx = Math.min(pasted.length, otpInputs.length - 1);
            if (otpInputs[focusIdx]) {
                otpInputs[focusIdx].focus();
            }
        });
    });

    if (step2Form && step2Error) {
        step2Form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const otpCode = otpInputs.map(function (input) {
                return input.value;
            }).join('');

            if (otpCode.length !== otpInputs.length) {
                step2Error.textContent = 'Please enter the complete 6-digit OTP code.';
                const firstEmpty = otpInputs.find(function (input) {
                    return !input.value;
                });
                if (firstEmpty) {
                    firstEmpty.focus();
                }
                return;
            }

            step2Error.textContent = '';
            const submitBtn = step2Form.querySelector('button[type="submit"]');
            const labelSpan = submitBtn?.querySelector('span');
            const originalText = labelSpan ? labelSpan.textContent : 'Verify OTP';

            if (submitBtn) submitBtn.disabled = true;
            if (labelSpan) labelSpan.textContent = 'Verifying...';
            if (typeof window.showLoadingModal === 'function') {
                window.showLoadingModal('Please wait while we verify your OTP code.');
            }

            try {
                await postJson(verifyOtpUrl, {
                    email: currentEmail,
                    otp: otpCode,
                });

                goToStep(3);
                if (newPasswordInput) {
                    newPasswordInput.focus();
                }
            } catch (error) {
                step2Error.textContent = error.message;
            } finally {
                if (typeof window.hideLoadingModal === 'function') {
                    window.hideLoadingModal();
                }
                if (submitBtn) submitBtn.disabled = false;
                if (labelSpan) labelSpan.textContent = originalText;
            }
        });
    }

    if (resendOtpBtn && step2Info) {
        resendOtpBtn.addEventListener('click', async function () {
            if (!currentEmail) return;

            resendOtpBtn.disabled = true;
            step2Info.textContent = 'Sending new OTP...';
            if (step2Error) step2Error.textContent = '';
            if (typeof window.showLoadingModal === 'function') {
                window.showLoadingModal('Please wait while we send a new OTP code.');
            }

            try {
                const data = await postJson(sendOtpUrl, { email: currentEmail });
                step2Info.textContent = data.message || 'A new OTP code has been sent to your email.';
            } catch (error) {
                step2Info.textContent = '';
                if (step2Error) step2Error.textContent = error.message;
            } finally {
                if (typeof window.hideLoadingModal === 'function') {
                    window.hideLoadingModal();
                }
                resendOtpBtn.disabled = false;
            }
        });
    }

    if (changeEmailBtn) {
        changeEmailBtn.addEventListener('click', function () {
            otpInputs.forEach(function (input) {
                input.value = '';
            });
            if (step2Error) {
                step2Error.textContent = '';
            }
            if (step2Info) {
                step2Info.textContent = '';
            }
            goToStep(1);
            if (emailInput) {
                emailInput.focus();
            }
        });
    }

    /* 4. Step 3: Password Toggles & Reset */
    document.querySelectorAll('[data-toggle-target]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = document.getElementById(btn.dataset.toggleTarget);
            if (!target) return;

            const isHidden = target.type === 'password';
            target.type = isHidden ? 'text' : 'password';

            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = isHidden ? 'ti ti-eye-off' : 'ti ti-eye';
            }
        });
    });

    if (step3Form && newPasswordInput && confirmPasswordInput && step3Error) {
        step3Form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const newPass = newPasswordInput.value;
            const confirmPass = confirmPasswordInput.value;

            if (newPass.length < 6) {
                step3Error.textContent = 'Password must be at least 6 characters.';
                newPasswordInput.focus();
                return;
            }

            if (newPass !== confirmPass) {
                step3Error.textContent = 'Passwords do not match.';
                confirmPasswordInput.focus();
                return;
            }

            step3Error.textContent = '';
            const submitBtn = step3Form.querySelector('button[type="submit"]');
            const labelSpan = submitBtn?.querySelector('span');
            const originalText = labelSpan ? labelSpan.textContent : 'Reset Password';

            if (submitBtn) submitBtn.disabled = true;
            if (labelSpan) labelSpan.textContent = 'Updating...';
            if (typeof window.showLoadingModal === 'function') {
                window.showLoadingModal('Please wait while we update your password.');
            }

            try {
                await postJson(resetUrl, {
                    email: currentEmail,
                    password: newPass,
                    password_confirmation: confirmPass,
                });

                goToStep(4);
            } catch (error) {
                step3Error.textContent = error.message;
            } finally {
                if (typeof window.hideLoadingModal === 'function') {
                    window.hideLoadingModal();
                }
                if (submitBtn) submitBtn.disabled = false;
                if (labelSpan) labelSpan.textContent = originalText;
            }
        });

        [newPasswordInput, confirmPasswordInput].forEach(function (input) {
            input.addEventListener('input', function () {
                if (step3Error.textContent) {
                    step3Error.textContent = '';
                }
            });
        });
    }
});
