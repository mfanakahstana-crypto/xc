<?php
session_start();

// Database Configuration
define(constant_name: 'DB_HOST', value: 'localhost');
define(constant_name: 'DB_USER', value: 'tradevaultadmin');
define(constant_name: 'DB_PASS', value: 'tradevaultadmin2003');
define(constant_name: 'DB_NAME', value: 'trade-vault');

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
<!DOCTYPE html><html lang="en"><head>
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
            background-color: #000000; /* Black background */
            color: #ffffff; /* White text */
            font-family: 'Orbitron', sans-serif;
        }

        .login-card {
            background-color: #000000; /* Black background */
            border: 1px solid #1eff00; /* Red border */
            box-shadow: 0 0 15px #1eff00; /* Red shadow */
        }

        .login-card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: drop-shadow(0 0 10px #1eff00); /* Red shadow */
        }

        .card-body {
            padding: 2rem;
        }

        .brand-wrapper h1 {
            color: #1eff00; /* Red text */
            text-shadow: 0 0 5px #1eff00; /* Red shadow */
            font-weight: 700;
        }

        .brand-wrapper pre p {
            color: #1eff00; /* Red text */
            text-shadow: 0 0 3px #1eff00; /* Red shadow */
            font-style: italic;
        }

        .login-card-description {
            color: #1eff00; /* Red text */
            text-shadow: 0 0 3px #1eff00; /* Red shadow */
            font-weight: 400;
            font-size: 1.5rem;
        }

        .form-control {
            background-color: #000000; /* Black background */
            border: 1px solid #1eff00; /* Red border */
            color: #ffffff; /* White text */
            text-shadow: 0 0 2px #1eff00; /* Red shadow */
        }

        .form-control::placeholder {
            color: #ffffff; /* White placeholder */
            opacity: 0.7;
        }

        .form-control:focus {
            background-color: #000000; /* Black background */
            border-color: #1eff00; /* Red border */
            color: #ffffff; /* White text */
            box-shadow: 0 0 10px #1eff00; /* Red shadow */
        }

        #login {
            background-color: #1eff00; /* Red background */
            color: #000000; /* Black text */
            border: none;
            text-shadow: 0 0 5px #000000; /* Black shadow */
            transition: all 0.3s ease;
            font-weight: 700;
        }

        #login:hover {
            box-shadow: 0 0 15px #1eff00; /* Red shadow */
            transform: scale(1.05);
        }

        #login:active {
            transform: scale(0.95);
        }

        .forgot-password-link {
            color: #1eff00; /* Red text */
            text-shadow: 0 0 3px #1eff00; /* Red shadow */
            transition: all 0.3s ease;
        }

        .forgot-password-link:hover {
            text-shadow: 0 0 10px #1eff00; /* Red shadow */
        }

        .login-card-footer-text {
            color: #1eff00; /* Red text */
            text-shadow: 0 0 3px #1eff00; /* Red shadow */
        }

        .login-card-footer-text a {
            color: #1eff00; /* Red text */
            text-shadow: 0 0 3px #1eff00; /* Red shadow */
            transition: all 0.3s ease;
        }

        .login-card-footer-text a:hover {
            text-shadow: 0 0 10px #1eff00; /* Red shadow */
        }

        .login-card-footer-nav a {
            color: #1eff00; /* Red text */
            text-shadow: 0 0 3px #1eff00; /* Red shadow */
            transition: all 0.3s ease;
        }

        .login-card-footer-nav a:hover {
            text-shadow: 0 0 10px #1eff00; /* Red shadow */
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
                            <div class="brand-wrapper">
                                <h1 class="logo" style="font-weight: bold;">Mentor</h1>
                                <pre><p style="font-weight: bold; font-style: italic;">Admin Dashboard</p></pre>
                            </div>
                            <p class="login-card-description">Sign In</p>
                            <form action="login.php" method="post">
                                <div class="form-group">
                                    <label for="email" class="sr-only">Email</label>
                                    <input type="email" name="email" id="email" class="form-control" placeholder="Email" required="">
                                </div>
                                <div class="form-group mb-4">
                                    <label for="password" class="sr-only">Password</label>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="***********" required="">
                                </div>
                                <input name="login" id="login" class="btn btn-block login-btn mb-4" type="submit" value="Login">
                            </form>
                            <a href="#!" class="forgot-password-link">Forgot password?</a>
                            <p class="login-card-footer-text">Only admins with an account! <a href="/mentorsignup.php" class="text-reset">Sign Up</a></p>
                            <nav class="login-card-footer-nav">
                                <a href="#!">Terms of use.</a>
                                <a href="#!">Privacy policy.</a>
                                <a href="" target="_blank"></a>
                            </nav>
                        </div>
                    </div>
</div>
          <div class="modal <?php echo !empty($message) ? 'show' : ''; ?>" id="messageModal">
        <div class="modal-content">
            <div class="modal-title">mobieaexpert.com says</div>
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
            window.location.href = '/admin/';
            <?php endif; ?>
        }
    </script>

        

</body>
</html>