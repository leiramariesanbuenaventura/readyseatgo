document.addEventListener("DOMContentLoaded", function () {
    // ==========================
    // Select DOM Elements
    // ==========================
    const passwordInput = document.getElementById("password-input");
    const togglePasswordIcon = document.getElementById("toggle-password");

    // ==========================
    // Toggle Password Visibility
    // ==========================
    togglePasswordIcon.addEventListener("click", function () {
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            togglePasswordIcon.classList.remove("fa-eye"); 
            togglePasswordIcon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            togglePasswordIcon.classList.remove("fa-eye-slash");
            togglePasswordIcon.classList.add("fa-eye");
        }
    });

    // ==========================
    // Floating Label Effect
    // ==========================
    const floatingInputs = document.querySelectorAll(".form-control.form-control-lg"); 

    floatingInputs.forEach((input) => {
        const label = input.nextElementSibling;
        if (label && label.classList.contains("form-label")) {
         
            if (input.value.trim() !== "") {
                label.classList.add("active");
            } 

            // Handle input events
            input.addEventListener("input", function () {
                if (this.value.trim() !== "") {
                    label.classList.add("active"); 
                } else {
                    label.classList.remove("active"); 
                }
            });

            // Handle focus and blur events
            input.addEventListener("focus", function () {
                label.classList.add("active");
            });
            input.addEventListener("blur", function () {
                // Do not remove the active class if there is content
                if (this.value.trim() === "") {
                    label.classList.remove("active");
                }
            });
        }
    });
    // ==========================
    // Floating Label for Dropdown
    // ==========================
    const selectElement = document.getElementById("attendee-type");
    const selectLabel = document.getElementById("lbl-attendee");

    if (selectElement && selectLabel) {
        console.log("Select Element:", selectElement);
        console.log("Select Label:", selectLabel);

        // Check if a dropdown item is selected on page load
        if (selectElement.value !== "") {
            selectLabel.classList.add("active");
        }

        // Handle dropdown change event
        selectElement.addEventListener("change", function () {
            console.log("Dropdown value changed:", this.value);
            if (this.value !== "") {
                selectLabel.classList.add("active");
            } else {
                selectLabel.classList.remove("active");
            }
        });

        // Handle blur event
        selectElement.addEventListener("blur", function () {
            console.log("Dropdown blurred:", this.value);
            if (this.value === "") {
                selectLabel.classList.remove("active");
            }
        });
    } else {
        console.error("Select element or label not found!");
    }


    //PROGRESS
    // DOM Elements
    const signupFieldSection = document.getElementById('signup-field-section');
    const formSections = document.querySelectorAll('.form-section');
    const progressItems = document.querySelectorAll('.stepper-item');
    const accordionButtons = document.querySelectorAll('.accordion-button');
    const accordionItems = document.querySelectorAll('.progress-item');    
    // Initialize
    let currentSection = 0;
    
    // Password toggle
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    }
    
    // Floating labels
    document.querySelectorAll('.form-control').forEach(input => {
        const label = input.nextElementSibling;
        
        if (input.value.trim() !== '') {
            label.classList.add('active');
        }
        
        input.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                label.classList.add('active');
            } else {
                label.classList.remove('active');
            }
        });
        
        input.addEventListener('focus', function() {
            label.classList.add('active');
        });
        
        input.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                label.classList.remove('active');
            }
        });
    });
    
    // Verification code inputs
    const codeInputs = document.querySelectorAll('.code-input');
    codeInputs.forEach((input, index) => {
        input.addEventListener('input', function() {
            if (this.value.length === 1 && index < codeInputs.length - 1) {
                codeInputs[index + 1].focus();
            }
        });
        
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && this.value.length === 0 && index > 0) {
                codeInputs[index - 1].focus();
            }
        });
    });

    // Intersection Observer for section visibility
    const observerOptions = {
        root: signupFieldSection,
        threshold: 0.5,
        rootMargin: '0px 0px -50% 0px'
    };

    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            const sectionIndex = Array.from(formSections).indexOf(entry.target);
            
            if (entry.isIntersecting) {
                updateActiveSection(sectionIndex);
            }
        });
    }, observerOptions);

    // Observe each form section
    formSections.forEach(section => {
        sectionObserver.observe(section);
    });
    
    // Accordion click handlers
    accordionButtons.forEach((button, index) => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            scrollToSection(index);
        });
    });
    
    // Update active section
    function updateActiveSection(index) {
        if (currentSection === index) return;
        
        currentSection = index;
        
        // Update progress bar
        progressItems.forEach((item, i) => {
            item.classList.remove('active', 'completed');
            
            if (i < index) {
                item.classList.add('completed');
            } else if (i === index) {
                item.classList.add('active');
            }
        });
        
        // Update form sections
        formSections.forEach((section, i) => {
            if (i === index) {
                section.classList.add('active-section');
            } else {
                section.classList.remove('active-section');
            }
        });
        
        // Update accordion
        accordionButtons.forEach((button, i) => {
            if (i === index) {
                button.classList.remove('collapsed');
                button.setAttribute('aria-expanded', 'true');
                accordionItems[i].querySelector('.accordion-collapse').classList.add('show');
            } else {
                button.classList.add('collapsed');
                button.setAttribute('aria-expanded', 'false');
                accordionItems[i].querySelector('.accordion-collapse').classList.remove('show');
            }
        });
    }
    
    // Scroll to section
    function scrollToSection(index) {
        if (index >= 0 && index < formSections.length) {
            signupFieldSection.scrollTo({
                top: formSections[index].offsetTop,
                behavior: 'smooth'
            });
        }
    }
    
    // Initialize
    updateActiveSection(0);
    
    // Form submission
    document.getElementById('create-account')?.addEventListener('click', function(e) {
        e.preventDefault();
        alert('Account created successfully!');
        // Add actual form submission logic here
    });
    
    // Verify email button
    document.getElementById('verify-email')?.addEventListener('click', function(e) {
        e.preventDefault();
        const email = document.getElementById('email').value;
        
        if (!email) {
            alert('Please enter your email first');
            return;
        }
        
        // Simulate sending verification code
        this.disabled = true;
        const timer = document.getElementById('timer');
        timer.classList.remove('d-none');
        
        let timeLeft = 90;
        const timerInterval = setInterval(() => {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            timer.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                document.getElementById('resend-code').disabled = false;
                timer.classList.add('d-none');
            }
            
            timeLeft--;
        }, 1000);
        
        alert(`Verification code sent to ${email}`);
    });
});