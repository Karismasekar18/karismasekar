
document.addEventListener('DOMContentLoaded', function() {
    // Toggle between login and register forms
    const showRegister = document.getElementById('showRegister');
    const showLogin = document.getElementById('showLogin');
    const loginPage = document.getElementById('loginPage');
    const registerPage = document.getElementById('registerPage');
    
    showRegister.addEventListener('click', function(e) {
        e.preventDefault();
        loginPage.style.display = 'none';
        registerPage.style.display = 'flex';
    });
    
    showLogin.addEventListener('click', function(e) {
        e.preventDefault();
        registerPage.style.display = 'none';
        loginPage.style.display = 'flex';
    });
    
    // Login functionality
    const loginForm = document.getElementById('loginForm');
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value;
        const password = document.getElementById('loginPassword').value;
        
        if (!email || !password) {
            showAlert('Please enter both email and password', 'error');
            return;
        }
        
        fetch('api/login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ email, password })
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                showAlert(data.error, 'error');
            } else {
                showAdminPanel(data.user);
            }
        })
        .catch(error => {
            showAlert('Login failed. Please try again.', 'error');
            console.error('Login error:', error);
        });
    });
    
    // Register functionality
    const registerForm = document.getElementById('registerForm');
    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const name = document.getElementById('registerName').value.trim();
        const email = document.getElementById('registerEmail').value.trim();
        const password = document.getElementById('registerPassword').value;
        const confirmPassword = document.getElementById('registerConfirmPassword').value;
        const role = document.getElementById('registerRole').value;
        
        // Client-side validation
        if (!name || !email || !password || !confirmPassword) {
            showAlert('Please fill all fields', 'error');
            return;
        }
        
        if (password !== confirmPassword) {
            showAlert('Passwords do not match', 'error');
            return;
        }
        
        if (password.length < 8) {
            showAlert('Password must be at least 8 characters', 'error');
            return;
        }
        
        // Show loading state
        const registerBtn = registerForm.querySelector('button[type="submit"]');
        registerBtn.disabled = true;
        registerBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Registering...';
        
        fetch('api/register.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ 
                name: name, 
                email: email, 
                password: password, 
                confirm_password: confirmPassword, 
                role: role 
            })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw err; });
            }
            return response.json();
        })
        .then(data => {
            showAlert(data.message || 'Registration successful!', 'success');
            registerForm.reset();
            // Optionally redirect to login page or dashboard
            registerPage.style.display = 'none';
            loginPage.style.display = 'flex';
        })
        .catch(error => {
            console.error('Full error:', error);
            showAlert(error.message || 'Registration failed. Please try again.', 'error');
        })
        .finally(() => {
            registerBtn.disabled = false;
            registerBtn.innerHTML = 'Register';
        });
    });
                    
    // Logout functionality
    const logoutBtn = document.getElementById('logoutBtn');
    logoutBtn.addEventListener('click', function(e) {
        e.preventDefault();
        fetch('api/logout.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('adminPanel').style.display = 'none';
                loginPage.style.display = 'flex';
                showAlert(data.message, 'success');
            })
            .catch(error => {
                console.error('Logout error:', error);
            });
    });

    // Helper functions
    function checkAuth() {
        fetch('api/check-auth.php')
            .then(response => response.json())
            .then(data => {
                if (data.authenticated) {
                    showAdminPanel(data.user);
                }
            })
            .catch(error => {
                console.error('Auth check error:', error);
            });
    }
    
    function showAdminPanel(user) {
        loginPage.style.display = 'none';
        registerPage.style.display = 'none';
        document.getElementById('adminPanel').style.display = 'flex';
        document.getElementById('userName').textContent = user.name;
        
        // Show/hide menu items based on role
        if (user.role === 'editor') {
            document.querySelectorAll('.sidebar-menu li a').forEach(item => {
                if (item.getAttribute('href') === '#settings') {
                    item.parentElement.style.display = 'none';
                }
            });
        }
    }
    function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}
    
    
});
