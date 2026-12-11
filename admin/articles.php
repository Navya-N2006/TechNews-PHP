
<?php
session_start();

include '../includes/db.php';

// Check admin login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Fetch all articles using PDO
$sql = "SELECT articles.*, categories.name AS category_name
        FROM articles
        LEFT JOIN categories
        ON articles.category_id = categories.id
        ORDER BY articles.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$articles = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Articles - TechNews</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2>Admin Dashboard</h2>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin', ENT_QUOTES, 'UTF-8'); ?>!
    </p>

    <div class="mb-3">

        <a href="add-edit.php" class="btn btn-primary">
            Add New Article
        </a>

        <a href="../index.php" class="btn btn-secondary">
            View Website
        </a>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>

    <h4 class="mt-4">Manage Articles</h4>

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($articles)) { ?>

                    <?php foreach ($articles as $article) { ?>

                        <tr>

                            <td>
                                <?php echo (int)$article['id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($article['category_name'] ?? 'General', ENT_QUOTES, 'UTF-8'); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($article['publish_status'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>

                            <td>

                                <a href="add-edit.php?id=<?php echo (int)$article['id']; ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="delete.php"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this article?');">

                                    <input type="hidden"
                                           name="id"
                                           value="<?php echo (int)$article['id']; ?>">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            No articles available.
                        </td>
                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
