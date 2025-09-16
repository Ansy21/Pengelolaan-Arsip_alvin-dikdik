/**
 * Login Page JavaScript (Fixed)
 * Tidak menghalangi submit form ke proses_login.php
 */

document.addEventListener('DOMContentLoaded', function () {
    initializePasswordToggle();
    initializeInputValidation();
    initializeFormSubmission();
    initializeToast();
});

/**
 * Toggle password visibility
 */
function initializePasswordToggle() {
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;

            const icon = this.querySelector('i');
            if (type === 'password') {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    }
}

/**
 * Input validation (ringan)
 */
function initializeInputValidation() {
    const inputs = document.querySelectorAll('.form-input');

    inputs.forEach(input => {
        input.addEventListener('blur', validateInput);
        input.addEventListener('input', function () {
            clearInputError(this);
        });
    });
}

function validateInput() {
    const value = this.value.trim();
    const inputName = this.name;

    clearInputError(this);

    if (!value) {
        showInputError(this, `${inputName === 'username' ? 'Username' : 'Password'} harus diisi`);
        return false;
    }

    return true;
}

function showInputError(input, message) {
    clearInputError(input);

    input.classList.add('error');
    input.style.borderColor = 'var(--error-color)';

    const errorElement = document.createElement('div');
    errorElement.className = 'input-error';
    errorElement.textContent = message;
    input.parentElement.appendChild(errorElement);
}

function clearInputError(input) {
    input.classList.remove('error');
    input.style.borderColor = '';

    const errorElement = input.parentElement.querySelector('.input-error');
    if (errorElement) {
        errorElement.remove();
    }
}

/**
 * Handle form submission
 */
function initializeFormSubmission() {
    const form = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');

    if (!form) return;

    form.addEventListener('submit', function (e) {
        let isValid = true;
        const inputs = form.querySelectorAll('.form-input');

        inputs.forEach(input => {
            if (!validateInput.call(input)) {
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
            return;
        }

        // tampilkan loading state, biarkan form tetap submit ke PHP
        showLoadingState(loginBtn);
    });
}

function showLoadingState(button) {
    const btnText = button.querySelector('.btn-text');
    const btnLoading = button.querySelector('.btn-loading');

    if (btnText && btnLoading) {
        btnText.style.display = 'none';
        btnLoading.style.display = 'inline-block';
    }

    button.disabled = true;
}

/**
 * Error toast handler
 */
function initializeToast() {
    const toast = document.getElementById('errorToast');
    const closeToast = document.getElementById('closeToast');

    if (closeToast) {
        closeToast.addEventListener('click', hideErrorToast);
    }

    if (toast && toast.style.display !== 'none') {
        setTimeout(hideErrorToast, 5000);
    }
}

function hideErrorToast() {
    const toast = document.getElementById('errorToast');
    if (toast) {
        toast.style.display = 'none';
    }
}

document.addEventListener("DOMContentLoaded", function () {
    // Ambil elemen form login
    const form = document.querySelector("form");

    // Kalau ada toast error dari PHP, langsung tampilkan
    const toast = document.getElementById("errorToast");
    const closeToast = document.getElementById("closeToast");

    if (toast) {
        // Tampilkan
        toast.style.display = "flex";

        // Auto hide setelah 5 detik
        setTimeout(() => {
            toast.style.display = "none";
        }, 5000);

        // Bisa ditutup manual
        if (closeToast) {
            closeToast.addEventListener("click", () => {
                toast.style.display = "none";
            });
        }
    }

    // Pastikan form submit jalan normal
    if (form) {
        form.addEventListener("submit", function () {
        });
    }
});

