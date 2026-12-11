
<?php
include 'includes/db.php';

$search = trim($_GET['q'] ?? '');
$pageTitle = "Search Results - TechNews";

include 'includes/header.php';
?>

<div class="container mt-4">

    <h2 class="mb-4">Search Results</h2>

    <form action="search.php" method="GET" class="mb-4">
        <div class="input-group">
            <input
                type="text"
                name="q"
                class="form-control"
                placeholder="Search news..."
                value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>"
            >
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>

    <?php if ($search !== '') { ?>

        <?php
        // Check whether the search matches a category
        $stmt = $pdo->prepare(
            "SELECT id FROM categories
             WHERE LOWER(name) = LOWER(:search)
             LIMIT 1"
        );

        $stmt->execute(['search' => $search]);
        $category = $stmt->fetch();

        if ($category) {

            // Show published articles from that category
            $stmt = $pdo->prepare(
                "SELECT * FROM articles
                 WHERE category_id = :category_id
                 AND publish_status = 'Published'
                 ORDER BY created_at DESC"
            );

            $stmt->execute([
                'category_id' => $category['id']
            ]);

        } else {

            // Search title, summary and content
            $keyword = '%' . $search . '%';

            $stmt = $pdo->prepare(
                "SELECT * FROM articles
                 WHERE publish_status = 'Published'
                 AND (
                     title LIKE :title
                     OR summary LIKE :summary
                     OR content LIKE :content
                 )
                 ORDER BY created_at DESC"
            );

            $stmt->execute([
                'title' => $keyword,
                'summary' => $keyword,
                'content' => $keyword
            ]);
        }

        $articles = $stmt->fetchAll();
        ?>

        <h5 class="mb-3">
            Results for:
            "<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>"
        </h5>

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
                                href="article.php?id=<?php echo (int)$article['id']; ?>"
                                class="btn btn-primary"
                            >
                                Read More
                            </a>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p>No matching articles found.</p>

            <?php } ?>

        </div>

    <?php } else { ?>

        <p>Please enter a keyword to search for news.</p>

    <?php } ?>

</div>

<?php include 'includes/footer.php'; ?>
