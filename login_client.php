<?php
session_start();
require_once 'db.php';

// If already logged in, redirect to index
if (isset($_SESSION['customer_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM customers WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['customer_id'] = $user['id'];
                $_SESSION['customer_name'] = $user['full_name'];
                $_SESSION['customer_email'] = $user['email'];
                
                // Redirect to previous page or index
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
                header("Location: $redirect");
                exit();
            } else {
                $error = "Invalid email or password!";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all fields!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MyVitaminStore</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --primary-teal: #48AD92;
            --primary-dark: #3d937a;
        }

        body {
            background-color: #f8faf9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(72, 173, 146, 0.1);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
            border: 1px solid rgba(72, 173, 146, 0.1);
        }

        .auth-header {
            background: linear-gradient(135deg, var(--primary-teal), var(--primary-dark));
            padding: 3rem 2rem;
            color: white;
            text-align: center;
        }

        .auth-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.75rem;
        }

        .auth-header p {
            margin: 0.5rem 0 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .auth-body {
            padding: 3rem;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #444;
            margin-bottom: 0.5rem;
        }

        .form-control {
            padding: 0.85rem 1rem;
            border-radius: 12px;
            border: 1px solid #e1e8e6;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-teal);
            box-shadow: 0 0 0 4px rgba(72, 173, 146, 0.1);
        }

        .btn-auth {
            background-color: var(--primary-teal);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 12px;
            font-weight: 600;
            width: 100%;
            margin-top: 1.5rem;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-auth:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(72, 173, 146, 0.3);
            color: white;
        }

        .auth-footer {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #f0f0f0;
            margin-top: 2.5rem;
            font-size: 0.9rem;
            color: #666;
        }

        .auth-footer a {
            color: var(--primary-teal);
            text-decoration: none;
            font-weight: 600;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .logo-small {
            display: flex;
            align-items: baseline;
            justify-content: center;
            margin-bottom: 1.5rem;
            text-decoration: none;
        }

        .alert {
            border-radius: 12px;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body>

    <div class="auth-card">
        <div class="auth-header">
            <a href="index.php" class="logo-small">
                <span style="color: #fff; font-size: 1.4rem;">my</span>
                <span style="color: #fff; font-size: 1.6rem; font-weight: 700;">vitamin</span>
                <span style="color: #fff; font-size: 1.4rem;">store</span>
            </a>
            <h2>Welcome Back</h2>
            <p>Login to your account</p>
        </div>

        <div class="auth-body">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="login_client.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="position-relative">
                        <input type="email" name="email" class="form-control" placeholder="" required>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label">Password</label>
                        <!-- <a href="#" class="text-teal small" style="color: var(--primary-teal); text-decoration: none;">Forgot?</a> -->
                    </div>
                    <input type="password" name="password" class="form-control" placeholder="" required>
                </div>

                <button type="submit" class="btn btn-auth">Login</button>

                <div class="auth-footer">
                    Don't have an account? <a href="register.php">Create one</a>
                </div>
            </form>
        </div>
    </div>

</body>

</html>