
<?php
include 'includes/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = 'navyanpatil903@gmail.com';
    $newPassword = $_POST['password'] ?? '';

    if (strlen($newPassword) < 8) {
        $message = 'Password must contain at least 8 characters.';
    } else {

        $hashedPassword = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE users SET password = ? WHERE email = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ss",
            $hashedPassword,
            $email
        );

        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) === 1) {
            $message = 'Password reset successfully! You can now log in.';
        } else {
            $message = 'Password was not changed. Check the database.';
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Admin Password</title>
</head>
<body>
    <h2>Reset TechNews Admin Password</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">
        <label>Enter your new password:</label>
        <input type="password" name="password" minlength="8" required>
        <button type="submit">Reset Password</button>
    </form>
</body>
</html>
