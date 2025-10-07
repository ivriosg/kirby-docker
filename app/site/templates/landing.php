<?php snippet('layout', slots: true) ?>
<section class="hero">
  <h1><?= $page->headline()->or($page->title()) ?></h1>
  <p><?= $page->subhead()->kt() ?></p>
  <?php if ($page->ctaText()->isNotEmpty() && $page->ctaLink()->isNotEmpty()): ?>
    <p><a class="btn" href="<?= $page->ctaLink() ?>"><?= $page->ctaText() ?></a></p>
  <?php endif ?>
</section>

<?php if ($page->features()->isNotEmpty()): ?>
  <section class="features">
    <?php foreach ($page->features()->toStructure() as $feature): ?>
      <article class="card">
        <h3><?= $feature->title() ?></h3>
        <p><?= $feature->text()->kt() ?></p>
      </article>
    <?php endforeach ?>
  </section>
<?php endif ?>

<?php if ($page->footerText()->isNotEmpty()): ?>
  <section class="closing">
    <?= $page->footerText()->kt() ?>
  </section>
<?php endif ?>
<?php endsnippet() ?>