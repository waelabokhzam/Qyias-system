// Simple form validation and animation on submit
document.getElementById('loginForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent default form submission

    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const rememberMe = document.getElementById('rememberMe').checked;

    // Basic validation
    if (!email || !password) {
        alert('Please fill in all fields.');
        return;
    }

    // Simulate login process with animation
    const button = document.querySelector('.login-btn');
    button.textContent = 'Logging in...';
    button.disabled = true;

    // Add a loading animation (e.g., spin effect)
    button.style.animation = 'spin 3s ease infinite';

    // Simulate async login (replace with actual API call)
    setTimeout(() => {
        button.textContent = 'Login';
        button.disabled = false;
        button.style.animation = '';
    }, 2000);
});

// Add focus animations to inputs
const inputs = document.querySelectorAll('input[type="email"], input[type="password"]');
inputs.forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'scale(1.02)';
        this.parentElement.style.transition = 'transform 0.2s ease';
    });
    input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'scale(1)';
    });
});

// Keyframe for spin animation (added via JS for dynamic effect)
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        0% {
    background: linear-gradient(45deg, green, #43cea2);
    background-position: 0% 50%;
  }
  100% {
    background: linear-gradient(45deg, #764ba2, #667eea);
    background-position: 100% 50%;
  }
    }
`;
document.head.appendChild(style);