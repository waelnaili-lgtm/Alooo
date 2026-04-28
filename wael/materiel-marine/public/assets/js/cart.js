(() => {
  const STORAGE_KEY = 'mm_cart_v1';

  function loadCart() {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      const parsed = raw ? JSON.parse(raw) : { items: [] };
      if (!parsed || !Array.isArray(parsed.items)) return { items: [] };
      return parsed;
    } catch {
      return { items: [] };
    }
  }

  function saveCart(cart) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
    updateBadges();
  }

  function countItems(cart) {
    return cart.items.reduce((sum, it) => sum + (Number(it.quantity) || 0), 0);
  }

  function updateBadges() {
    const cart = loadCart();
    const count = countItems(cart);
    document.querySelectorAll('[data-cart-count]').forEach((el) => {
      el.textContent = String(count);
    });
  }

  function addItem(item) {
    const cart = loadCart();
    const idx = cart.items.findIndex((x) => String(x.product_id) === String(item.product_id));
    if (idx >= 0) {
      cart.items[idx].quantity += item.quantity;
    } else {
      cart.items.push(item);
    }
    saveCart(cart);
  }

  function removeItem(productId) {
    const cart = loadCart();
    cart.items = cart.items.filter((x) => String(x.product_id) !== String(productId));
    saveCart(cart);
  }

  function setQuantity(productId, qty) {
    const cart = loadCart();
    for (const it of cart.items) {
      if (String(it.product_id) === String(productId)) {
        it.quantity = Math.max(1, Math.min(99, Number(qty) || 1));
      }
    }
    saveCart(cart);
  }

  function clearCart() {
    saveCart({ items: [] });
  }

  // Wire buttons
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-add-to-cart],[data-remove-from-cart],[data-clear-cart]');
    if (!btn) return;

    if (btn.matches('[data-add-to-cart]')) {
      const productId = btn.getAttribute('data-product-id');
      const name = btn.getAttribute('data-product-name') || '';
      const price = Number(btn.getAttribute('data-product-price') || '0');
      const image = btn.getAttribute('data-product-image') || '';
      const qtyEl = document.querySelector('[data-qty]'); // optional on product page
      const qty = qtyEl ? Number(qtyEl.value || '1') : 1;
      addItem({ product_id: Number(productId), name, price, image, quantity: Math.max(1, Math.min(99, qty)) });
      alert('Added to cart.');
    }

    if (btn.matches('[data-remove-from-cart]')) {
      removeItem(btn.getAttribute('data-product-id'));
      document.dispatchEvent(new CustomEvent('mm:cart-changed'));
    }

    if (btn.matches('[data-clear-cart]')) {
      clearCart();
      document.dispatchEvent(new CustomEvent('mm:cart-changed'));
    }
  });

  document.addEventListener('change', (e) => {
    const el = e.target;
    if (!(el instanceof HTMLInputElement)) return;
    if (!el.matches('[data-cart-qty]')) return;
    setQuantity(el.getAttribute('data-product-id'), el.value);
    document.dispatchEvent(new CustomEvent('mm:cart-changed'));
  });

  // Expose minimal API for checkout page
  window.MM_CART = {
    loadCart,
    clearCart,
  };

  document.addEventListener('DOMContentLoaded', updateBadges);
})();

