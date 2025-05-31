document.addEventListener("DOMContentLoaded", function () {
    // ==========================
    // Select DOM Elements
    // ==========================
    const passwordInput = document.getElementById("password-input");
    const togglePasswordIcon = document.getElementById("toggle-password");

    // ==========================
    // Toggle Password Visibility
    // ==========================
    if (passwordInput && togglePasswordIcon) {
        togglePasswordIcon.addEventListener("click", function () {
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                togglePasswordIcon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                passwordInput.type = "password";
                togglePasswordIcon.classList.replace("fa-eye-slash", "fa-eye");
            }
        });
    }

    // ==========================
    // Floating Label Effect
    // ==========================
    const floatingInputs = document.querySelectorAll(".form-control.form-control-lg");

    // Helper Function: Handle Floating Label Logic
    function handleFloatingLabel(input, label) {
        const updateLabelState = () => {
            if (input.value.trim() !== "") {
                label.classList.add("active");
            } else {
                label.classList.remove("active");
            }
        };

        // Initial Check on Page Load
        updateLabelState();

        // Handle Input Events
        input.addEventListener("input", updateLabelState);

        // Handle Focus and Blur Events
        input.addEventListener("focus", () => label.classList.add("active"));
        input.addEventListener("blur", updateLabelState);
    }

    // Apply Floating Label Logic to All Inputs
    floatingInputs.forEach((input) => {
        const label = input.nextElementSibling;
        if (label && label.classList.contains("form-label")) {
            handleFloatingLabel(input, label);
        }
    });
});