<?php
$models = [$id => $product] + array_filter($products, static fn ($item) => $item['category_id'] === $categoryKey);
$rows = [
    'weight' => ['Weight', 'Approximate assembled weight.', ' g'],
    'buttons' => ['Programmable buttons', 'Controls that can be reassigned.', ''],
    'driver' => ['Driver diameter', 'Size of the speaker in each ear cup.', ' mm'],
    'price' => ['Price', 'Store price in US dollars.', ''],
];
?>
<section class="hc-specs" id="arviointi" aria-labelledby="specs-title">
  <h2 class="hc-h2" id="specs-title"><?= count($models) > 1 ? 'Compare models' : 'Technical details' ?></h2>
  <p class="hc-p hc-soft">Each bar is scaled to the highest listed value in its row.</p>
  <div class="hc-specs__frame">
    <span class="hc-specs__glow" aria-hidden="true"></span>
    <div class="hc-specs__scroll" tabindex="0" role="region" aria-labelledby="specs-title">
      <table class="hc-matrix" aria-labelledby="specs-title">
        <caption class="hc-vh">Model specifications</caption>
        <thead><tr>
          <th class="hc-matrix__g hc-matrix__corner" scope="col">Characteristic</th>
          <?php foreach ($models as $modelId => $model): ?>
            <th class="hc-matrix__g" scope="col">
              <?php if ($modelId === $id): ?><?= h($model['name']) ?><?php else: ?><a href="/product.php?id=<?= h($modelId) ?>"><?= h($model['name']) ?></a><?php endif; ?>
            </th>
          <?php endforeach; ?>
        </tr></thead>
        <tbody>
          <tr><th class="hc-matrix__row" scope="row"><span class="hc-matrix__ax">Finish</span></th>
            <?php foreach ($models as $model): ?><td class="hc-matrix__c"><?= h($model['color']) ?></td><?php endforeach; ?>
          </tr>
          <tr><th class="hc-matrix__row" scope="row"><span class="hc-matrix__ax">Features</span></th>
            <?php foreach ($models as $model): ?><td class="hc-matrix__c"><?= h(implode(' · ', $model['features'] ?? [$model['description']])) ?></td><?php endforeach; ?>
          </tr>
          <?php foreach ($rows as $key => [$label, $definition, $unit]):
              $values = array_map(static fn ($model) => $key === 'price' ? $model['price'] : ($model['measurements'][$key] ?? null), $models);
              $maximum = max($values);
              if (!$maximum) continue;
          ?>
            <tr<?= $key === 'price' ? ' class="hc-matrix__sum"' : '' ?>>
              <th class="hc-matrix__row" scope="row"><span class="hc-matrix__ax"><?= h($label) ?></span><span class="hc-matrix__def"><?= h($definition) ?></span></th>
              <?php foreach ($values as $value): ?>
                <td class="hc-matrix__c">
                  <?php if ($value === null): ?>Not listed<?php else: ?>
                    <span class="hc-matrix__reading">
                      <span class="hc-meter" aria-hidden="true"><?php for ($i = 1; $i <= 6; $i++): ?><i<?= $i <= round(6 * $value / $maximum) ? ' class="is-on"' : '' ?>></i><?php endfor; ?></span>
                      <?= $key === 'price' ? price($value) : h($value . $unit) ?>
                    </span>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
