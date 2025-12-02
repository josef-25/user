document.addEventListener('DOMContentLoaded', function() {
    const forgotPasswordForm = document.getElementById('forgotPasswordForm');
    const formError = document.getElementById('formError');
    
    if (forgotPasswordForm) {
        forgotPasswordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;
            const email = document.getElementById('email').value.trim();
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            // Clear previous errors
            clearAllErrors();

            // Validation
            if (!validateEmailField(email)) {
                isValid = false;
            }

            if (!validatePasswordField(newPassword)) {
                isValid = false;
            }

            if (!validateConfirmPasswordField(newPassword, confirmPassword)) {
                isValid = false;
            }

            if (isValid) {
                this.submit();
            } else {
                formError.textContent = 'Please fix the errors above before submitting.';
                formError.style.display = 'block';
            }
        });

        // Real-time validation
        setupRealTimeValidation();
    }

    function clearAllErrors() {
        document.querySelectorAll('.error').forEach(error => {
            error.textContent = '';
            error.style.display = 'none';
        });
        formError.style.display = 'none';
        formError.textContent = '';
    }

    function validateEmailField(email) {
        if (email === '') {
            showError('emailError', 'Email is required');
            return false;
        } else if (!validateEmail(email)) {
            showError('emailError', 'Please enter a valid email address');
            return false;
        }
        return true;
    }

    function validatePasswordField(password) {
        if (password === '') {
            showError('newPasswordError', 'New password is required');
            return false;
        } else if (password.length < 6) {
            showError('newPasswordError', 'Password must be at least 6 characters');
            return false;
        }
        return true;
    }

    function validateConfirmPasswordField(password, confirmPassword) {
        if (confirmPassword === '') {
            showError('confirmPasswordError', 'Please confirm your password');
            return false;
        } else if (password !== confirmPassword) {
            showError('confirmPasswordError', 'Passwords do not match');
            return false;
        }
        return true;
    }

    function showError(elementId, message) {
        const element = document.getElementById(elementId);
        element.textContent = message;
        element.style.display = 'block';
    }

    function setupRealTimeValidation() {
        const emailInput = document.getElementById('email');
        const newPasswordInput = document.getElementById('new_password');
        const confirmPasswordInput = document.getElementById('confirm_password');

        // Email real-time validation
        if (emailInput) {
            emailInput.addEventListener('input', function() {
                const errorElement = document.getElementById('emailError');
                if (this.value.trim() === '') {
                    showError('emailError', 'Email is required');
                } else if (!validateEmail(this.value.trim())) {
                    showError('emailError', 'Please enter a valid email address');
                } else {
                    errorElement.style.display = 'none';
                }
            });
        }

        // Password real-time validation
        if (newPasswordInput) {
            newPasswordInput.addEventListener('input', function() {
                const errorElement = document.getElementById('newPasswordError');
                if (this.value === '') {
                    showError('newPasswordError', 'New password is required');
                } else if (this.value.length < 6) {
                    showError('newPasswordError', 'Password must be at least 6 characters');
                } else {
                    errorElement.style.display = 'none';
                }
                
                // Also validate confirm password when password changes
                validateConfirmPasswordInRealTime();
            });
        }

        // Confirm password real-time validation
        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', function() {
                validateConfirmPasswordInRealTime();
            });
        }
    }

    function validateConfirmPasswordInRealTime() {
        const password = document.getElementById('new_password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        const errorElement = document.getElementById('confirmPasswordError');

        if (confirmPassword === '') {
            showError('confirmPasswordError', 'Please confirm your password');
        } else if (password !== confirmPassword) {
            showError('confirmPasswordError', 'Passwords do not match');
        } else {
            errorElement.style.display = 'none';
        }
    }

    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
});