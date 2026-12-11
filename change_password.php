
<?php
session_start();

include 'includes/db.php';

// Only logged-in users can change their password
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";
$messageType = "danger";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $message = "Invalid request. Please refresh the page.";
    } else {

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $message = "Please fill in all fields.";

        } elseif (strlen($newPassword) < 8) {
            $message = "New password must contain at least 8 characters.";

        } elseif ($newPassword !== $confirmPassword) {
            $message = "New passwords do not match.";

        } elseif ($currentPassword === $newPassword) {
            $message = "New password must be different from the current password.";

        } else {

            // Get logged-in user's password
            $stmt = $pdo->prepare(
                "SELECT password FROM users WHERE id = ?"
            );
            $stmt->execute([$_SESSION['user_id']]);

            $user = $stmt->fetch();

            if (!$user || !password_verify($currentPassword, $user['password'])) {
                $message = "Current password is incorrect.";

            } else {

                // Hash and update new password
                $hashedPassword = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                $stmt = $pdo->prepare(
                    "UPDATE users SET password = ? WHERE id = ?"
                );

                $stmt->execute([
                    $hashedPassword,
                    $_SESSION['user_id']
                ]);

                $message = "Password changed successfully!";
                $messageType = "success";

                // Generate a fresh CSRF token
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Change Admin Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-5 mx-auto bg-white p-4 rounded shadow">

        <h2 class="text-center mb-4">Change Admin Password</h2>

        <?php if ($message !== "") { ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

            <label class="form-label">Current Password</label>
            <input type="password"
                   name="current_password"
                   class="form-control mb-3"
                   required>

            <label class="form-label">New Password</label>
            <input type="password"
                   name="new_password"
                   class="form-control mb-3"
                   minlength="8"
                   required>

            <label class="form-label">Confirm New Password</label>
            <input type="password"
                   name="confirm_password"
                   class="form-control mb-3"
                   minlength="8"
                   required>

            <button type="submit" class="btn btn-primary w-100">
                Change Password
            </button>

            <a href="index.php" class="btn btn-secondary w-100 mt-2">
                Back to Home
            </a>

        </form>

    </div>
</div>

</body>
</html>
