<?php
require_once __DIR__ . '/../app/session.php';
startShopSession();
$categories = require __DIR__ . '/../data/categories.php';
$currentPage = 'categories';
$pageTitle = 'Gaming peripheral categories';
$pageStylesheet = 'p-hub';
$hero = [
    'title' => ['Gaming gear', 'by category'],
    'intro' => 'Find a controller for the couch, a handheld for the road or the next upgrade for your desk.',
    'links' => [
        ['href' => '#liikkeet', 'label' => 'Browse gear'],
        ['href' => '#kriteerit', 'label' => 'Choosing gear'],
    ],
];
$tagStyles = ['', ' hc-tag--peach hc-tag--r', ' hc-tag--cream hc-tag--l2', ' hc-tag--r2', ' hc-tag--peach', ' hc-tag--cream hc-tag--r'];
$criteria = [
    ['split', 'Platform', 'Start with the system you play on. A controller that fits your hands still needs support from both your console or PC and the game you want to play.'],
    ['repeat', 'Connection', 'Check the ports on your device. A wired mouse needs a free USB port, while a headset may use a headphone jack or its own USB adapter.'],
    ['move', 'Fit and reach', 'Think about the controls you use together. Your thumb should reach the buttons on a gamepad, and your fingers should reach the side buttons on a mouse without shifting your grip.'],
    ['boxes', 'Available space', 'Measure the part of your desk you can actually use. Include space for a mouse sweep, a cable bend or a microphone stand before choosing an accessory.'],
];
require __DIR__ . '/partials/header.php';
?>
<main id="sisalto">
  <?php require __DIR__ . '/partials/inner-hero.php'; ?>

  <section class="hc-sec hc-sec--alt" id="liikkeet">
    <div class="hc-wrap">
      <h2 class="hc-vh">Shop gaming peripherals by category</h2>
      <ul class="hc-strips hc-strips--categories">
        <?php $index = 0; foreach ($categories as $key => $category): ?>
          <li class="hc-strips__i">
            <a class="hc-strips__a" href="/catalog.php?category=<?= h($key) ?>" style="--sbg:url('/assets/images/categories/<?= h($key) ?>.webp')">
              <span class="hc-tag hc-strips__tag<?= $tagStyles[$index++ % count($tagStyles)] ?>"><?= h($category['tag']) ?></span>
              <span class="hc-strips__n"><?= h($category['name']) ?></span>
              <span class="hc-strips__more">
                <span class="hc-lead"><?= h($category['description']) ?></span>
                <span class="hc-strips__go">Shop category <i class="hc-icm" style="--ic:url('/assets/icons/arrow-right.svg')" aria-hidden="true"></i></span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="hc-sec hc-sec--alt" id="kriteerit">
    <div class="hc-wrap">
      <div class="hc-spread hc-plate hc-spread--center">
        <div class="hc-spread__h">
          <h2 class="hc-h2">How to choose gaming peripherals</h2>
          <p class="hc-lead hc-soft">Before comparing models, check what works with your system, your hands and your space.</p>
        </div>
        <ul class="hc-kri hc-spread__l">
          <?php foreach ($criteria as [$icon, $label, $description]): ?>
            <li>
              <span class="hc-ibox hc-kri__ic"><i class="hc-icm hc-icm--lg" style="--ic:url('/assets/icons/<?= h($icon) ?>.svg')" aria-hidden="true"></i></span>
              <span class="hc-kri__k"><?= h($label) ?></span>
              <span class="hc-p"><?= h($description) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <section class="hc-paper" id="kategoriat">
    <div class="hc-wrap">
      <div class="hc-head hc-head--l hc-tehty__head">
        <h2 class="hc-h2">What to look for in each category</h2>
        <p class="hc-lead hc-soft">A comfortable gamepad and a well-sized mouse mat solve different problems. Start with the part of your setup you want to improve.</p>
      </div>
      <ul class="hc-tiles">
        <?php foreach ($categories as $key => $category): ?>
          <li class="hc-tile hc-tile--hv">
            <a class="hc-tile__a" href="/catalog.php?category=<?= h($key) ?>">
              <span class="hc-ibox hc-tile__ib"><i class="hc-icm hc-icm--lg" style="--ic:url('/assets/icons/<?= h($category['icon']) ?>.svg')" aria-hidden="true"></i></span>
              <h3 class="hc-h3"><?= h($category['name']) ?></h3>
              <p class="hc-sm hc-soft"><?= h($category['guide']) ?></p>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
