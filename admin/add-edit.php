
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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$title = "";
$summary = "";
$content = "";
$author = "";
$category_id = "";
$status = "Draft";
$error = "";
$oldImage = "";

// Load existing article for editing
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();

    if (!$article) {
        die("Article not found.");
    }

    $title = $article['title'];
    $summary = $article['summary'];
    $content = $article['content'];
    $author = $article['author'];
    $category_id = $article['category_id'];
    $status = $article['publish_status'];
    $oldImage = $article['image'];
}

// Save article
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request. Please refresh the page and try again.";
    }

    $title = trim($_POST['title'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $status = $_POST['status'] ?? 'Draft';

    $image = $oldImage;

    // Validate required fields
    if ($error === "" && ($title === "" || $content === "" || $category_id <= 0)) {
        $error = "Please fill all required fields.";
    }

    // Validate publishing status
    if ($error === "" && !in_array($status, ['Draft', 'Published'], true)) {
        $error = "Invalid article status.";
    }

    // Check whether category exists
    if ($error === "") {
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
        $stmt->execute([$category_id]);

        if (!$stmt->fetch()) {
            $error = "Please select a valid category.";
        }
    }

    // Handle image upload
    if (
        $error === "" &&
        isset($_FILES['image']) &&
        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        $file = $_FILES['image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = "Image upload failed.";
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $error = "Image must be smaller than 2 MB.";
        } else {
            $allowed = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp'
            ];

            $extension = strtolower(
                pathinfo($file['name'], PATHINFO_EXTENSION)
            );

            $mimeType = mime_content_type($file['tmp_name']);

            if (
                !isset($allowed[$extension]) ||
                $mimeType !== $allowed[$extension]
            ) {
                $error = "Only valid JPG, PNG and WEBP images are allowed.";
            } else {
                $image = bin2hex(random_bytes(16)) . "." . $extension;

                $uploadPath = "../images/" . $image;

                if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $error = "Could not save the uploaded image.";
                }
            }
        }
    }

    // Insert or update article
    if ($error === "") {
        try {
            if ($id > 0) {
                $sql = "UPDATE articles SET
                        title = ?,
                        summary = ?,
                        content = ?,
                        image = ?,
                        category_id = ?,
                        author = ?,
                        publish_status = ?
                        WHERE id = ?";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $title,
                    $summary,
                    $content,
                    $image,
                    $category_id,
                    $author,
                    $status,
                    $id
                ]);

            } else {
                $sql = "INSERT INTO articles
                        (title, summary, content, image,
                         category_id, author, publish_status)
                        VALUES (?, ?, ?, ?, ?, ?, ?)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $title,
                    $summary,
                    $content,
                    $image,
                    $category_id,
                    $author,
                    $status
                ]);
            }

            header("Location: articles.php");
            exit();

        } catch (PDOException $e) {
            $error = "Could not save the article. Please try again.";
        }
    }
}

// Get categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add/Edit Article - TechNews</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2><?php echo $id > 0 ? "Edit Article" : "Add New Article"; ?></h2>

    <?php if ($error !== "") { ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

        <div class="mb-3">
            <label class="form-label">Article Title</label>
            <input type="text" name="title"
                   class="form-control"
                   value="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Summary</label>
            <textarea name="summary"
                      class="form-control"
                      rows="3"><?php echo htmlspecialchars($summary, ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Full Article</label>
            <textarea name="content"
                      class="form-control"
                      rows="6"
                      required><?php echo htmlspecialchars($content, ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>

            <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>

                <?php foreach ($categories as $cat) { ?>
                    <option value="<?php echo (int)$cat['id']; ?>"
                        <?php echo ($category_id == $cat['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author"
                   class="form-control"
                   value="<?php echo htmlspecialchars($author, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Upload Image</label>
            <input type="file" name="image"
                   class="form-control"
                   accept=".jpg,.jpeg,.png,.webp">
            <small class="text-muted">Maximum size: 2 MB</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>

            <select name="status" class="form-select">

                <option value="Draft"
                    <?php echo $status === "Draft" ? "selected" : ""; ?>>
                    Draft
                </option>

                <option value="Published"
                    <?php echo $status === "Published" ? "selected" : ""; ?>>
                    Published
                </option>

            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Save Article
        </button>

        <a href="articles.php" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
