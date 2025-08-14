<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FleetSync | Sign Up</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .signup-container {
            width: 100%;
            max-width: 450px;
            background: rgba(30, 41, 59, 0.9);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.15);
            animation: fadeIn 0.8s ease-out;
            overflow: hidden;
            transform: perspective(1000px) rotateX(0deg);
            transition: transform 0.3s ease;
        }

        .signup-container:hover {
            transform: perspective(1000px) rotateX(2deg);
        }
        
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .logo-icon {
            width: 50px;
            height: 50px;
            background: #4361ee;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            animation: pulse 2s infinite;
        }
        
        .logo-text {
            font-size: 32px;
            font-weight: 700;
            color: white;
        }
        
        .tagline {
            color: #94a3b8;
            font-size: 16px;
            margin-top: 10px;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #f8fafc;
            position: relative;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .form-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #4361ee, #3a7bd5);
            border-radius: 2px;
            box-shadow: 0 2px 5px rgba(67, 97, 238, 0.3);
        }
        
        .form-subtitle {
            color: #94a3b8;
            font-size: 16px;
            margin-top: 20px;
        }
        
        .signup-form {
            width: 100%;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
            animation: slideIn 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
        
        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: #f1f5f9;
            font-size: 15px;
            display: flex;
            align-items: center;
            transition: color 0.3s ease;
        }

        .form-input:focus + .form-label {
            color: #4361ee;
        }
        
        .form-label i {
            margin-right: 10px;
            color: #4361ee;
            min-width: 20px;
            font-size: 18px;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 18px;
            background: rgba(15, 23, 42, 0.6);
            border: 2px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            color: #f1f5f9;
            font-size: 16px;
            transition: all 0.3s ease;
            outline: none;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .form-input:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2), 0 2px 5px rgba(0, 0, 0, 0.1);
            background: rgba(15, 23, 42, 0.7);
        }
        
        .form-input:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }
        
        .form-input::placeholder {
            color: #94a3b8;
            opacity: 0.7;
        }
        
        .password-container {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            font-size: 18px;
        }
        
        .terms {
            display: flex;
            align-items: flex-start;
            margin: 30px 0;
            padding: 15px;
            background: rgba(15, 23, 42, 0.5);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .terms input {
            margin-top: 5px;
            margin-right: 15px;
            accent-color: #4361ee;
            transform: scale(1.2);
        }

        .terms label {
            font-size: 14px;
            color: #cbd5e1;
            line-height: 1.5;
            flex: 1;
        }
        
        .terms input {
            margin-top: 5px;
            margin-right: 10px;
            accent-color: #4361ee;
        }
        
        .terms label {
            font-size: 14px;
            color: #cbd5e1;
            line-height: 1.5;
        }
        
        .terms a {
            color: #4361ee;
            text-decoration: none;
            font-weight: 500;
        }
        
        .terms a:hover {
            text-decoration: underline;
        }
        
        .signup-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #4361ee, #3a7bd5);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
            position: relative;
            overflow: hidden;
            transform: perspective(1000px) rotateX(0deg);
        }

        .signup-btn:hover {
            transform: perspective(1000px) rotateX(2deg);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.5);
        }

        .signup-btn:active {
            transform: perspective(1000px) rotateX(0deg);
        }
        
        .signup-btn:hover {
            background: #374fc7;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
        }
        
        .signup-btn:active {
            transform: translateY(0);
        }
        
        .login-link {
            text-align: center;
            color: #94a3b8;
            font-size: 15px;
            margin-top: 25px;
            transition: color 0.3s ease;
        }

        .login-link a {
            color: #4361ee;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            padding-bottom: 2px;
        }

        .login-link a:hover {
            color: #3a7bd5;
            text-decoration: none;
        }

        .login-link a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: #4361ee;
            transition: width 0.3s ease;
        }

        .login-link a:hover::after {
            width: 100%;
        }
        
        .login-link a {
            color: #4361ee;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .form-group {
            animation: slideIn 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        
        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
        
        /* Responsive */
        @media (max-width: 480px) {
            .signup-container {
                padding: 30px 20px;
            }
            
            .logo-text {
                font-size: 28px;
            }
            
            .form-title {
                font-size: 24px;
            }
            
            .form-subtitle {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <div class="logo-container">
            <div class="logo">
            <div class="logo-icon" style="background: linear-gradient(135deg, #4361ee, #3a7bd5); box-shadow: 0 4px 15px rgba(67, 97, 238, 0.4);">
                <i class="fas fa-truck-moving" style="font-size: 28px;"></i>
            </div>
            <div class="logo-text" style="font-weight: 800; letter-spacing: 1px; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);">FLEETSYNC</div>
            </div>
            <div class="tagline">Advanced Fleet Management Solution</div>
        </div>
        
        <div class="form-header">
            <h2 class="form-title">Create Account</h2>
            <p class="form-subtitle">Get started with FleetSync today</p>
        </div>
        
        <form class="signup-form" id="signupForm">
            <div class="form-group">
                <label class="form-label" for="fullName">
                    <i class="fas fa-user"></i>Full Name
                </label>
                <input id="fullName" type="text" class="form-input" placeholder="John Doe" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="email">
                    <i class="fas fa-envelope"></i>Email Address
                </label>
                <input id="email" type="email" class="form-input" placeholder="you@company.com" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="company">
                    <i class="fas fa-building"></i>Company Name
                </label>
                <input id="company" type="text" class="form-input" placeholder="Your Company" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">
                    <i class="fas fa-lock"></i>Password
                </label>
                <div class="password-container">
                    <input id="password" type="password" class="form-input" placeholder="••••••••" required>
                    <span class="toggle-password" onclick="togglePassword('password')">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>
            
            <div class="terms">
                <input type="checkbox" id="terms" required>
                <label for="terms">
                    I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                </label>
            </div>
            
            <button type="submit" class="signup-btn">Create Account</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="#">Sign in</a>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const icon = document.querySelector(`#${fieldId} + .toggle-password i`);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        // Form submission
        document.getElementById('signupForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const signupBtn = document.querySelector('.signup-btn');
            signupBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
            signupBtn.disabled = true;
            
            setTimeout(() => {
                signupBtn.innerHTML = '<i class="fas fa-check"></i> Account Created!';
                signupBtn.style.backgroundColor = '#06d6a0';
                
                setTimeout(() => {
                    alert('Account created successfully! Redirecting to dashboard...');
                    // Reset button
                    signupBtn.innerHTML = 'Create Account';
                    signupBtn.style.backgroundColor = '';
                    signupBtn.disabled = false;
                    document.getElementById('signupForm').reset();
                }, 1500);
            }, 2000);
        });
    </script>
</body>
</html>