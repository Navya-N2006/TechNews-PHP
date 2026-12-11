
<?php
include 'includes/db.php';

$pageTitle = "TechNews - Latest Technology News";

$stmt = $pdo->prepare(
    "SELECT articles.*, categories.name AS category_name
     FROM articles
     LEFT JOIN categories
     ON articles.category_id = categories.id
     WHERE articles.publish_status = 'Published'
     ORDER BY articles.created_at DESC"
);

$stmt->execute();
$articles = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container mt-4 mb-5">

    <div class="text-center mb-4">
        <h1>Welcome to TechNews</h1>
        <p class="text-muted">
            Your source for the latest technology news and updates.
        </p>
    </div>

    <div class="row align-items-stretch">

        <?php if (!empty($articles)) { ?>

            <?php foreach ($articles as $article) { ?>

                <div class="col-md-4 mb-4 d-flex">

                    <div class="home-card w-100">

                        <?php
                        $imageName = basename($article['image'] ?? '');
                        $imagePath = __DIR__ . '/images/' . $imageName;
                        ?>

                        <?php if ($imageName !== '' && is_file($imagePath)) { ?>

                            <img
                                src="images/<?php echo rawurlencode($imageName); ?>"
                                alt="<?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                class="home-card-image"
                            >

                        <?php } ?>

                        <h4 class="home-card-title">
                            <?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?>
                        </h4>

                        <p class="home-card-category">
                            <?php echo htmlspecialchars($article['category_name'] ?? 'General', ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <p class="home-card-summary">
                            <?php echo htmlspecialchars($article['summary'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <a
                            href="article.php?id=<?php echo (int)$article['id']; ?>"
                            class="btn btn-primary mt-auto"
                        >
                            Read More
                        </a>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p class="text-center">
                No published articles available.
            </p>

        <?php } ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>
