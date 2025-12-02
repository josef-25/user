document.addEventListener('DOMContentLoaded', function() {
    // Add User Form Validation
    const addUserForm = document.getElementById('addUserForm');
    if (addUserForm) {
        addUserForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (validateUserForm(this)) {
                this.submit();
            }
        });
    }

    // Edit User Form Validation
    const editUserForm = document.getElementById('editUserForm');
    if (editUserForm) {
        editUserForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (validateUserForm(this)) {
                this.submit();
            }
        });
    }
});

function validateUserForm(form) {
    let isValid = true;
    const name = form.querySelector('#name').value.trim();
    const last_name = form.querySelector('#last_name').value.trim();
    const email = form.querySelector('#email').value.trim();
    const role = form.querySelector('#role').value;
    const living_place = form.querySelector('#living_place').value.trim();
    const birth_date = form.querySelector('#birth_date').value;
    const password = form.querySelector('#password') ? form.querySelector('#password').value : null;

    // Clear previous errors
    const errors = form.querySelectorAll('.error');
    errors.forEach(error => error.textContent = '');

    // Name validation
    if (name === '') {
        form.querySelector('#nameError').textContent = 'Name is required';
        isValid = false;
    } else if (!/^[a-zA-Z\s]+$/.test(name)) {
        form.querySelector('#nameError').textContent = 'Name can only contain letters and spaces';
        isValid = false;
    }

    // Last name validation
    if (last_name === '') {
        form.querySelector('#last_nameError').textContent = 'Last name is required';
        isValid = false;
    } else if (!/^[a-zA-Z\s]+$/.test(last_name)) {
        form.querySelector('#last_nameError').textContent = 'Last name can only contain letters and spaces';
        isValid = false;
    }

    // Email validation
    if (email === '') {
        form.querySelector('#emailError').textContent = 'Email is required';
        isValid = false;
    } else if (!validateEmail(email)) {
        form.querySelector('#emailError').textContent = 'Please enter a valid email address';
        isValid = false;
    }

    // Role validation
    if (role === '') {
        form.querySelector('#roleError').textContent = 'Please select a role';
        isValid = false;
    }

    // Living place validation
    if (living_place === '') {
        form.querySelector('#living_placeError').textContent = 'Living place is required';
        isValid = false;
    }

    // Birth date validation
    if (birth_date === '') {
        form.querySelector('#birth_dateError').textContent = 'Birth date is required';
        isValid = false;
    } else if (!validateBirthDate(birth_date)) {
        form.querySelector('#birth_dateError').textContent = 'You must be at least 13 years old and birth date cannot be in the future';
        isValid = false;
    }

    // Password validation (only for add user form) - MUST MATCH PHP!
    if (password !== null) {
        if (password === '') {
            form.querySelector('#passwordError').textContent = 'Password is required';
            isValid = false;
        } else if (password.length < 6) {
            form.querySelector('#passwordError').textContent = 'Password must be at least 6 characters';
            isValid = false;
        }
    }

    return isValid;
}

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