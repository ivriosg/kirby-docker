<?php snippet('layout', slots: true) ?>
<article class="post">
  <h1><?= $page->title() ?></h1>
  <p><small><?= $page->date()->toDate('d M Y') ?></small></p>
  <div><?= $page->text()->kirbytext() ?></div>
</article>
<?php endsnippet() ?>