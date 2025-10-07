<?php snippet('layout', slots: true) ?>
<article class="prose">
  <h1><?= $page->title() ?></h1>
  <div class="content">
    <?= $page->text()->kirbytext() ?>
  </div>

  <?php if ($page->hasChildren()): ?>
    <hr>
    <section class="children">
      <h2>Secciones</h2>
      <ul>
        <?php foreach ($page->children()->listed() as $child): ?>
          <li><a href="<?= $child->url() ?>"><?= $child->title() ?></a></li>
        <?php endforeach ?>
      </ul>
    </section>
  <?php endif ?>
</article>
<?php endsnippet() ?>