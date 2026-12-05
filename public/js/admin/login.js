document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Password Visibility Toggle
    const togglePasswordBtn = document.querySelector('.toggle-password');
    const passwordInput = document.getElementById('password');
    
    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
                
                // Quick pop animation
                icon.style.transform = 'scale(1.2)';
                setTimeout(() => icon.style.transform = 'scale(1)', 150);
            } else {
                passwordInput.type = 'password';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            }
        });
    }

    // 2. Form Submit Loading State (To prevent double clicks and look professional)
    const loginForm = document.getElementById('adminLoginForm');
    
    if (loginForm) {
        const submitBtn = loginForm.querySelector('.btn-admin-login');
        const btnText = submitBtn.querySelector('span');
        const btnIcon = submitBtn.querySelector('i');

        loginForm.addEventListener('submit', function(e) {
            // Check Native HTML5 Validation
            if (this.checkValidity()) {
                // Disable button
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.9';
                submitBtn.style.transform = 'none';
                
                // Change Text
                btnText.textContent = 'Authenticating Securely...';
                
                // Change Icon to Spinner
                btnIcon.className = 'spinner-border spinner-border-sm';
            } else {
                // If invalid, let HTML5 handle it, but add Bootstrap was-validated class
                e.preventDefault();
                this.classList.add('was-validated');
            }
        });
    }

    // 3. Auto-remove error styles when user starts typing again
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                this.classList.remove('is-invalid');
                
                const group = this.closest('.admin-input-group');
                if (group) group.classList.remove('is-invalid-group');
                
                const errorDiv = this.closest('.form-floating-custom').querySelector('.invalid-feedback');
                if (errorDiv) errorDiv.style.display = 'none';
            }
        });
    });
});