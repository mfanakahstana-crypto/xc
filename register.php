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
    $fullName = trim($_POST['full_name'] ?? '');
    $displayName = trim($_POST['display_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $instagram = trim($_POST['instagram'] ?? '');
    $tiktok = trim($_POST['tiktok'] ?? '');
    $telegram = trim($_POST['telegram'] ?? '');
    $password = $_POST['password'] ?? '';
    $accountType = $_POST['account_type'] ?? 'broker';
    
    // File upload handling
    $mtFile = '';
    if (isset($_FILES['mt_file']) && $_FILES['mt_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = time() . '_' . basename($_FILES['mt_file']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['mt_file']['tmp_name'], $targetPath)) {
            $mtFile = $fileName;
        }
    }
    
    // Validation
    $errors = [];
    
    if (empty($fullName)) {
        $errors[] = "Full name is required";
    }
    
    if (empty($displayName)) {
        $errors[] = "Display name is required";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    // Check if email already exists
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $errors[] = "Email already exists";
        }
        $stmt->close();
    }
    
    if (empty($errors)) {
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO admins (full_name, display_name, email, whatsapp, instagram, tiktok, telegram, password, mt_file, account_type, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
        $stmt->bind_param("ssssssssss", $fullName, $displayName, $email, $whatsapp, $instagram, $tiktok, $telegram, $hashedPassword, $mtFile, $accountType);
        
        if ($stmt->execute()) {
            $message = "Thank you for joining us, your account will be activated then you can login.";
            $messageType = 'success';
        } else {
            $message = "Registration failed. Please try again.";
            $messageType = 'error';
        }
        $stmt->close();
    } else {
        $message = implode("<br>", $errors);
        $messageType = 'error';
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trade Vault | Mobile Hosting</title>

    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.materialdesignicons.com/4.8.95/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="uploads/assets/css/login.css">
    <link rel="shortcut icon" href="home/images/logo.png" />
    <link rel="icon" href="home/images/logo.png" />

    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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
    <!-- Registration Form -->
    <div class="container">
        <div id="signupPage" class="page active">
            <div class="card">
                <h1>Trade Vault Admin</h1>
                <p class="subtitle">             _New Mentor_</p>
                <h2>Sign Up Page !</h2>

                <form method="POST" enctype="multipart/form-data" id="registrationForm">
                    <div class="form-group">
                        <input 
                            type="text" 
                            id="fullName" 
                            placeholder="Full name"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <input 
                            type="text" 
                            id="displayName" 
                            placeholder="Display name, eg. Today Forex Trader"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <input 
                            type="email" 
                            id="signupEmail" 
                            placeholder="Email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <input 
                            type="tel" 
                            id="whatsapp" 
                            placeholder="WhatsApp Number"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <input 
                            type="text" 
                            id="instagram" 
                            placeholder="Instagram Link (e.g., https://instagram.com/username)"
                        >
                    </div>

                    <div class="form-group">
                        <input 
                            type="text" 
                            id="tiktok" 
                            placeholder="TikTok Link (e.g., https://tiktok.com/@username)"
                        >
                    </div>

                    <div class="form-group">
                        <input 
                            type="text" 
                            id="telegram" 
                            placeholder="Telegram Channel/Group Link (e.g., https://t.me/channel)"
                        >
                    </div>

                    <div class="form-group password-toggle">
                        <input 
                            type="password" 
                            id="signupPassword" 
                            placeholder="Password"
                            required
                            minlength="8"
                        >
                        <span class="toggle-password" onclick="togglePassword('signupPassword')"></span>
                    </div>

                    <div class="form-group password-toggle">
                        <input 
                            type="password" 
                            id="confirmPassword" 
                            placeholder="Confirm Password"
                            required
                        >
                        <span class="toggle-password" onclick="togglePassword('confirmPassword')"></span>
                    </div>

                    
                    <button type="submit" class="btn-submit">Register</button>
                </form>

                <div class="toggle-link">
                    Only admins with an account! <a href="login.php">Sign in</a>
                </div>

                <div class="footer-links">
                    <a href="#">Terms of use.</a>
                    <a href="#">Privacy policy.</a>
                </div>
                
            </div>
        </div>

        <div class="modal <?php echo !empty($message) ? 'show' : ''; ?>" id="messageModal">
        <div class="modal-content">
            <div class="modal-title">tradevault.com says</div>
            <div class="modal-message"><?php echo $message; ?></div>
            <button class="modal-btn" onclick="closeModal()">OK</button>
        </div>
    </div>

        <script>
        // File upload handling
        document.getElementById('mt_file').addEventListener('change', function(e) {
            const fileStatus = document.getElementById('fileStatus');
            if (e.target.files.length > 0) {
                fileStatus.textContent = e.target.files[0].name;
                fileStatus.style.color = '#4a4';
            } else {
                fileStatus.textContent = 'No file selected';
                fileStatus.style.color = '#999';
            }
        });
        
        function closeModal() {
            document.getElementById('messageModal').classList.remove('show');
            <?php if ($messageType === 'success'): ?>
            window.location.href = 'login.php';
            <?php endif; ?>
        }
    </script>

        

</body>
</html>