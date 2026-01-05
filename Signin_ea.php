<?php
session_start();

// Database Configuration
define(constant_name: 'DB_HOST', value: 'localhost');
define(constant_name: 'DB_USER', value: 'mobieaexpertadmin');
define(constant_name: 'DB_PASS', value: 'mobieaadmin2003');
define(constant_name: 'DB_NAME', value: 'mobi-ea');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $message = "Please enter both email and password.";
        $messageType = 'error';
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, email, password, status FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                if ($user['status'] === 'active') {
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_name'] = $user['full_name'];
                    $_SESSION['admin_email'] = $user['email'];
                    
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $message = "Your account is pending activation. Please wait for admin approval so you can login.";
                    $messageType = 'error';
                }
            } else {
                $message = "Invalid email or password.";
                $messageType = 'error';
            }
        } else {
            $message = "Invalid email or password.";
            $messageType = 'error';
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sign In | EA Mobile</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/materialdesignicons.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="shortcut icon" href="images/sitelogo.png">
    <link rel="icon" href="images/sitelogo.png">
    <style>
        body {
            font-family: 'Orbitron', sans-serif;
            background: #000000;
            color: #fff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            width: 100%;
        }

        .card {
            background: #000000;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 30px gray;
        }

 

        h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: -1px;
        }

        .subtitle {
            font-style: italic;
            color: #a0a0a0;
            margin-bottom: 40px;
            font-size: 18px;
        }

        h2 {
            font-size: 28px;
            margin-bottom: 30px;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 20px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"] {
            width: 100%;
            padding: 16px 20px;
            background: transparent;
            border: 2px solid #4a4a4a;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            transition: all 0.3s;
        }

        input:focus {
            outline: none;
            border-color: white;
            background: #000000;
        }

        input::placeholder {
            color: #6a6a6a;
        }

        .file-upload {
            margin-top: 30px;
        }

        .file-label {
            font-size: 16px;
            margin-bottom: 15px;
            display: block;
            color: #e0e0e0;
        }

        .file-button {
            width: 100%;
            padding: 16px;
            background: transparent;
            border: 2px solid #4a4a4a;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .file-button:hover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }

        .file-status {
            color: #a0a0a0;
            font-size: 14px;
            margin-top: 10px;
        }

        .btn-submit {
            width: 100%;
            padding: 18px;
            background: white;
            border: none;
            border-radius: 10px;
            color: black;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 30px;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px white;
        }

        .btn-submit:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .btn-login {
            background: white;
        }

        .btn-login:hover {
            box-shadow: 0 10px 30px white;
        }

        .links {
            margin-top: 25px;
            text-align: left;
        }

        .links a {
            color: white;
            text-decoration: none;
            font-size: 15px;
            display: block;
            margin: 8px 0;
            transition: color 0.3s;
        }

        .links a:hover {
            color: white;
        }

        .signup-link {
            color: #fff;
            text-decoration: underline;
            font-weight: 600;
        }

        .footer-links {
            margin-top: 30px;
            align-items: center;
            justify-content: center;
            padding-top: 20px;
            border-top: 1px solid #3a3a3a;
            display: flex;
            gap: 15px;
        }

        .footer-links a {
            color: #6a6a6a;
            text-decoration: none;
            font-size: 14px;
        }

        .footer-links a:hover {
            color: #a0a0a0;
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .toggle-link {
            margin-top: 20px;
            text-align: center;
        }

        .toggle-link a {
            color: #fff;
            text-decoration: underline;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
        }

        .toggle-link a:hover {
            text-decoration: underline;
        }

        
        .password-toggle {
            position: relative;
        }

        .password-toggle input {
            padding-right: 50px;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6a6a6a;
            font-size: 20px;
            user-select: none;
        }

        .toggle-password:hover {
            color: #a0a0a0;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        
        .modal.show {
            display: flex;
        }
        
        .modal-content {
            background: #2a2a2a;
            padding: 40px;
            border-radius: 15px;
            max-width: 400px;
            text-align: center;
        }
        
        .modal-title {
            font-size: 18px;
            margin-bottom: 20px;
            color: #ddd;
        }
        
        .modal-message {
            font-size: 16px;
            line-height: 1.5;
            margin-bottom: 30px;
        }
        
        .modal-btn {
            padding: 12px 40px;
            background: #4a4a4a;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
        }
        
        .modal-btn:hover {
            background: #5a5a5a;
        }
        
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .logo-section {
                display: none;
            }
            
            .form-section {
                padding: 30px 20px;
            }
        }

    </style>

</head>
<body>
    <main class="d-flex align-items-center min-vh-100 py-3 py-md-0">
        <div class="container">
            <div class="card login-card">
                <div class="row no-gutters">
                    <div class="col-md-5">
                        <img src="images/adminlogo.png" alt="login" class="login-card-img img-fluid">
                    </div>
                    <div class="col-md-7">
                        <div class="card-body">
                              <form method="POST" id="loginForm" action="">
                    <div class="form-group">
                        <input 
                            type="email" 
                            id="signinEmail" 
                            name="email"
                            placeholder="Email"
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                            required
                        >
                    </div>

                    <div class="form-group password-toggle">
                        <input 
                            type="password" 
                            id="signinPassword" 
                            name="password"
                            placeholder="************"
                            required
                        >
                        <span class="toggle-password" onclick="togglePassword('signinPassword')">👁️</span>
                    </div>

                    <button type="submit" class="btn-submit btn-login">Login</button>
                </form>

                <div class="links">
                    <a href="#" onclick="forgotPassword()">Forgot password?</a>
                    <a>Only admins with an account! <span class="signup-link" onclick="showSignUp()">Sign Up</span></a>
                </div>

                <div class="footer-links">
                    <a href="#">Terms of use.</a>
                    <a href="#">Privacy policy.</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal <?php echo !empty($message) ? 'show' : ''; ?>" id="messageModal">
        <div class="modal-content">
            <div class="modal-title">eamerge.com says</div>
            <div class="modal-message"><?php echo $message; ?></div>
            <button class="modal-btn" onclick="closeModal()">OK</button>
        </div>
    </div>

    <script>
        function closeModal() {
            document.getElementById('messageModal').classList.remove('show');
        }

        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        // Small submit feedback to prevent double submits
        var loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', function() {
                var btn = this.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.textContent = 'Logging in...';
                }
            });
        }
    </script>
    
    
</body>
</html>