<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title><?= $page->title() ?> – <?= $site->title() ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="/css/style.css" rel="stylesheet">
</head>

<body>
  <header>
    <h1><?= $site->title() ?></h1>
  </header>

  <main>
    <h2><?= $page->title() ?></h2>
    <?= isset($page->text) ? $page->text()->kirbytext() : '' ?>
    <p>Este es contenido servido desde el back</p>
  </main>

  <script src="/js/main.js" defer></script>
</body>

</html>