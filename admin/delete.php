
<?php
session_start();

include '../includes/db.php';

// Only logged-in admins can delete articles
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: articles.php");
    exit();
}

// Verify CSRF token
if (
    !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    die("Invalid request. Please go back and try again.");
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id > 0) {
    try {
        // Get image name before deleting article
        $stmt = $pdo->prepare(
            "SELECT image FROM articles WHERE id = ?"
        );

        $stmt->execute([$id]);
        $article = $stmt->fetch();

        if ($article) {

            // Delete article
            $stmt = $pdo->prepare(
                "DELETE FROM articles WHERE id = ?"
            );

            $stmt->execute([$id]);

            // Delete associated image after successful deletion
            if ($stmt->rowCount() > 0 && !empty($article['image'])) {

                $imageName = basename($article['image']);
                $imagePath = "../images/" . $imageName;

                if (is_file($imagePath)) {
                    unlink($imagePath);
                }
            }
        }

    } catch (PDOException $e) {
        die("Could not delete the article. Please try again.");
    }
}

header("Location: articles.php");
exit();
