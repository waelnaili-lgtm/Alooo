<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';

$featured = db_query_all('SELECT id, name, description, price, stock, category, image FROM products ORDER BY created_at DESC LIMIT 6');
$cats = db_query_all('SELECT name FROM categories ORDER BY name ASC');

require __DIR__ . '/partials/header.php';
?>

<div class="container hero anchor" id="home">
  <section class="card">
    <div class="eyebrow">Marine supply</div>
    <h1>Equip your boat with confidence.</h1>
    <p>
      Matériel Marine is a curated marine equipment shop focused on safety, navigation, fishing, and maintenance essentials.
      Clear pricing, live stock, and a checkout flow designed for quick decisions at the dock.
    </p>
    <div class="icon-row" aria-label="Highlights">
      <div class="icon-pill">
        <img src="<?= e(base_url('assets/images/boat.svg')) ?>" alt="Boat">
        <div>
          <div><strong>Quality gear</strong></div>
          <div class="muted">Built for sea conditions</div>
        </div>
      </div>
      <div class="icon-pill">
        <img src="<?= e(base_url('assets/images/compass.svg')) ?>" alt="Compass">
        <div>
          <div><strong>Navigation</strong></div>
          <div class="muted">Find your heading</div>
        </div>
      </div>
      <div class="icon-pill">
        <img src="<?= e(base_url('assets/images/lifebuoy.svg')) ?>" alt="Lifebuoy">
        <div>
          <div><strong>Safety first</strong></div>
          <div class="muted">Offshore essentials</div>
        </div>
      </div>
    </div>
    <div class="cta-row">
      <a class="btn btn-primary" href="#products">Browse products</a>
      <a class="btn" href="#contact">Contact us</a>
      <a class="btn" href="#about">About</a>
    </div>
  </section>

  <aside class="card panel">
    <h2>Popular categories</h2>
    <div class="filters">
      <a class="pill" href="<?= e(base_url('products.php?category=Safety')) ?>">Safety</a>
      <a class="pill" href="<?= e(base_url('products.php?category=Navigation')) ?>">Navigation</a>
      <a class="pill" href="<?= e(base_url('products.php?category=Fishing')) ?>">Fishing</a>
      <a class="pill" href="<?= e(base_url('products.php?category=Maintenance')) ?>">Maintenance</a>
    </div>
    <div class="muted">Your cart saves automatically while you shop—pick up where you left off anytime.</div>
  </aside>
</div>

<div class="container anchor" id="products" style="margin-top:18px">
  <section class="card panel">
    <div class="grid">
      <div class="col-8">
        <h2>Products</h2>
        <div class="muted">Add items to cart and checkout (login required for checkout).</div>
      </div>
      <div class="col-4 actions" style="justify-content:flex-end">
        <a class="btn" href="<?= e(base_url('products.php')) ?>">Open full catalog</a>
        <a class="btn btn-primary" href="<?= e(base_url('cart.php')) ?>">Go to cart</a>
      </div>
    </div>
    <div class="products">
      <?php foreach ($featured as $p): ?>
        <article class="card product-card">
          <a class="product-img" href="<?= e(base_url('product.php?id=' . (int)$p['id'])) ?>">
            <?php $img = product_image((string)($p['image'] ?? ''), (string)($p['category'] ?? ''), (int)($p['id'] ?? 0)); ?>
            <img src="<?= e(base_url($img)) ?>" alt="<?= e((string)$p['name']) ?>">
          </a>
          <div>
            <h3 class="product-title">
              <a href="<?= e(base_url('product.php?id=' . (int)$p['id'])) ?>"><?= e((string)$p['name']) ?></a>
            </h3>
            <div class="kv">
              <span>Category: <strong><?= e((string)$p['category']) ?></strong></span>
              <span>Stock: <strong><?= (int)$p['stock'] ?></strong></span>
            </div>
          </div>
          <div class="product-meta">
            <div class="price">$<?= number_format((float)$p['price'], 2) ?></div>
            <button
              class="btn btn-sm btn-primary"
              type="button"
              data-add-to-cart
              data-product-id="<?= (int)$p['id'] ?>"
              data-product-name="<?= e((string)$p['name']) ?>"
              data-product-price="<?= e((string)$p['price']) ?>"
              data-product-image="<?= e(base_url($img)) ?>"
            >Add</button>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<div class="container anchor" id="categories" style="margin-top:18px">
  <section class="card panel">
    <h2>Categories</h2>
    <div class="muted">Quick filters for your equipment type.</div>
    <div class="filters" style="margin-top:12px">
      <?php foreach ($cats as $c): $name = (string)$c['name']; ?>
        <a class="pill" href="<?= e(base_url('products.php?category=' . urlencode($name))) ?>"><?= e($name) ?></a>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<div class="container anchor" id="about" style="margin-top:18px">
  <section class="card panel">
    <h2>About</h2>
    <div class="split" style="margin-top:10px">
      <div class="card panel">
        <h3 style="margin-top:0">Built for boaters</h3>
        <div class="muted">
          We stock dependable gear for weekend cruising and offshore passages alike—prioritizing safety, reliability, and easy upkeep.
        </div>
      </div>
      <div class="card panel">
        <h3 style="margin-top:0">Why shop with us</h3>
        <ul class="muted" style="margin:0; padding-left:18px">
          <li>Hand-picked products with clear descriptions</li>
          <li>Simple cart and secure account checkout</li>
          <li>Transparent stock levels</li>
          <li>Responsive support during business hours</li>
        </ul>
      </div>
    </div>
  </section>
</div>

<div class="container anchor" id="account" style="margin-top:18px">
  <section class="card panel">
    <h2>Account</h2>
    <div class="grid" style="margin-top:10px">
      <div class="col-6">
        <div class="card panel">
          <h3 style="margin-top:0">Login</h3>
          <div class="muted">Access checkout and (if admin) the dashboard.</div>
          <div class="actions" style="margin-top:12px">
            <a class="btn btn-primary" href="<?= e(base_url('login.php')) ?>">Go to login</a>
            <a class="btn" href="<?= e(base_url('register.php')) ?>">Create account</a>
          </div>
        </div>
      </div>
      <div class="col-6">
        <div class="card panel">
          <h3 style="margin-top:0">Admin</h3>
          <div class="muted">Store staff can sign in to manage inventory, orders, and customer accounts.</div>
          <div class="actions" style="margin-top:12px">
            <a class="btn" href="<?= e(base_url('admin/index.php')) ?>">Open admin dashboard</a>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<div class="container anchor" id="contact" style="margin-top:18px">
  <section class="card panel">
    <h2>Contact</h2>
    <div class="muted">Tell us what you need—parts, sizing, compatibility, or a restock timeline.</div>
    <div class="split" style="margin-top:10px">
      <div class="card panel">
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
        </form>
      </div>
      <div class="card panel">
        <h3 style="margin-top:0">Store info</h3>
        <div class="muted">Hours: Mon–Sat 09:00–18:00</div>
        <div class="muted">Email: contact@materielmarine.local</div>
        <div class="muted">Phone: +000 000 000</div>
        <div style="height:10px"></div>
        <a class="btn" href="<?= e(base_url('contact.php')) ?>">Open contact page</a>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>

