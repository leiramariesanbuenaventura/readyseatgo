<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title><?= esc($PageTitle) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">

  <!-- Bootstrap CSS -->
  <script src="<?= base_url('public/js/animation.js') ?>"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap & jQuery JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Font Awesome Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('public/css/signup.css') ?>">
</head>

<body>
  <!-- Progress Bar -->
  <div id="progress-bar">
    <div class="stepper-wrapper">
      <div class="stepper-item active">
        <div class="step-counter">1</div>
        <div class="step-name">General</div>
      </div>
      <div class="stepper-item">
        <div class="step-counter">2</div>
        <div class="step-name">Affiliation</div>
      </div>
      <div class="stepper-item">
        <div class="step-counter">3</div>
        <div class="step-name">Verification</div>
      </div>
      <div class="stepper-item">
        <div class="step-counter">4</div>
        <div class="step-name">Account</div>
      </div>
    </div>
  </div>

  <div id="signup-content-container">
    <!-- Progress Section -->
    <section id="signup-progress-section">
      <div id="signup-progress-container">
        <!-- ACCORDION TEMPLATE -->
        <div class="accordion accordion-flush" id="progress-container">
          <!-- Progress Item 1 -->
          <div class="progress-item1">
            <h2 class="item-header">
              <button class="accordion-button collapsed" href=#signup-field-container-p1 type="button"
                data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="true"
                aria-controls="flush-collapseOne">
                General Information
              </button>
            </h2>

            <!-- Progress Item Body 1 -->
            <div id="flush-collapseOne" class="accordion-collapse collapse show" data-bs-parent="#progress-container">
              <div class="item-body">
                <h4 id="step-no">Step 1</h4>
                <h2 id="step-head">General <span id="step-head-sec">Information</span></h2>
                <p id="step-desc">This section collects basic details required for creating an account.</p>
              </div>
            </div>
          </div>

          <!-- Progress Item 2 -->
          <div class="progress-item2">
            <h2 class="item-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo"
                href=#signup-field-container-p1>
                Affiliation Details
              </button>
            </h2>

            <!-- Progress Item Body 2 -->
            <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#progress-container">
              <div class="item-body">
                <h4 id="step-no">Step 2</h4>
                <h2 id="step-head">Affiliation <span id="step-head-sec">Details</span></h2>
                <p id="step-desc">This section gathers the necessary attendee credentials for account setup.</p>
              </div>
            </div>
          </div>

          <!-- Progress Item 3 -->
          <div class="progress-item3">
            <h2 class="item-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                Email Verification
              </button>
            </h2>

            <!-- Progress Item Body 3 -->
            <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#progress-container">
              <div class="item-body">
                <h4 id="step-no">Step 3</h4>
                <h2 id="step-head">Email <span id="step-head-sec">Verification</span></h2>
                <p id="step-desc">This section gathers the necessary attendee credentials for account setup.</p>
              </div>
            </div>
          </div>

          <!-- Progress Item 4 -->
          <div class="progress-item4">
            <h2 class="item-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                Account Set-up
              </button>
            </h2>

            <!-- Progress Item Body 4 -->
            <div id="flush-collapseFour" class="accordion-collapse collapse" data-bs-parent="#progress-container">
              <div class="item-body">
                <h4 id="step-no">Step 4</h4>
                <h2 id="step-head">Setting Up <br><span id="step-head-sec-line">Account</span></h2>
                <p id="step-desc">Setting up the username and creating a password.</p>
              </div>
            </div>
          </div>
        </div>
        <!-- END ACCORDION TEMPLATE -->
      </div>
    </section>

    <!-- Form Sections -->
    <section id="signup-field-section">
      <?= form_open() ?>
      <!-- Section 1 -->
      <div id="signup-field-container-p1" name="signup-field-container-p1" class="form-section active-section">
        <h1 class="section-title">Let's Get to Know You</h1>
        <div class="form-content">
          <div class="form-group">
            <select class="form-control form-control-lg" id="attendee-type" name="attendee_type" required>
              <option value="">Select Attendee Type</option>
              <option value="student">UMak Student</option>
              <option value="alumni">Alumni</option>
              <option value="visitor">Visitor</option>
            </select>
            <label class="form-label" for="attendee-type">Attendee Type</label>
          </div>

          <div data-mdb-input-init class="form-outline mb-3" id="name-layer">
            <div class="row-md-6">
              <input type="text" class="form-control form-control-lg" id="firstname-input" name="first_name"
                placeholder="Juan" required>
              <label class="form-label" for="firstname-input">First Name</label>
            </div>
            <div class="row-md-6">
              <input type="text" class="form-control form-control-lg" id="surname-input" name="surname"
                placeholder="Dela Cruz" required>
              <label class="form-label" for="surname-input">Surname</label>
            </div>
          </div>

          <div data-mdb-input-init class="form-group" id="birthdate-layer">
            <input type="date" class="form-control form-control-lg" id="birthdate-input" name="birthdate" required>
            <label class="form-label" for="birthdate-input">Birthdate</label>
          </div>

          <div class="form-group">
            <select class="form-control form-control-lg" id="sex-type" name="gender" required>
              <option value="">Select Gender</option>
              <option value="female">Female</option>
              <option value="male">Male</option>
              <option value="other">Other</option>
            </select>
            <label class="form-label" for="sex-type">Gender</label>
          </div>
        </div>
      </div>

      <!-- Section 2 -->
      <div id="signup-field-container-p2" class="form-section">
        <h1 class="section-title">Almost There</h1>
        <div class="form-content">
          <div class="form-group" id="college-dept-layer">
            <select class="form-control form-control-lg" id="college-dept-input" name="college_dept_input">
              <option value="">Select College/Department</option>
              <option value="CLAS">College of Liberal Arts and Sciences (CLAS)</option>
              <option value="CHK">College of Human Kinetics (CHK)</option>
              <option value="CBFS">College of Business and Financial Sciences (CBFS)</option>
              <option value="CCIS">College of Computing and Information Sciences (CCIS)</option>
              <option value="CITE">College of Innovative Teacher Education (CITE)</option>
              <option value="CITE-HSU">College of Innovative Teacher Education - Higher School ng UMak (CITE-HSU)
              </option>
              <option value="CGPP">College of Governance and Public Policy (CGPP)</option>
              <option value="CCSE">College of Construction Sciences and Engineering (CCSE)</option>
              <option value="CET">College of Engineering Technology (CET)</option>
              <option value="CTHM">College of Tourism and Hospitality Management (CTHM)</option>
              <option value="CCAPS">College of Continuing, Advanced, and Professional Studies (CCAPS)</option>
              <option value="SOL">School of Law (SOL)</option>
              <option value="IAD">Institute of Arts and Design (IAD)</option>
              <option value="IOA">Institute of Accountancy (IOA)</option>
              <option value="IOP">Institute of Pharmacy (IOP)</option>
              <option value="ION">Institute of Nursing (ION)</option>
              <option value="IIHS">Institute of Imaging Health Sciences (IIHS)</option>
              <option value="ITEST">Institute of Technical Education and Skills Training (ITEST)</option>
              <option value="ISDNB">Institute for Social Development and Nation Building (ISDNB)</option>
              <option value="IOPsy">Institute of Psychology (IOPsy)</option>
            </select>
            <label class="form-label" for="college/dept-input">College/Department</label>
          </div>

          <div class="form-group" id="contact-person-layer">
            <input type="text" class="form-control form-control-lg" id="contact-person-input"
              name="contact_person-input" placeholder="e.g. Juan Dela Cruz" required>
            <label class="form-label" for="contact-person-input">Contact Person</label>
          </div>
          <div class="form-group" id="email-layer">
            <input type="email" class="form-control form-control-lg" id="email-input" name="email"
              placeholder="e.g. name@umak.edu.ph or name@gmail.com" required>
            <label class="form-label" for="email-input">Email Address</label>
          </div>

        </div> <!-- END FORM CONTENT -->
        <div class="verification-controls">
          <button id="send-code" type="button">Send Code</button>
        </div>
      </div> <!-- END FORM SECTION -->

      <!-- Section 3 -->
      <div id="signup-field-container-p3" class="form-section d-none">
        <h1 class="section-title">Verify with Email</h1>
        <h5 id="section-desc">Check your email. We've sent a 6-digit authentication code to the email address you
          provided.</h5>
        <!-- INSERT INPUT EMAIL -->
        <h5 id="email-display"></h5>
        <div class="form-content">
          <h5 id="section-desc2">Please enter the authentication code</h5>
          <div class="verification-code">
            <input type="number" maxlength="1" name="num1-input" id="num1-input" class="code-input" required>
            <input type="number" maxlength="1" name="num2-input" id="num2-input" class="code-input" required>
            <input type="number" maxlength="1" name="num3-input" id="num3-input" class="code-input" required>
            <input type="number" maxlength="1" name="num4-input" id="num4-input" class="code-input" required>
            <input type="number" maxlength="1" name="num5-input" id="num5-input" class="code-input" required>
            <input type="number" maxlength="1" name="num6-input" id="num6-input" class="code-input" required>
          </div>

          <div class="buttonmo">
            <button id="verify-email" type="button"
              href="<?= base_url('AccountController/signup/signup-field-container-p4') ?>">Verify Email</button>
          </div>

          <!-- Send and Resend Buttons -->
          <div data-mdb-input-init class="form-outline mb-3" id="send-layer">
            <div class="resend-code">
              <!-- Initially hidden, it will be shown after timer runs out -->
              <p id="resend-code-all" class="d-none">Didn't get the code? <a href="#" id="resend-text">Resend Code</a>
              </p>
            </div>

            <!-- Timer visible first, countdown begins -->
            <div class="timer">
              <a href="#" id="timer-text">00:30</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 4 -->
      <div id="signup-field-container-p4" class="form-section">
        <h1 class="section-title">Create Your Account</h1>
        <div class="form-content">
          <div class="form-group">
            <input type="text" class="form-control form-control-lg" id="username-input" name="username"
              placeholder="Maximum of 8 characters only" required>
            <label class="form-label" for="username-input">Username</label>
          </div>

          <div class="form-group">
            <div class="password-wrapper">
              <input type="password" class="form-control form-control-lg" id="password-input" name="password"
                placeholder="Alphanumeric password (e.g., Pass1234)" required>
              <label class="form-label" for="password-input">Password</label>
              <i class="fas fa-eye toggle-password"></i>
            </div>
          </div>

          <div class="form-group">
            <input type="password" class="form-control form-control-lg" id="confirm-password-input"
              name="confirm_password" placeholder="Retype password" required>
            <label class="form-label" for="confirm-password-input">Confirm Password</label>
          </div>
        </div>
        <!-- Terms and Conditions -->
        <div class="form-check mb-1" id="btn-terms">
          <input class="form-check-input me-2" type="checkbox" value="" id="check-terms" required />
          <label class="form-check-label" for="check-terms" id="lbl-terms">
            By registering your details, you agree with the <a href="#" id="terms-link">terms and conditions</a>.
          </label>
        </div>

        <!-- Create Account Button -->
        <div data-mdb-input-init class="form-outline mb-3" id="createacc-layer">
          <button type="submit" id="btn-createacc">Create Account</button>
        </div>
      </div>
      <?= form_close() ?>
    </section>
  </div>
  <script>
    let codeSent = false; // Tracks if code sent

    // Email format validator function (put outside event handlers)
    function isValidEmail(email) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    // Send verification code button
    $('#send-code').on('click', function () {
      const email = $('#email-input').val().trim();
      const firstName = $('#firstname-input').val().trim();
      const surname = $('#surname-input').val().trim();

      if (!email) {
        alert('Please enter your email first.');
        return;
      }
      if (!isValidEmail(email)) {
        alert('Please enter a valid email address.');
        return;
      }

      // Optionally disable send button to prevent multiple clicks
      $('#send-code').prop('disabled', true);

      // Send verification code to backend
      fetch('<?= base_url('AccountController/sendVerificationCode') ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          email,
          firstName,
          surname
        })
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            codeSent = true;
            $('#email-display').text('Verification code sent to: ' + email);
            alert('Verification code sent successfully!');
            $('#timer-text').text('00:30');
            $('#timer-text').parent().removeClass('d-none');
            $('#resend-code-all').addClass('d-none');
            startCountdown();
          } else {
            alert(data.message || 'Error sending verification code.');
          }
        })
        .catch(() => alert('Something went wrong while sending code.'))
        .finally(() => {
          $('#send-code').prop('disabled', false);
        });
    });

      // Verify email code button start
      $('#verify-email').on('click', function () {
        const code = getCodeInput();
        const email = $('#email-input').val().trim();
        
        if (!email) {
          alert('Please enter your email.');
          return;
        }
        if (!isValidEmail(email)) {
          alert('Please enter a valid email address.');
          return;
        }
        if (!codeSent) {
          alert('Please send the verification code first.');
          return;
        }
        if (!code || code.length !== 6) {
          alert('Please enter the complete 6-digit verification code.');
          return;
        }
        
        // Optionally disable verify button while processing
        $('#verify-email').prop('disabled', true);
        
        // Verify code with backend
        fetch('<?= base_url('AccountController/verifyEmailCode') ?>', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            email,
            code
          })
        })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              alert('Email verified successfully!');
                      // Then scroll to section 4
              document.getElementById('signup-field-container-p4').scrollIntoView({
                behavior: 'smooth'
              });
              // You can disable inputs or update UI here if needed
            } else {
              alert(data.message || 'Invalid verification code.');
            }
          })
          .catch(() => alert('Something went wrong while verifying the code.'))
          .finally(() => {
            $('#verify-email').prop('disabled', false);
          });
        });
      
      // Verify email code button end

    // Helper to get 6-digit code from inputs
    function getCodeInput() {
      let code = '';
      $('.code-input').each(function () {
        code += $(this).val();
      });
      return code;
    }

    // Countdown timer for resend
    function startCountdown() {
      let seconds = 30;
      const timerInterval = setInterval(() => {
        seconds--;
        $('#timer-text').text('00:' + (seconds < 10 ? '0' + seconds : seconds));
        if (seconds <= 0) {
          clearInterval(timerInterval);
          $('#resend-code-all').removeClass('d-none');
          $('#timer-text').parent().addClass('d-none');
        }
      }, 1000);
    }

    // Resend code link click
    $('#resend-text').on('click', function (e) {
      e.preventDefault();
      codeSent = false;
      $('#send-code').text('Send Code');
      $('#resend-code-all').addClass('d-none');
      $('#timer-text').parent().removeClass('d-none');
      $('#send-code').trigger('click');
    });


    document.addEventListener('DOMContentLoaded', function () {
      const attendeeTypeSelect = document.getElementById('attendee-type');
      const collegeDeptLayer = document.getElementById('college-dept-layer');
      const emailLayer = document.getElementById('email-layer');
      const contactPersonLayer = document.getElementById('contact-person-layer');

      function toggleFields() {
        const selected = attendeeTypeSelect.value;

        if (selected === "student" || selected === "alumni") {
          collegeDeptLayer.classList.remove('hidden');
          emailLayer.classList.remove('hidden');
          contactPersonLayer.classList.add('hidden');
        } else if (selected === "visitor") {
          collegeDeptLayer.classList.add('hidden');
          emailLayer.classList.remove('hidden');
          contactPersonLayer.classList.remove('hidden');
        } else {
          // Default: show both
          collegeDeptLayer.classList.remove('hidden');
          emailLayer.classList.remove('hidden');
          contactPersonLayer.classList.remove('hidden');
        }
      }

      // Run on change
      attendeeTypeSelect.addEventListener('change', toggleFields);

      // Run on page load
      toggleFields();
    });

    // Create Account button click
    $('#btn-createacc').on('click', function (e) {
      e.preventDefault();

      const attendeeType = $('#attendee-type').val();
      const firstName = $('#firstname-input').val().trim();
      const surname = $('#surname-input').val().trim();
      const birthdate = $('#birthdate-input').val();
      const gender = $('#sex-type').val();
      const email = $('#email-input').val().trim();
      const username = $('#username-input').val().trim();
      const password = $('#password-input').val();

      const college = $('#college-dept-input').val().trim();
      const contactPerson = $('#contact-person-input').val().trim();

      // Basic required fields validation
      if (!attendeeType) {
        alert('Please select an attendee type.');
        return;
      }
      if (!firstName) {
        alert('Please enter your first name.');
        return;
      }
      if (!surname) {
        alert('Please enter your surname.');
        return;
      }
      if (!birthdate) {
        alert('Please enter your birthdate.');
        return;
      }
      if (!gender) {
        alert('Please select your gender.');
        return;
      }
      if (!email) {
        alert('Please enter your email.');
        return;
      }
      if (!isValidEmail(email)) {
        alert('Please enter a valid email address.');
        return;
      }
      if (!username) {
        alert('Please enter a username.');
        return;
      }
      if (!password) {
        alert('Please enter a password.');
        return;
      }

      // Specific validation per attendee type
      if ((attendeeType === 'student' || attendeeType === 'alumni') && !college) {
        alert('College/Department is required.');
        return;
      }
      if (attendeeType === 'visitor' && !contactPerson) {
        alert('Contact Person is required.');
        return;
      }

      // Submit form data
      const formData = new FormData();
      formData.append('attendee_type', attendeeType);
      formData.append('first_name', firstName);
      formData.append('surname', surname);
      formData.append('birthdate', birthdate);
      formData.append('gender', gender);
      formData.append('email', email);
      formData.append('username', username);
      formData.append('password', password);

      if (attendeeType === 'student' || attendeeType === 'alumni') {
        formData.append('college_department', college);
      } else if (attendeeType === 'visitor') {
        formData.append('contact_person', contactPerson);
      }

      fetch('<?= base_url('AccountController/createAccount') ?>', {
        method: 'POST',
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            alert('Account created successfully!');
            window.location.href = '<?= base_url('AccountController/login') ?>';
          } else {
            alert('Error creating account: ' + data.message);
          }
        })
        .catch(() => alert('An error occurred. Please try again.'));
    });

    // PROGRESS BAR SIDE START
    document.addEventListener("DOMContentLoaded", function () {
      // DOM Elements
      const formSections = document.querySelectorAll('.form-section');
      const accordionButtons = document.querySelectorAll('.accordion-button');
      const stepperItems = document.querySelectorAll('.stepper-item');
      const sendCodeButton = document.getElementById('send-code');
      const section3 = document.getElementById('signup-field-container-p3');

      // Section to accordion & stepper mapping
      const sectionAccordionMap = {
        'signup-field-container-p1': 'flush-collapseOne',
        'signup-field-container-p2': 'flush-collapseTwo',
        'signup-field-container-p3': 'flush-collapseThree',
        'signup-field-container-p4': 'flush-collapseFour'
      };

      const sectionIndexMap = {
        'signup-field-container-p1': 0,
        'signup-field-container-p2': 1,
        'signup-field-container-p3': 2,
        'signup-field-container-p4': 3
      };

      // Observe which section is visible
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          const sectionId = entry.target.id;
          const accordionId = sectionAccordionMap[sectionId];
          const index = sectionIndexMap[sectionId];

          if (accordionId) {
            if (entry.isIntersecting) {
              updateAccordionState(accordionId, true);
              updateStepper(index);
            } else {
              updateAccordionState(accordionId, false);
            }
          }
        });
      }, {
        threshold: 0.6
      });

      formSections.forEach(section => observer.observe(section));

      // Accordion navigation
      accordionButtons.forEach((button, index) => {
        button.addEventListener('click', function (e) {
          e.preventDefault();
          scrollToSection(index);
          updateStepper(index);
        });
      });

      // Send code (assumes email already validated earlier)
      if (sendCodeButton && section3) {
        sendCodeButton.addEventListener('click', function () {
          const emailInput = document.getElementById('email-input');
          const emailDisplay = document.getElementById('email-display');
          const email = emailInput?.value?.trim();

          if (emailDisplay && email) {
            emailDisplay.textContent = email;
          }

          // (Optional) Send verification request here

          // Show verification section
          section3.classList.remove('d-none');
          section3.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
          updateStepper(2);
          updateAccordionState('flush-collapseTwo', false);
          updateAccordionState('flush-collapseThree', true);
        });
      }

      // Utility: scroll to section
      function scrollToSection(index) {
        if (index >= 0 && index < formSections.length) {
          formSections[index].scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      }

      // Utility: update accordion open/close
      function updateAccordionState(accordionId, shouldExpand) {
        const accordion = document.getElementById(accordionId);
        const button = document.querySelector(`[data-bs-target="#${accordionId}"]`);

        if (accordion && button) {
          const collapseInstance = bootstrap.Collapse.getOrCreateInstance(accordion, {
            toggle: false
          });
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

      // Utility: update stepper UI
      function updateStepper(index) {
        stepperItems.forEach((item, i) => {
          item.classList.remove('active', 'completed', 'completed-line');
          if (i < index) {
            item.classList.add('completed', 'completed-line');
          } else if (i === index) {
            item.classList.add('active');
          }
        });
      }

      // Floating label handling
      document.querySelectorAll('.form-control').forEach(input => {
        const label = input.nextElementSibling;
        if (input.value.trim() !== '') label.classList.add('active');

        input.addEventListener('input', () => label.classList.toggle('active', input.value.trim() !== ''));
        input.addEventListener('focus', () => label.classList.add('active'));
        input.addEventListener('blur', () => {
          if (input.value.trim() === '') label.classList.remove('active');
        });
      });

      // Code input navigation
      const codeInputs = document.querySelectorAll('.code-input');
      codeInputs.forEach((input, index) => {
        input.addEventListener('input', function () {
          if (this.value.length === 1 && index < codeInputs.length - 1) {
            codeInputs[index + 1].focus();
          }
        });

        input.addEventListener('keydown', function (e) {
          if (e.key === 'Backspace' && this.value.length === 0 && index > 0) {
            codeInputs[index - 1].focus();
          }
        });
      });
    });
  </script>

  <!-- ADD A BLOCK TO HANDLE THE EMPTY FIELDS SO THAT IT WONT BE REDIRECTED AT THE TOP OF THE PAGE BUT ONLY DISPLAYS
             AN ALERT MESSAGE THAT THE FIELDS SHOULD BE FILLED OUT -->
  <!-- CREATE ACCOUNT TO LOG IN -->
</body>

</html>