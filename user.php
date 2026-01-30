<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db.php';

$admin_id = $_SESSION['admin_id'];

// Fetch current admin details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $username = trim($_POST['username']);

        if (!empty($username)) {
            try {
                $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
                $stmt->execute([$username, $admin_id]);
                $_SESSION['admin_username'] = $username;
                $success = "Profile updated successfully!";
                $admin['username'] = $username;
            } catch (PDOException $e) {
                if ($e->getCode() == '23000') {
                    $error = "Username already exists!";
                } else {
                    $error = "Update failed!";
                }
            }
        } else {
            $error = "Username cannot be empty!";
        }
    } elseif (isset($_POST['change_password'])) {
        $current_pass = $_POST['current_password'];
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];

        if (password_verify($current_pass, $admin['password'])) {
            if ($new_pass === $confirm_pass) {
                if (strlen($new_pass) >= 6) {
                    $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashed, $admin_id]);
                    $success = "Password changed successfully!";
                    // Fetch updated password hash for current object
                    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
                    $stmt->execute([$admin_id]);
                    $admin['password'] = $stmt->fetchColumn();
                } else {
                    $error = "New password must be at least 6 characters!";
                }
            } else {
                $error = "New passwords do not match!";
            }
        } else {
            $error = "Current password is incorrect!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile - MyVitaminStore</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border);
            padding-bottom: 1rem;
        }

        .card-header h2 {
            font-size: 1.25rem;
            color: var(--text-dark);
        }
    </style>
</head>

<body class="admin-body">

    <div class="sidebar">
        <div class="logo">
            <img src="Images/MVS-Logo-White.webp" alt="MVS Admin" class="admin-logo">
        </div>
        <ul class="nav-links">
            <li class="nav-item">
                <a href="admin.php" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin.php#products-section" class="nav-link">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="user.php" class="nav-link active">
                    <i class="fas fa-user-shield"></i>
                    <span>Admin Profile</span>
                </a>
            </li>
        </ul>
        <div class="nav-footer">
            <a href="logout.php" class="nav-link">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <a href="admin.php" style="color: var(--text-dark); font-size: 1.2rem;"><i
                        class="fas fa-arrow-left"></i></a>
                <h1>Admin Details</h1>
            </div>
            <div class="user-wrapper">
                <div class="user-profile">
                    <span><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['admin_username'], 0, 1)); ?></div>
                    <i class="fas fa-chevron-down" style="font-size: 0.8rem; color: var(--text-muted);"></i>
                </div>
                <div class="dropdown-menu">
                    <a href="user.php" class="dropdown-item">
                        <i class="fas fa-user-circle"></i> Admin Details
                    </a>
                    <hr style="border: none; border-top: 1px solid var(--border);">
                    <a href="logout.php" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <div class="profile-container">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-user-edit"></i> Profile Information</h2>
                </div>
                <form method="POST">
                    <div class="form-group">
                        <label>Admin Username</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($admin['username']); ?>"
                            class="form-control" required>
                    </div>
                    <div style="margin-top: 1.5rem;">
                        <button type="submit" name="update_profile" class="btn btn-primary">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-key"></i> Security Settings</h2>
                </div>
                <form method="POST">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="form-control" required
                            placeholder="Enter current password">
                    </div>
                    <div class="grid-2" style="margin-top: 1rem;">
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_password" class="form-control" required
                                placeholder="Min. 6 chars">
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" required
                                placeholder="Confirm new password">
                        </div>
                    </div>
                    <div style="margin-top: 1.5rem;">
                        <button type="submit" name="change_password" class="btn btn-primary"
                            style="background-color: var(--text-dark);">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>