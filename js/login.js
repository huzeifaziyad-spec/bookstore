// Login Page JavaScript

document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const verifyForm = document.getElementById('verifyForm');
    const completeProfileForm = document.getElementById('completeProfileForm');
    const toggleText = document.getElementById('toggle-text');
    const title = document.querySelector('.title');
    const subtitle = document.querySelector('.subtitle');
    const verifyEmailDisplay = document.getElementById('verify-email-display');
    const verifyEmailHidden = document.getElementById('verify-email-hidden');
    const backToLoginBtn = document.getElementById('back-to-login');

    function hideAllForms() {
        loginForm.style.display = 'none';
        registerForm.style.display = 'none';
        verifyForm.style.display = 'none';
        completeProfileForm.style.display = 'none';
    }

    function showLoginForm() {
        hideAllForms();
        loginForm.style.display = 'block';
        title.textContent = 'Welcome Back';
        subtitle.textContent = 'Sign in to continue your reading journey';
        toggleText.style.display = 'block';
        toggleText.innerHTML = 'Don\'t have an account? <a href="#" class="register-link">Register</a>';
    }

    function showRegisterForm() {
        hideAllForms();
        registerForm.style.display = 'block';
        title.textContent = 'Create Account';
        subtitle.textContent = 'Start with your email address';
        toggleText.style.display = 'block';
        toggleText.innerHTML = 'Already have an account? <a href="#" class="register-link">Sign In</a>';
    }

    function showVerifyForm(email) {
        hideAllForms();
        verifyForm.style.display = 'block';
        title.textContent = 'Verify Email';
        subtitle.textContent = 'Enter the code sent to your inbox';
        toggleText.style.display = 'none';

        verifyEmailDisplay.textContent = email;
        verifyEmailHidden.value = email;

        // Clear previous input
        document.getElementById('verify-code').value = '';
    }

    function showCompleteProfileForm() {
        hideAllForms();
        completeProfileForm.style.display = 'block';
        title.textContent = 'Complete Profile';
        subtitle.textContent = 'Almost there! Just a few more details';
        toggleText.style.display = 'none';
    }

    // Toggle between login and register
    document.addEventListener('click', function (e) {
        const link = e.target.closest('.register-link');
        if (!link) return;
        e.preventDefault();
        if (loginForm.style.display !== 'none' || verifyForm.style.display !== 'none' || completeProfileForm.style.display !== 'none') {
            showRegisterForm();
        } else {
            showLoginForm();
        }
    });

    backToLoginBtn.addEventListener('click', showLoginForm);

    // Login form submission handler
    loginForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;

        try {
            const response = await fetch('api/login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email, password }),
            });
            const result = await response.json();

            if (result.success) {
                alert('Login successful! Welcome ' + result.user.name);
                if (result.user && result.user.role === 'admin') {
                    window.location.href = 'admin/index.php';
                } else {
                    window.location.href = 'index.html';
                }
            } else if (result.requires_verification) {
                alert('Email not verified. Please verify your account.');
                showVerifyForm(result.email);
            } else {
                alert('Login failed: ' + result.error);
            }
        } catch (error) {
            console.error('Login error:', error);
            alert('Login failed. Please try again.');
        }
    });

    // Register Initialize (Step 1)
    registerForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        const email = document.getElementById('reg-email').value.trim();

        try {
            const response = await fetch('api/register_init.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email }),
            });
            const result = await response.json();

            if (result.success) {
                showVerifyForm(email);
            } else {
                alert('Registration failed: ' + result.error);
            }
        } catch (error) {
            console.error('Registration error:', error);
            alert('An error occurred. Please try again.');
        }
    });

    // Verify Code (Step 2)
    verifyForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        const email = verifyEmailHidden.value;
        const code = document.getElementById('verify-code').value.trim();

        if (code.length !== 6) {
            alert('Please enter a 6-digit verification code.');
            return;
        }

        try {
            const response = await fetch('api/verify_email.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email, code }),
            });
            const result = await response.json();

            if (result.success) {
                alert(result.message);
                showCompleteProfileForm();
            } else {
                alert('Verification failed: ' + result.error);
            }
        } catch (error) {
            console.error('Verification error:', error);
            alert('Verification failed. Please try again.');
        }
    });

    // Complete Profile (Step 3)
    completeProfileForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        const name = document.getElementById('comp-name').value.trim();
        const password = document.getElementById('comp-password').value;

        try {
            const response = await fetch('api/register_complete.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, password }),
            });
            const result = await response.json();

            if (result.success) {
                alert('Registration successful! Welcome ' + result.user.name);
                window.location.href = 'index.html';
            } else {
                alert('Completion failed: ' + result.error);
            }
        } catch (error) {
            console.error('Completion error:', error);
            alert('Registration failed. Please try again.');
        }
    });

    // Focus/blur effects
    const inputs = document.querySelectorAll('.input-wrapper input');
    inputs.forEach(input => {
        input.addEventListener('focus', function () {
            this.parentElement.classList.add('focused');
        });
        input.addEventListener('blur', function () {
            this.parentElement.classList.remove('focused');
        });
    });
});