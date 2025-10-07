<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title><?= $page->title() ?> – <?= $site->title()->or('Curso Web') ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= $site->description()->or('Plantilla base para clase de desarrollo web con PHP y MySQL') ?>">

  <!-- 🎨 Estilos generales -->
  <link rel="stylesheet" href="/css/style.css">

  <!-- 💡 Highlight.js (sintaxis de código) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github-dark.min.css">
</head>

<body>
  <header class="site-header">
    <nav class="nav">
      <a class="brand" href="<?= $site->url() ?>"><?= $site->title()->or('Curso Web') ?></a>
      <?php if ($site->children()->listed()->isNotEmpty()): ?>
        <ul class="menu">
          <?php foreach ($site->children()->listed() as $item): ?>
            <li><a class="<?= e($item->isActive(), 'active') ?>" href="<?= $item->url() ?>"><?= $item->title() ?></a></li>
          <?php endforeach ?>
        </ul>
      <?php endif ?>
    </nav>
  </header>

  <main class="site-main container">
    <?= $slots->default() ?>
  </main>

  <footer class="site-footer container">
    <small>© <?= date('Y') ?> <?= $site->title()->or('Curso Web') ?> · Plantilla educativa PHP + MySQL</small>
  </footer>

  <!-- 📘 Scripts -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
  <script>
    hljs.highlightAll();
  </script>
  <script src="/js/main.js" defer></script>
</body>

</html>