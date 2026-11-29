<input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
<?php foreach ($fields as $key => $field): ?>
<?php if ($currentPage === 'catalog'): ?><div class="store-contact__field"><?php endif; ?>
<label for="<?= $key ?>"><span<?= $currentPage === 'catalog' ? ' class="hc-vh"' : '' ?>><?= h($field['label']) ?></span>
<?php if ($field['type'] === 'textarea'): ?>
<textarea id="<?= $key ?>" name="<?= $key ?>" rows="4" maxlength="2000" <?= $key !== 'comment' ? 'required' : '' ?>
<?php else: ?>
<input id="<?= $key ?>" name="<?= $key ?>" type="<?= $field['type'] ?>" autocomplete="<?= $field['auto'] ?>" value="<?= h($values[$key] ?? '') ?>" maxlength="250" required
<?php endif; ?>
<?php if ($currentPage === 'catalog'): ?> placeholder="<?= h($field['label']) ?>"<?php endif; ?>
<?= isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="error-' . $key . '"' : '' ?>><?php if ($field['type'] === 'textarea'): ?><?= h($values[$key] ?? '') ?></textarea><?php endif; ?>
</label>
<?php if ($currentPage === 'catalog'): ?>
<span class="store-contact__error" id="error-<?= $key ?>" aria-live="polite"><?= h($errors[$key] ?? '') ?></span>
</div>
<?php elseif (isset($errors[$key])): ?><span id="error-<?= $key ?>"><?= h($errors[$key]) ?></span><?php endif; ?>
<?php endforeach; ?>
