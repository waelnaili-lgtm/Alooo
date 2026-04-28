<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/csrf.php';

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify_or_abort();
  flash_set('success', 'Thanks — your message was received. Our team will reply as soon as possible.');
  redirect(base_url('contact.php?sent=1'));
}
if (isset($_GET['sent']) && $_GET['sent'] === '1') $sent = true;

require __DIR__ . '/partials/header.php';
?>

<div class="container">
  <section class="card panel">
    <div class="grid">
      <div class="col-6">
        <h2>Contact</h2>
        <p class="muted">Questions about products, stock, or orders? Send us a message.</p>

        <form method="post" action="<?= e(base_url('contact.php')) ?>" data-validate>
          <?= csrf_field() ?>
          <label>
            Name
            <input type="text" name="name" data-required>
          </label>
          <label>
            Email
            <input type="email" name="email" data-required>
          </label>
          <label>
            Message
            <textarea name="message" data-required placeholder="How can we help?"></textarea>
          </label>
          <button class="btn btn-primary" type="submit">Send</button>
          <div class="help">For urgent dockside issues, call during store hours.</div>
        </form>
      </div>
      <div class="col-6">
        <h2>Store info</h2>
        <div class="card panel">
          <div><strong>Matériel Marine</strong></div>
          <div class="muted">Marine equipment and supplies</div>
          <div style="height:10px"></div>
          <div class="muted">Hours: Mon–Sat 09:00–18:00</div>
          <div class="muted">Phone: +000 000 000</div>
          <div class="muted">Email: contact@materielmarine.local</div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>

