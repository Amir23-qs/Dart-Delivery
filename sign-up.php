<?php
require '../Soft/PHP/include-db.php'; 

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    // 1. Get data and escape it
    $name     = mysqli_real_escape_string($conn, $_POST['full_name']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
   

    // 2. Check if email exists (Using 'email' column from your screenshot)
    $query = "SELECT user_id FROM users WHERE email='$email'";
    $checkEmail = mysqli_query($conn, $query);

    if (!$checkEmail) {
        die("Query Failed: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($checkEmail) > 0) {
        $error = "❌ This email is already registered.";
    } else {
        // 3. Hash password
        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
        
        // 4. Insert into DB (Matching your screenshot column names)
        // Note: I'm setting 'role' to 'Customer' by default
        $sql = "INSERT INTO users (full_name, email, password_hash, role , is_active) 
                VALUES ('$name', '$email', '$hashed_pass', '$role', 1)";
        
        if (mysqli_query($conn, $sql)) {
            $success = "✅ Account created! Redirecting...";
            header("refresh:2;url=login.php");
        } else {
            $error = "❌ Database Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | DARTDELIVERY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; display: flex; align-items: center; min-height: 100vh; }
        .auth-card { max-width: 450px; width: 100%; margin: auto; padding: 2rem; border-radius: 15px; background: #fff; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .error-feedback { color: #dc3545; font-size: 0.875rem; display: none; margin-top: 5px; }
        .logo-text { color: #2c7da0; font-weight: bold; letter-spacing: -1px; }
    </style>
</head>


<body>

<div class="container">
    <div class="auth-card">
        <div class="text-center mb-4">
            <h1 class="logo-text h3">DARTDELIVERY</h1>
            <p class="text-muted small">fast · smart · trackable</p>
        </div>

        <h2 class="h5 mb-3 text-center">Create account</h2>

        <?php if($error): ?> <div class="alert alert-danger py-2"><?php echo $error; ?></div> <?php endif; ?>
        <?php if($success): ?> <div class="alert alert-success py-2"><?php echo $success; ?></div> <?php endif; ?>

        <form action="sign-up.php" method="POST" id="signupForm">
            <div class="mb-3">
                <label class="form-label small fw-bold">Full Name</label>
                <input type="text" name="full_name" id="name" class="form-control" placeholder="Name">
                <div id="nameError" class="error-feedback">Please enter your full name.</div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Role</label>
 <div class="mb-3 text-start"> 
    <label class="form-label fw-bold small d-block mb-1">🛠️ Role</label>
    <select name="role" class="form-select" required style="border-radius: 8px; height: 45px;">
        <option value="" disabled selected>Choose your role...</option>
        <option value="Driver">Driver</option>
        <option value="Dispatcher">Dispatcher</option>
        <option value="Mechanic">Mechanic</option>
    </select>
</div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="name@example.com">
                <div id="emailError" class="error-feedback">Please enter a valid email address.</div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••">
                <div id="passError" class="error-feedback">Min 6 chars, at least one letter and one number.</div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Confirm Password</label>
                <input type="password" id="confirm" class="form-control" placeholder="••••••••">
                <div id="confirmError" class="error-feedback">Passwords do not match.</div>
            </div>

            <button type="submit"  name="register" class="btn btn-primary w-100 fw-bold py-2 mt-2" style="background: #2c7da0; border: none;">
                Sign up →
            </button>
        </form>

        <div class="text-center mt-4 small">
            Already have an account? <a href="login.php" class="text-decoration-none">Log in</a>
        </div>
    </div>
</div>

<script src="js/sign-up.js"></script>
</body>
</html>