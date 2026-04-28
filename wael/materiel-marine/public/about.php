<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require __DIR__ . '/partials/header.php';
?>

<div class="container">
  <section class="card panel">
    <h2>About Matériel Marine</h2>
    <p class="muted">
      Matériel Marine is a specialty retailer focused on dependable marine equipment—especially the items that keep you safe,
      help you navigate with confidence, and keep your vessel running reliably season after season.
    </p>

    <div class="grid" style="margin-top:12px">
      <div class="col-6">
        <div class="card panel">
          <h3 style="margin-top:0">What we stand for</h3>
          <ul class="muted">
            <li>Practical gear chosen for real-world boating</li>
            <li>Clear descriptions so you buy the right fit</li>
            <li>Stock you can trust before you sail</li>
            <li>Support that understands marine priorities</li>
          </ul>
        </div>
      </div>
      <div class="col-6">
        <div class="card panel">
          <h3 style="margin-top:0">How we help</h3>
          <ul class="muted">
            <li>Guidance on compatibility and sizing</li>
            <li>Recommendations for seasonal maintenance</li>
            <li>Order updates you can act on quickly</li>
            <li>A shopping experience that stays out of your way</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>

