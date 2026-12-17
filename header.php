<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore a student-made catalog of Apple products.">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/webp" href="assets/apple%20logo.webp">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="Apple Store catalog home">
            <span>Apple</span>
        </a>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="#catalog">Store</a>
            <a href="#mac">Mac</a>
            <a href="#ipad">iPad</a>
            <a href="#iphone">iPhone</a>
            <a href="#watch">Watch</a>
        </nav>
        <a class="header-link" href="#catalog">Explore <span aria-hidden="true">↗</span></a>
    </header>
