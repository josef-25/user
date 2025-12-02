document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const formError = document.getElementById('formError');
    const serverError = document.getElementById('serverError');
    
    // Check for server-side error on page load
    if (serverError && serverError.value === 'invalid_credentials') {
        showFormError('Invalid email or password. Please try again.');
        
        // Clear password field for security
        document.getElementById('password').value = '';
    }
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            // Clear previous errors
            clearAllErrors();

            // Client-side validation only
            if (!validateEmailField(email)) {
                isValid = false;
            }

            if (!validatePasswordField(password)) {
                isValid = false;
            }

            if (isValid) {
                // Allow form to submit normally (maintains MVC)
                this.submit();
            } else {
                showFormError('Please fix the errors above before submitting.');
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
        if (formError) {
            formError.style.display = 'none';
            formError.textContent = '';
        }
    }

    function validateEmailField(email) {
        if (email === '') {
            showFieldError('emailError', 'Email is required');
            return false;
        } else if (!validateEmail(email)) {
            showFieldError('emailError', 'Please enter a valid email address');
            return false;
        }
        return true;
    }

    function validatePasswordField(password) {
        if (password === '') {
            showFieldError('passwordError', 'Password is required');
            return false;
        }
        return true;
    }

    function showFieldError(elementId, message) {
        const element = document.getElementById(elementId);
        if (element) {
            element.textContent = message;
            element.style.display = 'block';
        }
    }

    function showFormError(message) {
        // Create form error element if it doesn't exist
        let formError = document.getElementById('formError');
        if (!formError) {
            formError = document.createElement('div');
            formError.id = 'formError';
            formError.className = 'message error';
            document.querySelector('.form-box').insertBefore(formError, document.getElementById('loginForm'));
        }
        formError.textContent = message;
        formError.style.display = 'block';
    }

    function setupRealTimeValidation() {
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');

        // Email real-time validation
        if (emailInput) {
            emailInput.addEventListener('input', function() {
                const errorElement = document.getElementById('emailError');
                if (this.value.trim() === '') {
                    showFieldError('emailError', 'Email is required');
                } else if (!validateEmail(this.value.trim())) {
                    showFieldError('emailError', 'Please enter a valid email address');
                } else {
                    errorElement.style.display = 'none';
                }
            });
        }

        // Password real-time validation
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const errorElement = document.getElementById('passwordError');
                if (this.value === '') {
                    showFieldError('passwordError', 'Password is required');
                } else {
                    errorElement.style.display = 'none';
                }
            });
        }
    }

    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
});