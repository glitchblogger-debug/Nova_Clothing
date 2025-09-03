<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'NOVA') ?></title>
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Base Styles -->
    <link rel="stylesheet" href="/nova-app/public/assets/css/styles.css">
    <link rel="stylesheet" href="/nova-app/public/assets/css/navbar.css">
    
    <!-- Page-specific CSS -->
    <link rel="stylesheet" href="/nova-app/public/assets/css/home.css">
    <link rel="stylesheet" href="/nova-app/public/assets/css/auth.css">
    <?php
    // Dynamic page-specific CSS
    $current_page = basename($_SERVER['REQUEST_URI']);
    $current_page = explode('?', $current_page)[0]; // Remove query parameters
    if ($current_page === '' || $current_page === 'index.php') {
        $current_page = 'home';
    }
    if (file_exists(__DIR__ . "/../../public/assets/css/{$current_page}.css")) {
        echo "<link rel=\"stylesheet\" href=\"/nova-app/public/assets/css/{$current_page}.css\">";
    }
    ?>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <?php require __DIR__ . '/../partials/navbar.php'; ?>
    <?= $content ?>
    <script src="/assets/js/app.js"></script>
</body>
</html>

