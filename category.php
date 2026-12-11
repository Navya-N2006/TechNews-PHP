
<?php
include 'includes/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Get category
$stmt = $pdo->prepare(
    "SELECT * FROM categories WHERE id = :id"
);
$stmt->execute(['id' => $id]);

$category = $stmt->fetch();

$pageTitle = $category
    ? $category['name'] . " - TechNews"
    : "Category - TechNews";

include 'includes/header.php';
?>

<div class="container mt-4">

    <?php if ($category) { ?>

        <h2 class="mb-4">
            <?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?>
            News
        </h2>

        <?php
        // Fetch published articles in this category
        $stmt = $pdo->prepare(
            "SELECT * FROM articles
             WHERE category_id = :category_id
             AND publish_status = 'Published'
             ORDER BY created_at DESC"
        );

        $stmt->execute([
            'category_id' => $id
        ]);

        $articles = $stmt->fetchAll();
        ?>

        <div class="row">

            <?php if (count($articles) > 0) { ?>

                <?php foreach ($articles as $article) { ?>

                    <div class="col-md-4">

                        <div class="news-card">

                            <?php
                            $imageName = basename($article['image'] ?? '');
                            $imagePath = __DIR__ . '/images/' . $imageName;
                            ?>

                            <?php if ($imageName !== '' && is_file($imagePath)) { ?>

                                <img
                                    src="images/<?php echo rawurlencode($imageName); ?>"
                                    alt="<?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                >

                            <?php } ?>

                            <h4 class="mt-3">
                                <?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?>
                            </h4>

                            <p>
                                <?php echo htmlspecialchars($article['summary'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <a
                                href="article.php?id=<?php echo (int) $article['id']; ?>"
                                class="btn btn-primary"
                            >
                                Read More
                            </a>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p>No articles found in this category.</p>

            <?php } ?>

        </div>

    <?php } else { ?>

        <h2>Category not found</h2>

        <a href="index.php" class="btn btn-primary">
            Back to Home
        </a>

    <?php } ?>

</div>

<?php include 'includes/footer.php'; ?>
