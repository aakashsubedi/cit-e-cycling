<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | Cit-E Cycling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.html"><span class="brand-icon">🚴</span> Cit-E Cycling</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="register_form.html">Register Interest</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_login.html">Admin Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="glass-card no-hover fade-in-up" style="margin-top: 2rem;">
    <?php
        
        include 'dbconnect.php';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            $usernameInput = isset($_POST['username']) ? trim($_POST['username']) : '';
            $passwordInput = isset($_POST['password']) ? $_POST['password'] : '';

            // Server-side validation
            if (empty($usernameInput) || empty($passwordInput)) {
                echo '<div class="card-header-custom"><span class="icon">⚠️</span> Validation Error</div>';
                echo '<div class="alert-danger-custom mb-3">Both username and password are required.</div>';
                echo '<a href="admin_login.html" class="btn btn-outline-accent">← Try Again</a>';
            } else {
                try {
                    $conn = new PDO("mysql:host=$db_servername;dbname=$db_database", $db_username, $db_password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    
                    // Prepared statement to check credentials against user table
                    $stmt = $conn->prepare("SELECT * FROM user WHERE username = :username AND password = :password");
                    $stmt->bindParam(':username', $usernameInput);
                    $stmt->bindParam(':password', $passwordInput);
                    $stmt->execute();
                    
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($result) {
                        // Login successful — set session variables
                        $_SESSION['loggedin'] = true;
                        $_SESSION['username'] = $result['username'];
                        $_SESSION['user_id'] = $result['id'];
                        
                        // Redirect to admin menu
                        header("Location: admin_menu.php");
                        exit();
                    } else {
                        // Invalid credentials
                        echo '<div class="card-header-custom"><span class="icon">❌</span> Login Failed</div>';
                        echo '<div class="alert-danger-custom mb-3">Invalid username or password. Please try again.</div>';
                        echo '<a href="admin_login.html" class="btn btn-outline-accent">← Try Again</a>';
                    }
                    
                } catch(PDOException $e) {
                    echo '<div class="card-header-custom"><span class="icon">❌</span> Error</div>';
                    echo '<div class="alert-danger-custom mb-3">A database error occurred. Please try again later.</div>';
                    echo '<p class="text-secondary" style="font-size:0.8rem;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
                    echo '<a href="admin_login.html" class="btn btn-outline-accent">← Try Again</a>';
                }
            }
        }
        else{
            echo '<div class="card-header-custom"><span class="icon">⚠️</span> Invalid Access</div>';
            echo '<div class="alert-warning-custom mb-3">You\'re here by mistake. Please use the login form.</div>';
            echo '<a href="admin_login.html" class="btn btn-accent">Go to Login</a>';
        }
        ?>
                </div>
            </div>
        </div>

        <footer class="site-footer">
            &copy; 2025 Cit-E Cycling. All rights reserved.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>