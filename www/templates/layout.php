<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $style ?>">
    <title><?= $title ?></title>
</head>
<body>
    <div class="wrapper">
        <header class="header container">
            <a href="/">
                <img src="/assets/images/logo.svg" alt="Logo">
            </a>
        </header>
        <div class="border"></div>
        <main class="main">
            <?= $content ?>
        </main>
        <footer class="footer container">
            <div class="footer_text">
                <p>© 2023 — 2412 «Галактический вестник»</p>
            </div>
        </footer>
    </div>
</body>
</html>