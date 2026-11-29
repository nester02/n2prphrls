<section id="contact" class="store-contact" aria-labelledby="contact-title">
  <div class="store-contact__head">
    <p class="hc-p">Questions about a peripheral?</p>
    <h2 class="hc-h2" id="contact-title">Contact<br>the store</h2>
    <p class="hc-p">Which model?</p>
  </div>
  <form method="post" action="/catalog.php#contact" class="store-contact__form">
    <figure class="store-contact__picture">
      <img src="/assets/images/contact-setup.webp" width="1000" height="1000" alt="" loading="lazy">
    </figure>
    <div class="store-contact__panel<?= $sent ? ' is-sent' : '' ?>">
      <div class="store-contact__fields" <?= $sent ? 'inert' : '' ?>>
      <img class="store-contact__logo" src="/assets/logos/logo-new.webp" width="480" height="160" alt="n2prphrls">
      <?php require __DIR__ . '/fields.php'; ?>
      <button class="hc-btn-k hc-btn-k--lg" type="submit"><span>Send message</span></button>
        <p class="store-contact__failure" role="alert"></p>
      </div>
      <div class="store-contact__thanks" aria-hidden="<?= $sent ? 'false' : 'true' ?>">
        <h3 class="hc-h2" tabindex="-1">Thanks for your message!</h3>
        <p class="hc-lead">Your message has been received.</p>
      </div>
    </div>
  </form>
</section>
