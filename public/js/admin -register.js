const signupForm = document.getElementById('signupForm');
const otpForm = document.getElementById('otpForm');
const successMessage = document.getElementById('successMessage');
const otpInputs = document.querySelectorAll('.otp-input');

// Auto-move to next OTP input
otpInputs.forEach((input, index) => {
    input.addEventListener('keyup', (e) => {
        // Allow only numbers
        input.value = input.value.replace(/[^0-9]/g, '');
        
        if (input.value.length === 1 && index < otpInputs.length - 1) {
            otpInputs[index + 1].focus();
        }
        if (e.key === 'Backspace' && index > 0) {
            otpInputs[index - 1].focus();
        }
    });

    input.addEventListener('paste', (e) => {
        e.preventDefault();
        const pastedData = (e.clipboardData || window.clipboardData).getData('text');
        const digits = pastedData.replace(/[^0-9]/g, '').slice(0, 6);
        
        for (let i = 0; i < digits.length && i < otpInputs.length; i++) {
            otpInputs[i].value = digits[i];
        }
        
        if (digits.length > 0) {
            otpInputs[Math.min(digits.length, otpInputs.length - 1)].focus();
        }
    });
});

function clearErrors() {
    document.getElementById('nameError').textContent = '';
    document.getElementById('contactError').textContent = '';
    document.getElementById('passwordError').textContent = '';
    document.getElementById('confirmError').textContent = '';
    document.getElementById('otpError').textContent = '';
}

function sendOtp() {
    clearErrors();
    const name = document.getElementById('admin-name').value.trim();
    const email = document.getElementById('admin-email').value.trim();
    const password = document.getElementById('admin-password').value;
    const confirmPassword = document.getElementById('admin-password-confirm').value;

    let hasError = false;

    if (!name) {
        document.getElementById('nameError').textContent = 'Name is required';
        hasError = true;
    }

    if (!email) {
        document.getElementById('contactError').textContent = 'Email or phone number is required';
        hasError = true;
    }

    if (!password) {
        document.getElementById('passwordError').textContent = 'Password is required';
        hasError = true;
    }

    if (password !== confirmPassword) {
        document.getElementById('confirmError').textContent = 'Passwords do not match';
        hasError = true;
    }

    if (password.length < 6) {
        document.getElementById('passwordError').textContent = 'Password must be at least 6 characters';
        hasError = true;
    }

    // Email or phone validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^[0-9]{10}$/;
    
    if (!emailRegex.test(email) && !phoneRegex.test(email.replace(/\D/g, ''))) {
        document.getElementById('contactError').textContent = 'Please enter a valid email or phone number';
        hasError = true;
    }

    if (!hasError) {
        // Send OTP via AJAX
        sendOtpRequest(name, email, password);
    }
}

function sendOtpRequest(name, email, password) {
    // Uncomment this for real backend integration
    /*
    fetch('/admin/send-otp', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            'admin-name': name,
            'admin-email': email,
            'admin-password': password
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            signupForm.style.display = 'none';
            otpForm.style.display = 'flex';
            showSuccess('OTP sent to your email/phone!');
            otpInputs[0].focus();
        } else {
            showError(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Failed to send OTP. Please try again.');
    });
    */

    // Demo version
    signupForm.style.display = 'none';
    otpForm.style.display = 'flex';
    showSuccess('OTP sent to your email/phone!');
    otpInputs[0].focus();
}

function verifyOtp() {
    clearErrors();
    const otpValues = Array.from(otpInputs).map(input => input.value).join('');

    if (otpValues.length !== 6) {
        document.getElementById('otpError').textContent = 'Please enter all 6 digits';
        return;
    }

    // Verify OTP via AJAX
    verifyOtpRequest(otpValues);
}

function verifyOtpRequest(otp) {
    // Uncomment this for real backend integration
    /*
    fetch('/admin/verify-otp', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            'admin-otp': otp
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess('Admin registered successfully! Redirecting...');
            setTimeout(() => {
                window.location.href = '/admin/dashboard';
            }, 2000);
        } else {
            document.getElementById('otpError').textContent = data.message || 'Invalid OTP. Please try again.';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Failed to verify OTP. Please try again.');
    });
    */

    // Demo version
    if (otp === '123456') {
        showSuccess('Admin registered successfully! Redirecting...');
        setTimeout(() => {
            alert('Registration complete! (Demo - use OTP: 123456)');
            resetForm();
        }, 2000);
    } else {
        document.getElementById('otpError').textContent = 'Invalid OTP. Try 123456 for demo.';
    }
}

function showSuccess(message) {
    successMessage.textContent = message;
    successMessage.classList.add('show');
    setTimeout(() => {
        successMessage.classList.remove('show');
    }, 3000);
}

function showError(message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'success-message show';
    errorDiv.style.background = '#f8d7da';
    errorDiv.style.color = '#721c24';
    errorDiv.style.border = '1px solid #f5c6cb';
    errorDiv.textContent = message;
    
    document.querySelector('.register-form').insertBefore(errorDiv, document.querySelector('.register-header').nextElementSibling);
    
    setTimeout(() => {
        errorDiv.classList.remove('show');
        setTimeout(() => errorDiv.remove(), 300);
    }, 3000);
}

function resetForm() {
    signupForm.reset();
    otpForm.reset();
    signupForm.style.display = 'block';
    otpForm.style.display = 'none';
    otpInputs[0].focus();
}

function goBack() {
    clearErrors();
    signupForm.style.display = 'block';
    otpForm.style.display = 'none';
    document.getElementById('admin-name').focus();
}