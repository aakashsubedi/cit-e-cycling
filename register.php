<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register your interest | Cit-E Cycling</title>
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
            <div class="col-lg-7 col-md-9">
                <div class="glass-card no-hover fade-in-up">
    <?php
    //including connection variables  
    include 'dbconnect.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Server-side validation
        $firstname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
        $surname = isset($_POST['surname']) ? trim($_POST['surname']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $terms = isset($_POST['terms']) ? 1 : 0;

        $errors = [];

        if (empty($firstname) || strlen($firstname) < 2) {
            $errors[] = "First name is required (at least 2 characters).";
        }
        if (empty($surname) || strlen($surname) < 2) {
            $errors[] = "Surname is required (at least 2 characters).";
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "A valid email address is required.";
        }
        if ($terms !== 1) {
            $errors[] = "You must accept the terms and conditions.";
        }

        if (!empty($errors)) {
            echo '<div class="card-header-custom"><span class="icon">⚠️</span> Validation Error</div>';
            echo '<div class="alert-danger-custom mb-3"><ul class="mb-0" style="padding-left: 1.25rem;">';
            foreach ($errors as $error) {
                echo '<li>' . htmlspecialchars($error) . '</li>';
            }
            echo '</ul></div>';
            echo '<a href="register_form.html" class="btn btn-outline-accent">← Try Again</a>';
        } else {
            try {
                $conn = new PDO("mysql:host=$db_servername;dbname=$db_database", $db_username, $db_password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Prepared INSERT statement to prevent SQL injection
                $stmt = $conn->prepare("INSERT INTO interest (firstname, surname, email, terms) VALUES (:firstname, :surname, :email, :terms)");
                $stmt->bindParam(':firstname', $firstname);
                $stmt->bindParam(':surname', $surname);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':terms', $terms, PDO::PARAM_INT);
                $stmt->execute();

                echo '<div class="card-header-custom"><span class="icon">✅</span> Registration Successful</div>';
                echo '<div class="alert-success-custom mb-3">';
                echo 'Thank you, <strong>' . htmlspecialchars($firstname) . ' ' . htmlspecialchars($surname) . '</strong>! ';
                echo 'Your interest has been registered. We\'ll contact you at <strong>' . htmlspecialchars($email) . '</strong> with event updates.';
                echo '</div>';
                echo '<a href="index.html" class="btn btn-accent">← Back to Home</a>';

            } catch(PDOException $e) {
                echo '<div class="card-header-custom"><span class="icon">❌</span> Error</div>';
                echo '<div class="alert-danger-custom mb-3">An error occurred while registering your interest. Please try again later.</div>';
                echo '<p class="text-secondary" style="font-size:0.8rem;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '<a href="register_form.html" class="btn btn-outline-accent">← Try Again</a>';
            }
        }
    } else {
        echo '<div class="card-header-custom"><span class="icon">⚠️</span> Invalid Access</div>';
        echo '<div class="alert-warning-custom mb-3">This page should be accessed via the registration form.</div>';
        echo '<a href="register_form.html" class="btn btn-accent">Go to Registration Form</a>';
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