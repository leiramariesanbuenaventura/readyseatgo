document.addEventListener("DOMContentLoaded", function ()  {

    // DOM Elements
    const signupFieldSection = document.getElementById('signup-field-section');
    const formSections = document.querySelectorAll('.form-section');
    const progressItems = document.querySelectorAll('.stepper-item');
    const accordionButtons = document.querySelectorAll('.accordion-button');
    const accordionItems = document.querySelectorAll('.progress-item');    
    const togglePassword = document.querySelector('.toggle-password');
    const passwordInput = document.getElementById('password-input');
    const confirmPasswordInput = document.getElementById('confirm-password-input');
    // 1. Password toggle functionality

if (togglePassword && passwordInput && confirmPasswordInput) {
    togglePassword.addEventListener('click', function () {
        const isHidden = passwordInput.type === 'password';

        passwordInput.type = isHidden ? 'text' : 'password';
        confirmPasswordInput.type = isHidden ? 'text' : 'password';

        this.classList.toggle('fa-eye-slash');
        this.classList.toggle('fa-eye');

        // Debug log
        console.log('Password:', passwordInput.value);
        console.log('Confirm:', confirmPasswordInput.value);
        console.log('Types:', passwordInput.type, confirmPasswordInput.type);
    });
} else {
    console.log("Inputs or toggle icon not found.");
}

    // 2. Section to accordion mapping
    const sectionAccordionMap = {
        'signup-field-container-p1': 'flush-collapseOne',
        'signup-field-container-p2': 'flush-collapseTwo',
        'signup-field-container-p3': 'flush-collapseThree',
        'signup-field-container-p4': 'flush-collapseFour'
    };
    
    // Initialize
    let currentSection = 0;

    // 3. Floating labels
    document.querySelectorAll('.form-control').forEach(input => {
        const label = input.nextElementSibling;

        if (input && label && input.value.trim() !== '') {
            label.classList.add('active');
        }

        input.addEventListener('input', function() {
            if (label && this.value.trim() !== '') {
                label.classList.add('active');
            } else if (label) {
                label.classList.remove('active');
            }
        });

        input.addEventListener('focus', function() {
            if (label) label.classList.add('active');
        });

        input.addEventListener('blur', function() {
            if (label && this.value.trim() === ' ') {
                label.classList.remove('active');
            }
        });
    });

    // Code input handling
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

    // 5. Intersection Observer for section visibility
    const observerOptions = {
        root: null,
        threshold: 0.5,
        rootMargin: '0px 0px -40% 0px'
    };

    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const sectionId = entry.target.id;
                const accordionId = sectionAccordionMap[sectionId];
                const sectionIndex = Array.from(formSections).indexOf(entry.target);
                
                if (accordionId && sectionIndex >= 0) {
                    updateActiveSection(sectionIndex);
                    updateAccordionState(accordionId, true); // Use the updated state function
                }
            }
        });
    }, observerOptions);

    // Observe each form section
    formSections.forEach(section => {
        sectionObserver.observe(section);
    });
    
    // 6. Accordion click handlers
    accordionButtons.forEach((button, index) => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            scrollToSection(index);
        });
    });

    // 7. Form submission
    document.getElementById('create-account')?.addEventListener('click', function(e) {
        e.preventDefault();
        alert('Account created successfully!');
    });
    
    // 8. Verify email button
    document.getElementById('verify-email')?.addEventListener('click', function(e) {
        // Observe all form sections
        document.querySelectorAll('.form-section').forEach(section => {
            observer.observe(section);
        });
        
        // Also update on scroll for sections leaving view
        window.addEventListener('scroll', function() {
            updateAccordionBasedOnVisibility();
        });
        
        // Initial update
        updateAccordionBasedOnVisibility();
    });
    
    // 9. Initialize active section and accordion state
    updateActiveSection(0);
    setTimeout(() => {
            updateAccordionState('flush-collapseOne', true);
        }, 150); // You can increase this to 200 if needed
    
    setTimeout(() => {
        formSections.forEach((section, index) => {
            const rect = section.getBoundingClientRect();
            if (rect.top <= window.innerHeight / 2 && rect.bottom >= window.innerHeight / 2) {
                updateActiveSection(index);
            }
        });
    }, 100);
    
    // Helper function to map section IDs to accordion IDs
    function getAccordionIdForSection(sectionId) {
        const mapping = {
            'signup-field-container-p1': 'flush-collapseOne',
            'signup-field-container-p2': 'flush-collapseTwo',
            'signup-field-container-p3': 'flush-collapseThree',
            'signup-field-container-p4': 'flush-collapseFour'
        };
        return mapping[sectionId];
    }

    // 10. Updated accordion state function
function updateAccordionState(accordionId, shouldExpand) {
    const accordion = document.getElementById(accordionId);
    const button = document.querySelector(`[data-bs-target="#${accordionId}"]`);

    if (accordion && button) {
        // Force reflow to ensure layout is ready
        accordion.offsetHeight;

        // Always recreate the instance to ensure proper state
        const collapseInstance = bootstrap.Collapse.getOrCreateInstance(accordion, { toggle: false });

        if (shouldExpand) {
            collapseInstance.show();
            button.classList.remove('collapsed');
            button.setAttribute('aria-expanded', 'true');
        } else {
            collapseInstance.hide();
            button.classList.add('collapsed');
            button.setAttribute('aria-expanded', 'false');
        }
    }
}

    // 11. Active section update logic
    function updateActiveSection(index) {
        if (currentSection === index) return;
        currentSection = index;
        
        // Update progress bar
        progressItems.forEach((item, i) => {
            item.classList.remove('active', 'completed');
            
            if (i < index) {
                item.classList.add('completed');
                // Add this to ensure the connecting line stays colored
                if (i < progressItems.length - 1) {
                    item.classList.add('completed-line');
                }
            } else if (i === index) {
                item.classList.add('active');
            }
        });
        
        // Update form sections
        formSections.forEach((section, i) => {
            section.classList.toggle('active-section', i === index);
        });
    }

    // 12. Scroll to specific section
    function scrollToSection(index) {
        if (index >= 0 && index < formSections.length) {
            formSections[index].scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
            // Force update the active section after scroll completes
            setTimeout(() => {
                updateActiveSection(index);
            }, 300);
        }
    }

    // 13. Update accordion state based on visibility of sections
    function updateAccordionBasedOnVisibility() {
        const sections = [
            { id: 'signup-field-container-p1', accordionId: 'flush-collapseOne' },
            { id: 'signup-field-container-p2', accordionId: 'flush-collapseTwo' },
            { id: 'signup-field-container-p3', accordionId: 'flush-collapseThree'},
            { id: 'signup-field-container-p4', accordionId: 'flush-collapseFour'}
        ];

        sections.forEach(section => {
            const element = document.getElementById(section.id);
            const accordion = document.getElementById(section.accordionId);
            const button = document.querySelector(`[data-bs-target="#${section.accordionId}"]`);

            if (element && accordion && button) {
                const rect = element.getBoundingClientRect();
                const isVisible = (rect.top < window.innerHeight * 1.5) && (rect.bottom > 0);

                // Initialize Bootstrap Collapse if not already done
                const collapseInstance = new bootstrap.Collapse(accordion, {
                    toggle: false
                });

                if (isVisible) {
                    collapseInstance.show();
                    button.classList.remove('collapsed');
                    button.setAttribute('aria-expanded', 'true');
                } else {
                    collapseInstance.hide();
                    button.classList.add('collapsed');
                    button.setAttribute('aria-expanded', 'false');
                }
            }
        });
    }

});
