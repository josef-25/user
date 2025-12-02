document.addEventListener('DOMContentLoaded', function() {
    const editProfileForm = document.getElementById('editProfileForm');
    const formError = document.getElementById('formError');
    
    if (editProfileForm) {
        editProfileForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;
            const nickname = document.getElementById('nickname').value.trim();
            const bio = document.getElementById('bio').value.trim();
            const profilePhoto = document.getElementById('profile_photo').files[0];

            // Clear previous errors
            document.querySelectorAll('.error').forEach(error => {
                error.textContent = '';
                error.style.display = 'none';
            });
            formError.style.display = 'none';

            // Validation
            if (nickname.length > 100) {
                showError('nicknameError', 'Nickname must be less than 100 characters');
                isValid = false;
            }

            if (bio.length > 1000) {
                showError('bioError', 'Bio must be less than 1000 characters');
                isValid = false;
            }

            if (profilePhoto) {
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(profilePhoto.type)) {
                    showError('profile_photoError', 'Please select JPEG, PNG, or GIF image');
                    isValid = false;
                } else if (profilePhoto.size > 2 * 1024 * 1024) {
                    showError('profile_photoError', 'Image must be less than 2MB');
                    isValid = false;
                }
            }

            if (isValid) {
                this.submit();
            } else {
                formError.textContent = 'Please fix the errors above';
                formError.style.display = 'block';
            }
        });
    }

    function showError(elementId, message) {
        const element = document.getElementById(elementId);
        element.textContent = message;
        element.style.display = 'block';
    }
});