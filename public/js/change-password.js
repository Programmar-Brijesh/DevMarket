document.addEventListener("DOMContentLoaded", function () {
    // --- 1. Show / Hide Password Toggles ---
    const toggleButtons = document.querySelectorAll(".toggle-password");

    toggleButtons.forEach((button) => {
        button.addEventListener("click", function () {
            // Find the closest input relative to this button
            const input = this.parentElement.querySelector("input");
            const icon = this.querySelector("i");

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            }
        });
    });

    // --- 2. Live Password Strength & Requirements Validation ---
    const newPasswordInput = document.getElementById("password");
    const confirmPasswordInput = document.getElementById(
        "password_confirmation",
    );
    const submitBtn = document.getElementById("submitBtn");
    const matchError = document.getElementById("matchError");

    // Requirements DOM nodes
    const reqLength = document.getElementById("req-length");
    const reqUpper = document.getElementById("req-upper");
    const reqLower = document.getElementById("req-lower");
    const reqNumber = document.getElementById("req-number");
    const reqSpecial = document.getElementById("req-special");

    // Strength Meter DOM nodes
    const strengthBar = document.getElementById("strength-bar");
    const strengthText = document.getElementById("strength-text");

    // Validation Regex Rules
    const rules = {
        length: /.{8,}/,
        upper: /[A-Z]/,
        lower: /[a-z]/,
        number: /[0-9]/,
        special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/,
    };

    function validatePassword() {
        const val = newPasswordInput.value;
        let score = 0;

        // Helper to update requirement UI
        function updateRequirementState(reqElement, isValid) {
            const icon = reqElement.querySelector("i");
            if (isValid) {
                reqElement.classList.add("valid");
                icon.classList.remove("bi-circle");
                icon.classList.add("bi-check-circle-fill");
                score++;
            } else {
                reqElement.classList.remove("valid");
                icon.classList.add("bi-circle");
                icon.classList.remove("bi-check-circle-fill");
            }
        }

        // Check Rules
        updateRequirementState(reqLength, rules.length.test(val));
        updateRequirementState(reqUpper, rules.upper.test(val));
        updateRequirementState(reqLower, rules.lower.test(val));
        updateRequirementState(reqNumber, rules.number.test(val));
        updateRequirementState(reqSpecial, rules.special.test(val));

        // Update Strength Meter UI
        updateStrengthMeter(score, val.length);

        // Final Submit Button State Check
        checkFormValidity(score);
    }

    function updateStrengthMeter(score, length) {
        // Default State
        if (length === 0) {
            strengthBar.style.width = "0%";
            strengthBar.className = "progress-bar transition-all";
            strengthText.textContent = "None";
            strengthText.className = "small fw-bold transition-all text-muted";
            return;
        }

        // Mapping Score to UI
        let width = "0%";
        let colorClass = "";
        let label = "";
        let textColor = "";

        switch (score) {
            case 1:
            case 2:
                width = "25%";
                colorClass = "bg-danger";
                label = "Very Weak";
                textColor = "text-danger";
                break;
            case 3:
                width = "50%";
                colorClass = "bg-warning";
                label = "Weak";
                textColor = "text-warning";
                break;
            case 4:
                width = "75%";
                colorClass = "bg-info";
                label = "Good";
                textColor = "text-info";
                break;
            case 5:
                width = "100%";
                colorClass = "bg-success";
                label = "Very Strong";
                textColor = "text-success";
                break;
        }

        strengthBar.style.width = width;
        strengthBar.className = `progress-bar transition-all ${colorClass}`;
        strengthText.textContent = label;
        strengthText.className = `small fw-bold transition-all ${textColor}`;
    }

    // --- 3. Match Validation & Button Enabling ---
    function checkFormValidity(score) {
        const val1 = newPasswordInput.value;
        const val2 = confirmPasswordInput.value;
        const currentPass = document.getElementById("current_password").value;

        // Check if passwords match
        const isMatch = val1 === val2 && val2 !== "";

        if (!isMatch && val2.length > 0) {
            confirmPasswordInput.classList.add("is-invalid");
            matchError.style.display = "block";
        } else {
            confirmPasswordInput.classList.remove("is-invalid");
            matchError.style.display = "none";
        }

        // Enable submit if password >= 8 chars, passwords match, and current password is filled
        if (val1.length >= 8 && isMatch && currentPass.length > 0) {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    }

    // Attach Listeners
    if (newPasswordInput) {
        newPasswordInput.addEventListener("input", validatePassword);
    }

    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener("input", () => {
            // Trigger check validity (which relies on the score from validatePassword)
            validatePassword();
        });
    }

    const currentPassInput = document.getElementById("current_password");
    if (currentPassInput) {
        currentPassInput.addEventListener("input", validatePassword);
    }

    // --- 4. Loading State on Form Submit ---
    const form = document.getElementById("changePasswordForm");
    if (form) {
        form.addEventListener("submit", function (e) {
            if (form.checkValidity() === false || submitBtn.disabled === true) {
                e.preventDefault();
                e.stopPropagation();
            } else {
                const submitBtns = document.querySelectorAll(".btn-save");
                submitBtns.forEach((btn) => {
                    const originalText = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Securing...`;

                    // Fallback to restore if navigation prevents default
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }, 5000);
                });
            }
            form.classList.add("was-validated");
        });
    }
});
