<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/csrf.php';

$ordered = isset($_GET['ordered']) && $_GET['ordered'] === '1';

require __DIR__ . '/partials/header.php';
?>

<div class="container">
  <section class="card panel">
    <div class="grid">
      <div class="col-8">
        <h2>Your cart</h2>
        <div class="muted">Your cart is saved automatically while you shop—perfect for comparing gear before you commit.</div>
      </div>
      <div class="col-4" style="display:flex; justify-content:flex-end; align-items:flex-start">
        <button class="btn btn-danger" type="button" data-clear-cart>Clear cart</button>
      </div>
    </div>

    <div id="cart-root" style="margin-top:14px"></div>

    <hr style="border:0; border-top:1px solid rgba(255,255,255,.10); margin:16px 0">

    <?php if (auth_is_logged_in()): ?>
      <form method="post" action="<?= e(base_url('api/order_create.php')) ?>" id="checkout-form">
        <?= csrf_field() ?>
        <input type="hidden" name="cart_json" id="cart-json">
        <div class="actions">
          <button class="btn btn-primary" type="submit">Checkout</button>
          <div class="muted">Orders start as <strong>pending</strong>.</div>
        </div>
      </form>
    <?php else: ?>
      <div class="muted" style="margin-top:10px">
        Please <a href="<?= e(base_url('login.php')) ?>">log in</a> to checkout.
      </div>
    <?php endif; ?>
  </section>
</div>

<script>
  (function () {
    function money(n){ return '$' + Number(n||0).toFixed(2); }
    function render(){
      const cart = window.MM_CART?.loadCart?.() || {items:[]};
      const root = document.getElementById('cart-root');
      const items = cart.items || [];
      if (!items.length){
        root.innerHTML = '<div class="muted">Your cart is empty.</div>';
        return;
      }
      let total = 0;
      const rows = items.map(it => {
        const line = (Number(it.price)||0) * (Number(it.quantity)||0);
        total += line;
        return `
          <tr>
            <td><div style="display:flex; gap:10px; align-items:center">
              <img src="${it.image || ''}" alt="" style="width:56px;height:42px;object-fit:cover;border-radius:10px;border:1px solid rgba(255,255,255,.12)">
              <div>
                <div><strong>${(it.name||'')}</strong></div>
                <div class="muted">${money(it.price)}</div>
              </div>
            </div></td>
            <td style="width:140px">
              <input type="number" min="1" max="99" value="${it.quantity}" data-cart-qty data-product-id="${it.product_id}">
            </td>
            <td style="width:140px"><strong>${money(line)}</strong></td>
            <td style="width:120px">
              <button class="btn btn-sm btn-danger" type="button" data-remove-from-cart data-product-id="${it.product_id}">Remove</button>
            </td>
          </tr>
        `;
      }).join('');

      root.innerHTML = `
        <table>
          <thead>
            <tr>
              <th>Item</th>
              <th>Qty</th>
              <th>Total</th>
              <th></th>
            </tr>
          </thead>
          <tbody>${rows}</tbody>
          <tfoot>
            <tr>
              <td colspan="2" class="muted">Grand total</td>
              <td><strong>${money(total)}</strong></td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      `;

      const hidden = document.getElementById('cart-json');
      if (hidden) hidden.value = JSON.stringify(cart);
    }

    document.addEventListener('mm:cart-changed', render);
    document.addEventListener('DOMContentLoaded', () => {
      render();
      const form = document.getElementById('checkout-form');
      if (form) {
        form.addEventListener('submit', (e) => {
          const cart = window.MM_CART?.loadCart?.() || {items:[]};
          if (!cart.items || !cart.items.length) {
            e.preventDefault();
            alert('Your cart is empty.');
            return;
          }
          document.getElementById('cart-json').value = JSON.stringify(cart);
          setTimeout(() => window.MM_CART?.clearCart?.(), 50);
        });
      }
    });
  })();
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>

