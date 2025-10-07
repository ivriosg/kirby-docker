<?php snippet('layout', slots: true) ?>
<h1><?= $page->title() ?></h1>
<ul class="posts">
  <?php foreach ($page->children()->listed()->sortBy('date', 'desc') as $post): ?>
    <li>
      <a href="<?= $post->url() ?>"><?= $post->title() ?></a>
      <small><?= $post->date()->toDate('d M Y') ?></small>
    </li>
  <?php endforeach ?>
</ul>
<?php endsnippet() ?>