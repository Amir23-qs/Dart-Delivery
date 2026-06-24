<?php
ob_start(); 
session_start(); 

require_once __DIR__ . '/PHP/include-db.php'; 

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            
            // ========== ROLE-BASED REDIRECTION ==========
            switch ($user['role']) {
                case 'Driver':
                    header("Location: controllers/DriverController.php?action=dashboard");
                    break;
                case 'Dispatcher':
                    header("Location: controllers/DispatcherController.php?action=dashboard");
                    break;                
                case 'Customer':
                    header("Location: customer_portal.php");        // change later
                    break;
                case 'Mechanic':
                    header("Location: controllers/MechanicController.php?action=dashboard");
                    break;
                default:
                    header("Location: index.php");
                    break;
            }
            exit();
        } else {
            $error = "❌ Incorrect password. Please try again.";
        }
    } else {
        $error = "❌ No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | DARTDELIVERY</title>
    <link rel="stylesheet" href="css/login&sign-up.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="logo">
                <h1>DARTDELIVERY</h1>
                <p>fast · smart · trackable</p>
            </div>

            <h2>Welcome Back</h2>
            <div class="subtitle">Log in to your account to continue</div>

            <form action="login.php" method="POST" id="loginForm">
                
                <div class="mb-3 text-start">
                    <label class="form-label fw-bold small d-block mb-1">📧 Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="john@example.com" required style="border-radius: 8px; height: 45px;">
                </div>

                <div class="mb-4 text-start">
                    <label class="form-label fw-bold small d-block mb-1">🔒 Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required style="border-radius: 8px; height: 45px;">
                </div>

                <button type="submit" name="login_btn" class="auth-btn w-100">Log in →</button>
            </form>

            <?php if($error): ?>
                <div class="error-msg text-danger mt-3 fw-bold text-center" style="font-size: 0.9rem;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="switch-prompt mt-4">
                Don't have an account?
                <button class="switch-link" onclick="window.location.href='sign-up.php'">Sign up</button>
            </div>

            <footer>© 2026 DARTDELIVERY – real‑time logistics</footer>
        </div>
    </div>

    <script>
        document.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                document.querySelector('.auth-btn').click();
            }
        });
    </script>
</body>
</html>