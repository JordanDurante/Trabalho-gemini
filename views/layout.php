<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Projeto Web' ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <button id="theme-toggle" title="Alternar tema">
        <span id="theme-icon">🌙</span>
    </button>

    <div class="container">
        <?= $content ?>
    </div>

    <script src="js/theme.js"></script>
</body>
</html>
