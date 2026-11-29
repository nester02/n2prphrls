<section class="hc-hero hc-hero--in" id="alku">
  <div class="hc-wrap hc-hero__in">
    <h1 class="hc-h1 hc-hero__h1"><?= h($hero['title'][0]) ?><br><?= h($hero['title'][1]) ?></h1>
    <p class="hc-hero__h2"><?= h($hero['intro']) ?></p>
    <div class="hc-hero__tags">
      <?php foreach ($hero['links'] as $index => $link): ?>
        <span class="hc-drift<?= $index === 1 ? ' hc-drift--2' : '' ?>">
          <a class="hc-tag<?= $index === 1 ? ' hc-tag--peach hc-tag--r' : '' ?>" href="<?= h($link['href']) ?>"><?= h($link['label']) ?></a>
        </span>
      <?php endforeach; ?>
    </div>
  </div>
</section>
