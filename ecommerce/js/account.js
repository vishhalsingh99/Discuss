// Account page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    setupTabs();
    setupForms();
    checkLoginStatus();
});

// Setup login/signup tabs
function setupTabs() {
    const loginTab = document.getElementById('loginTab');
    const signupTab = document.getElementById('signupTab');
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');

    if (loginTab && signupTab) {
        loginTab.addEventListener('click', function() {
            loginTab.classList.add('border-b-2', 'border-indigo-600', 'text-indigo-600');
            signupTab.classList.remove('border-b-2', 'border-indigo-600', 'text-indigo-600');
            signupTab.classList.add('text-gray-600');

            loginForm.classList.remove('hidden');
            signupForm.classList.add('hidden');
        });

        signupTab.addEventListener('click', function() {
            signupTab.classList.add('border-b-2', 'border-indigo-600', 'text-indigo-600');
            loginTab.classList.remove('border-b-2', 'border-indigo-600', 'text-indigo-600');
            loginTab.classList.add('text-gray-600');

            signupForm.classList.remove('hidden');
            loginForm.classList.add('hidden');
        });
    }
}

// Setup form submissions
function setupForms() {
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');

    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const email = this.querySelector('input[type="email"]').value;
            const password = this.querySelector('input[type="password"]').value;

            // Simulate login
            if (email && password) {
                const user = {
                    email: email,
                    name: email.split('@')[0],
                    loggedIn: true,
                    loginDate: new Date().toISOString()
                };

                localStorage.setItem('user', JSON.stringify(user));
                showAccountDashboard();
            }
        });
    }

    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const firstName = this.querySelectorAll('input[type="text"]')[0].value;
            const lastName = this.querySelectorAll('input[type="text"]')[1].value;
            const email = this.querySelector('input[type="email"]').value;
            const password = this.querySelectorAll('input[type="password"]')[0].value;
            const confirmPassword = this.querySelectorAll('input[type="password"]')[1].value;

            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                return;
            }

            // Simulate signup
            if (email && password) {
                const user = {
                    email: email,
                    name: firstName + ' ' + lastName,
                    loggedIn: true,
                    loginDate: new Date().toISOString()
                };

                localStorage.setItem('user', JSON.stringify(user));
                alert('Account created successfully!');
                showAccountDashboard();
            }
        });
    }
}

// Check login status
function checkLoginStatus() {
    const user = localStorage.getItem('user');

    if (user) {
        const userData = JSON.parse(user);
        if (userData.loggedIn) {
            showAccountDashboard();
        }
    }
}

// Show account dashboard
function showAccountDashboard() {
    const loginSection = document.getElementById('loginSection');
    const accountDashboard = document.getElementById('accountDashboard');

    if (loginSection) loginSection.classList.add('hidden');
    if (accountDashboard) accountDashboard.classList.remove('hidden');
}
