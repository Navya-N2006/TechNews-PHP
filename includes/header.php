
<?php
if (!isset($pageTitle)) {
    $pageTitle = "TechNews";
}

$currentPage = basename($_SERVER['PHP_SELF']);
$categoryId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $pageTitle; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/TechNews/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/TechNews/index.php">
            TechNews
        </a>

        <button class="navbar-toggler" type="button"
        data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>"
                    href="/TechNews/index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'category.php' && $categoryId == 1) ? 'active' : ''; ?>"
                    href="/TechNews/category.php?id=1">Tech</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'category.php' && $categoryId == 2) ? 'active' : ''; ?>"
                    href="/TechNews/category.php?id=2">Gadgets</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($currentPage == 'category.php' && $categoryId == 3) ? 'active' : ''; ?>"
                    href="/TechNews/category.php?id=3">AI</a>
                </li>

            </ul>

            <form class="d-flex me-3" action="/TechNews/search.php" method="GET">
                <input class="form-control me-2" type="search"
                name="q" placeholder="Search news">

                <button class="btn btn-outline-light" type="submit">
                    Search
                </button>
            </form>

            <a href="/TechNews/login.php" class="btn btn-primary">
                Login
            </a>

        </div>
    </div>
</nav>
