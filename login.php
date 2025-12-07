<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? sanitizeInput($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    if (empty($email) || empty($password)) {
        jsonResponse(['error' => 'Email and password are required'], 400);
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, password_hash, is_active FROM staff WHERE email = ?");
        $stmt->execute([$email]);
        $staff = $stmt->fetch();
        
        if ($staff && password_verify($password, $staff['password_hash'])) {
            if (!$staff['is_active']) {
                jsonResponse(['error' => 'Account is deactivated'], 403);
            }
            
            // Set session
            $_SESSION['staff_id'] = $staff['id'];
            $_SESSION['staff_name'] = $staff['first_name'] . ' ' . $staff['last_name'];
            $_SESSION['staff_email'] = $staff['email'];
            
            jsonResponse(['success' => true, 'message' => 'Login successful']);
        } else {
            jsonResponse(['error' => 'Invalid email or password'], 401);
        }
        
    } catch(PDOException $e) {
        jsonResponse(['error' => 'Login failed'], 500);
    }
} else {
    // Display login form for GET requests
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Lumière</title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
        <style>
            :root {
                --staff-color: #968073;
                --success-color: #5cb85c;
                --error-color: #d9534f;
                --text-color: #5c4e4b;
                --text-light: #8a8a95;
                --border-color: #e6d9d2;
                --bg-gradient: linear-gradient(180deg, #f5e9e4, #faf5f2, #ffffff);
                --shadow-soft: 0 4px 20px rgba(150, 128, 115, 0.1);
                --radius-soft: 12px;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Inter', sans-serif;
                background: var(--bg-gradient);
                color: var(--text-color);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .login-container {
                background: white;
                border-radius: var(--radius-soft);
                box-shadow: var(--shadow-soft);
                padding: 3rem;
                width: 100%;
                max-width: 400px;
                text-align: center;
                border: 1px solid var(--border-color);
            }

            .logo {
                font-family: 'Playfair Display', serif;
                font-size: 2.5rem;
                font-weight: 700;
                color: var(--staff-color);
                margin-bottom: 1rem;
            }

            .login-title {
                font-size: 1.5rem;
                font-weight: 600;
                margin-bottom: 2rem;
                color: var(--text-color);
            }

            .form-group {
                margin-bottom: 1.5rem;
                text-align: left;
            }

            .form-label {
                display: block;
                margin-bottom: 0.5rem;
                font-weight: 500;
                color: var(--text-color);
            }

            .form-input {
                width: 100%;
                padding: 0.75rem 1rem;
                border: 2px solid var(--border-color);
                border-radius: 8px;
                font-size: 1rem;
                transition: all 0.3s ease;
                background: white;
            }

            .form-input:focus {
                outline: none;
                border-color: var(--staff-color);
                box-shadow: 0 0 0 3px rgba(150, 128, 115, 0.1);
            }

            .btn-primary {
                background: var(--staff-color);
                color: white;
                border: none;
                padding: 0.75rem 2rem;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 600;
                font-size: 1rem;
                transition: all 0.3s ease;
                width: 100%;
                margin-top: 1rem;
            }

            .btn-primary:hover {
                background: #7a6a5f;
                transform: translateY(-2px);
            }

            .error-message {
                background: rgba(217, 83, 79, 0.1);
                color: var(--error-color);
                padding: 1rem;
                border-radius: 8px;
                margin-bottom: 1rem;
                display: none;
            }

            .demo-credentials {
                background: #f8f9fa;
                border: 1px solid var(--border-color);
                border-radius: 8px;
                padding: 1rem;
                margin-top: 2rem;
                font-size: 0.9rem;
                color: var(--text-light);
            }

            .demo-credentials h4 {
                margin-bottom: 0.5rem;
                color: var(--text-color);
            }

            .demo-credentials p {
                margin: 0.25rem 0;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="logo">Lumière</div>
            <h2 class="login-title">Staff Login</h2>
            
            <div class="error-message" id="errorMessage">
                <i class="fas fa-exclamation-circle"></i> <span id="errorText"></span>
            </div>
            
            <form id="loginForm">
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" class="form-input" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" class="form-input" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <div class="demo-credentials">
                <h4>Demo Credentials</h4>
                <p><strong>Email:</strong> sarah.mitchell@lumiere.com</p>
                <p><strong>Password:</strong> password</p>
            </div>
        </div>

        <script>
            document.getElementById('loginForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                
                // Basic validation
                if (!email || !password) {
                    showError('Please fill in all fields');
                    return;
                }
                
                // Simulate login (in real app, this would be an API call)
                if (email === 'sarah.mitchell@lumiere.com' && password === 'password') {
                    // Successful login
                    window.location.href = 'index.html';
                } else {
                    showError('Invalid email or password');
                }
            });
            
            function showError(message) {
                const errorMessage = document.getElementById('errorMessage');
                const errorText = document.getElementById('errorText');
                
                errorText.textContent = message;
                errorMessage.style.display = 'block';
                
                // Auto hide after 5 seconds
                setTimeout(() => {
                    errorMessage.style.display = 'none';
                }, 5000);
            }
        </script>
    </body>
    </html>
    <?php
}
?>