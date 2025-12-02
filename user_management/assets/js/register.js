document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');
    
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;
            const name = document.getElementById('name').value.trim();
            const last_name = document.getElementById('last_name').value.trim();
            const email = document.getElementById('email').value.trim();
            const role = document.getElementById('role').value;
            const living_place = document.getElementById('living_place').value.trim();
            const birth_date = document.getElementById('birth_date').value;
            const password = document.getElementById('password').value;

            // Clear previous errors
            const errors = document.querySelectorAll('.error');
            errors.forEach(error => error.textContent = '');

            // Name validation
            if (name === '') {
                document.getElementById('nameError').textContent = 'Name is required';
                isValid = false;
            } else if (!/^[a-zA-Z\s]+$/.test(name)) {
                document.getElementById('nameError').textContent = 'Name can only contain letters and spaces';
                isValid = false;
            }

            // Last name validation
            if (last_name === '') {
                document.getElementById('last_nameError').textContent = 'Last name is required';
                isValid = false;
            } else if (!/^[a-zA-Z\s]+$/.test(last_name)) {
                document.getElementById('last_nameError').textContent = 'Last name can only contain letters and spaces';
                isValid = false;
            }

            // Email validation
            if (email === '') {
                document.getElementById('emailError').textContent = 'Email is required';
                isValid = false;
            } else if (!validateEmail(email)) {
                document.getElementById('emailError').textContent = 'Please enter a valid email address';
                isValid = false;
            }

            // Role validation
            if (role === '') {
                document.getElementById('roleError').textContent = 'Please select a role';
                isValid = false;
            }

            // Living place validation
            if (living_place === '') {
                document.getElementById('living_placeError').textContent = 'Living place is required';
                isValid = false;
            }

            // Birth date validation
            if (birth_date === '') {
                document.getElementById('birth_dateError').textContent = 'Birth date is required';
                isValid = false;
            } else if (!validateBirthDate(birth_date)) {
                document.getElementById('birth_dateError').textContent = 'You must be at least 13 years old and birth date cannot be in the future';
                isValid = false;
            }

            // Password validation - MUST MATCH PHP VALIDATION!
            if (password === '') {
                document.getElementById('passwordError').textContent = 'Password is required';
                isValid = false;
            } else if (password.length < 6) {
                document.getElementById('passwordError').textContent = 'Password must be at least 6 characters';
                isValid = false;
            }

            if (isValid) {
                this.submit();
            }
        });
    }
});

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validateBirthDate(birthDate) {
    const today = new Date();
    const birth = new Date(birthDate);
    
    if (birth > today) {
        return false;
    }
    
    const age = today.getFullYear() - birth.getFullYear();
    const monthDiff = today.getMonth() - birth.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
        return age - 1 >= 13;
    }
    return age >= 13;
}