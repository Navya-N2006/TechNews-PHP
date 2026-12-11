
<?php
include 'includes/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare(
    "SELECT articles.*, categories.name AS category_name
     FROM articles
     LEFT JOIN categories
     ON articles.category_id = categories.id
     WHERE articles.id = :id
     AND articles.publish_status = 'Published'
     LIMIT 1"
);

$stmt->execute(['id' => $id]);
$article = $stmt->fetch();

$pageTitle = $article
    ? $article['title'] . " - TechNews"
    : "Article Not Found - TechNews";

include 'includes/header.php';
?>

<div class="container mt-4 mb-5">

    <?php if ($article) { ?>

        <div class="row justify-content-center">

            <div class="col-lg-10">

                <h1 class="mb-3">
                    <?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?>
                </h1>

                <div class="text-muted mb-4">
                    <span>
                        Category:
                        <?php echo htmlspecialchars($article['category_name'] ?? 'General', ENT_QUOTES, 'UTF-8'); ?>
                    </span>

                    <span class="mx-2">|</span>

                    <span>
                        Author:
                        <?php echo htmlspecialchars($article['author'] ?? 'Unknown', ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>

                <?php
                $imageName = basename($article['image'] ?? '');
                $imagePath = __DIR__ . '/images/' . $imageName;
                ?>

                <?php if ($imageName !== '' && is_file($imagePath)) { ?>

                    <div class="text-center mb-4">
                        <img
                            src="images/<?php echo rawurlencode($imageName); ?>"
                            alt="<?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?>"
                            style="width:100%; height:auto; max-height:500px; object-fit:contain; border-radius:12px;"
                        >
                    </div>

                <?php } ?>

                <p class="text-muted">
                    Published:
                    <?php echo htmlspecialchars($article['created_at'], ENT_QUOTES, 'UTF-8'); ?>
                </p>

                <hr>

                <h4 class="mb-3">
                    <?php echo htmlspecialchars($article['summary'], ENT_QUOTES, 'UTF-8'); ?>
                </h4>

                <div class="article-content mt-4"
                     style="font-size:17px; line-height:1.9; white-space:normal;">

                    <?php
                    echo nl2br(
                        htmlspecialchars(
                            $article['content'],
                            ENT_QUOTES,
                            'UTF-8'
                        )
                    );
                    ?>

                </div>

                <hr class="my-4">

                <a href="index.php" class="btn btn-primary">
                    ← Back to Home
                </a>

            </div>

        </div>

    <?php } else { ?>

        <div class="text-center mt-5">

            <h2>Article Not Found</h2>

            <p>This article does not exist or has not been published.</p>

            <a href="index.php" class="btn btn-primary">
                Back to Home
            </a>

        </div>

    <?php } ?>

</div>

<?php include 'includes/footer.php'; ?>
