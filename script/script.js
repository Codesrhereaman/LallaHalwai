/* ═══════════════════════════════════════════════════════
   Lalla Halwai — Main Script
   ═══════════════════════════════════════════════════════ */

// ── State ─────────────────────────────────────────────────
let products        = [];
let cart            = [];
let appliedCoupon   = null;   // { code, discount, label }
let currentModalProduct = null;
let checkoutStep    = 1;      // 1=details, 2=payment, 3=success

/* ═══════════════════════════════════════════════════════
   PRODUCT RENDERING
   ═══════════════════════════════════════════════════════ */
function renderProducts(filtered) {
  const grid = document.getElementById('productsGrid');
  const data = filtered || products;
  grid.innerHTML = data.map(p => `
    <div class="product-card">
      <div class="product-img-wrap">
        <img src="${p.image}" alt="${p.name}" class="product-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
        <div class="emoji-img" style="display:none;">${p.emoji}</div>
        <div class="product-badges">
          ${p.badge === 'new'        ? '<span class="badge badge-new">NEW</span>'         : ''}
          ${p.badge === 'hot'        ? '<span class="badge badge-hot">🔥 HOT</span>'      : ''}
          ${p.badge === 'bestseller' ? '<span class="badge badge-hot">BESTSELLER</span>'  : ''}
          ${p.badge === 'premium'    ? '<span class="badge badge-off">PREMIUM</span>'     : ''}
          ${p.oldPrice ? '<span class="badge badge-off">'+Math.round((1-p.price/p.oldPrice)*100)+'% OFF</span>' : ''}
        </div>
        <button class="wishlist-btn" onclick="toggleWishlist(this)" title="Wishlist">🤍</button>
        <button class="quick-view-btn" onclick="openQuickView(${p.id})">Quick View</button>
      </div>
      <div class="product-info">
        <div class="product-cat">${p.cat}</div>
        <div class="product-name">${p.name}</div>
        <div class="product-weight">Per ${p.weight}</div>
        <div class="stars">${'★'.repeat(p.rating)}${'☆'.repeat(5-p.rating)}<span>(${p.reviews})</span></div>
        <div class="product-footer">
          <div class="price-wrap">
            ${p.oldPrice ? `<div class="price-old">₹${p.oldPrice}</div>` : ''}
            <div class="price-new">₹${p.price}</div>
          </div>
          <button class="add-cart-btn" id="cartBtn${p.id}" onclick="addToCart(${p.id})">+ Add</button>
        </div>
      </div>
    </div>
  `).join('');
}

function setFilter(btn, type) {
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  const map = {
    all:        () => products,
    bestseller: () => products.filter(p => p.badge === 'bestseller' || p.badge === 'hot'),
    new:        () => products.filter(p => p.badge === 'new'),
    premium:    () => products.filter(p => p.badge === 'premium'),
  };
  renderProducts((map[type] || map.all)());
}

function filterProducts(cat) {
  document.getElementById('products').scrollIntoView({ behavior: 'smooth' });
  setTimeout(() => {
    renderProducts(products.filter(p => p.cat === cat));
    showToast('Showing: ' + cat + ' sweets');
  }, 400);
}

/* ═══════════════════════════════════════════════════════
   CART
   ═══════════════════════════════════════════════════════ */
function addToCart(id) {
  // Check if user is logged in
  if (!window.isLoggedIn) {
    showToast('🔐 Please login to add items to cart');
    setTimeout(() => {
      window.location.href = window.loginUrl;
    }, 1500);
    return;
  }

  const p = products.find(x => x.id === id);
  if (!p) return;

  const existing = cart.find(x => x.id === id);
  if (existing) {
    existing.qty++;
    syncCartItem(p, existing.qty);
  } else {
    cart.push({ ...p, qty: 1 });
    saveCartItemToServer(p);
  }

  updateCartUI();
  showToast('✅ ' + p.name + ' added to cart!');
  const btn = document.getElementById('cartBtn' + id);
  if (btn) {
    btn.textContent = '✓ Added'; btn.classList.add('added');
    setTimeout(() => { btn.textContent = '+ Add'; btn.classList.remove('added'); }, 2000);
  }
}

function saveCartItemToServer(product) {
  fetch('php/cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'action=add&product=' + encodeURIComponent(JSON.stringify(product))
  });
}

function syncCartItem(product, qty) {
  fetch('php/cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `action=update&product_id=${product.id}&qty=${qty}`
  });
}

function loadCart() {
  fetch('php/cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'action=get'
  })
  .then(r => r.json())
  .then(data => { cart = data; updateCartUI(); });
}

function addToCartFestival(name, emoji, price) {
  const existing = cart.find(x => x.name === name);
  if (existing) { existing.qty++; }
  else { cart.push({ id: Date.now(), name, emoji, price, qty: 1 }); }
  updateCartUI();
  showToast('✅ ' + name + ' added to cart!');
}

function updateCartCount(delta, itemId) {
  const item = cart.find(x => x.id == itemId);
  if (!item) return;
  
  // Calculate new quantity
  const newQty = item.qty + delta;
  
  // Prevent quantity from going below 1
  if (newQty < 1) {
    // Remove item from cart
    cart = cart.filter(x => x.id != itemId);
    fetch('php/cart.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `action=update&product_id=${itemId}&qty=0`
    });
    showToast('❌ Item removed from cart');
  } else {
    // Update quantity
    item.qty = newQty;
    syncCartItem(item, item.qty);
  }
  
  // Recalculate coupon if applied
  if (appliedCoupon) revalidateCoupon();
  updateCartUI();
}

function revalidateCoupon() {
  const subtotal = cart.reduce((s, x) => s + x.price * x.qty, 0);
  if (subtotal === 0) { appliedCoupon = null; }
}

function updateCartUI() {
  const badge = document.getElementById('cartBadge');
  const total = cart.reduce((s, x) => s + (parseInt(x.qty) || 0), 0);
  badge.textContent = String(total);

  const cartItems  = document.getElementById('cartItems');
  const cartFooter = document.getElementById('cartFooter');

  if (cart.length === 0) {
    cartItems.innerHTML = `
      <div style="text-align:center;padding:48px 20px;color:var(--text-light);">
        <div style="font-size:3.5rem;margin-bottom:12px;">🛒</div>
        <p style="font-size:0.9rem;">Your cart is empty.<br>Add some sweets!</p>
      </div>`;
    cartFooter.style.display = 'none';
    return;
  }

  const subtotal = cart.reduce((s, x) => s + x.price * x.qty, 0);
  const discount = appliedCoupon ? appliedCoupon.discount : 0;
  const delivery = (subtotal - discount) >= 599 ? 0 : 40;
  const grandTotal = Math.max(0, subtotal - discount + delivery);

  cartItems.innerHTML = cart.map(item => `
    <div class="cart-item">
      <div class="cart-item-img">${item.emoji}</div>
      <div class="cart-item-info">
        <div class="cart-item-name">${item.name}</div>
        <div class="cart-item-price">₹${item.price} × ${item.qty} = <strong>₹${(item.price*item.qty).toFixed(0)}</strong></div>
      </div>
      <div class="cart-qty">
        <button class="qty-btn" onclick="updateCartCount(-1,${item.id})">−</button>
        <span class="qty-num">${item.qty}</span>
        <button class="qty-btn" onclick="updateCartCount(1,${item.id})">+</button>
      </div>
    </div>
  `).join('');

  document.getElementById('subtotalAmt').textContent  = '₹' + subtotal.toFixed(0);
  document.getElementById('discountRow').style.display = discount > 0 ? 'flex' : 'none';
  document.getElementById('discountAmt').textContent   = '-₹' + discount.toFixed(0);
  document.getElementById('deliveryAmt').textContent   = delivery === 0 ? 'FREE 🎉' : '₹' + delivery;
  document.getElementById('totalAmt').textContent      = '₹' + grandTotal.toFixed(0);
  cartFooter.style.display = 'block';
}

function openCart()  { document.getElementById('cartOverlay').classList.add('open'); document.getElementById('cartDrawer').classList.add('open'); }
function closeCart() { document.getElementById('cartOverlay').classList.remove('open'); document.getElementById('cartDrawer').classList.remove('open'); }

/* ═══════════════════════════════════════════════════════
   COUPON (cart drawer)
   ═══════════════════════════════════════════════════════ */
function applyCoupon() {
  const code     = document.getElementById('couponInput').value.trim().toUpperCase();
  const subtotal = cart.reduce((s, x) => s + x.price * x.qty, 0);
  if (!code) { showToast('⚠️ Enter a coupon code'); return; }

  fetch('php/coupon.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `code=${encodeURIComponent(code)}&subtotal=${subtotal}`
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      appliedCoupon = { code: data.code, discount: data.discount, label: data.label };
      showToast('✅ Coupon applied! ' + data.label);
      document.getElementById('couponInput').value = '';
      updateCartUI();
    } else {
      showToast('❌ ' + data.error);
    }
  });
}

/* ═══════════════════════════════════════════════════════
   CHECKOUT MODAL  ── Beautiful multi-step
   ═══════════════════════════════════════════════════════ */
function openCheckout() {
  // Check if user is logged in
  if (!window.isLoggedIn) {
    showToast('🔐 Please login to proceed with checkout');
    setTimeout(() => {
      window.location.href = window.loginUrl;
    }, 1500);
    return;
  }

  if (cart.length === 0) {
    showToast('❌ Your cart is empty');
    return;
  }

  closeCart();
  checkoutStep = 1;
  appliedCoupon = appliedCoupon; // preserve
  renderCheckout();
  document.getElementById('checkoutModal').style.display = 'flex';
  setTimeout(() => document.getElementById('checkoutBox').classList.add('is-open'), 10);
}

function closeCheckout() {
  document.getElementById('checkoutBox').classList.remove('is-open');
  setTimeout(() => { document.getElementById('checkoutModal').style.display = 'none'; }, 300);
}

function renderCheckout() {
  const subtotal   = cart.reduce((s, x) => s + x.price * x.qty, 0);
  const discount   = appliedCoupon ? appliedCoupon.discount : 0;
  const delivery   = (subtotal - discount) >= 599 ? 0 : 40;
  const grandTotal = Math.max(0, subtotal - discount + delivery);

  const box = document.getElementById('checkoutBox');

  if (checkoutStep === 1) {
    box.innerHTML = `
      <div class="co-header">
        <div class="co-logo">🪔 Lalla Halwai</div>
        <button class="co-close" onclick="closeCheckout()">✕</button>
      </div>
      <div class="co-progress">
        <div class="co-step co-active"><span>1</span> Details</div>
        <div class="co-divider"></div>
        <div class="co-step"><span>2</span> Payment</div>
        <div class="co-divider"></div>
        <div class="co-step"><span>3</span> Done</div>
      </div>
      <div class="co-body">
        <div class="co-left">
          <h3 class="co-section-title">Delivery Details</h3>
          <div class="co-form">
            <div class="co-field-row">
              <div class="co-field">
                <label>Full Name *</label>
                <input id="co_name" placeholder="Ramesh Sharma" autocomplete="name">
              </div>
              <div class="co-field">
                <label>Phone Number *</label>
                <input id="co_phone" placeholder="9876543210" maxlength="10" autocomplete="tel">
              </div>
            </div>
            <div class="co-field">
              <label>Email Address</label>
              <input id="co_email" type="email" placeholder="ramesh@gmail.com" autocomplete="email">
            </div>
            <div class="co-field">
              <label>Delivery Address *</label>
              <textarea id="co_address" rows="2" placeholder="House No., Street, Area…" autocomplete="street-address"></textarea>
            </div>
            <div class="co-field-row">
              <div class="co-field">
                <label>City</label>
                <input id="co_city" placeholder="Agra" autocomplete="city">
              </div>
              <div class="co-field">
                <label>PIN Code</label>
                <input id="co_pincode" placeholder="282001" maxlength="6" autocomplete="postal-code">
              </div>
            </div>
          </div>
          <div class="co-coupon-bar">
            <input id="co_coupon" placeholder="Coupon code (e.g. HOLI25)"
                   value="${appliedCoupon ? appliedCoupon.code : ''}">
            <button onclick="applyCheckoutCoupon()">Apply</button>
          </div>
          <div id="co_coupon_msg" class="co-coupon-msg" style="display:none;"></div>
        </div>
        <div class="co-right">
          <h3 class="co-section-title">Order Summary</h3>
          <div class="co-items">
            ${cart.map(i => `
              <div class="co-item">
                <span class="co-item-emoji">${i.emoji}</span>
                <span class="co-item-name">${i.name} <em>×${i.qty}</em></span>
                <span class="co-item-price">₹${(i.price*i.qty).toFixed(0)}</span>
              </div>`).join('')}
          </div>
          <div class="co-summary">
            <div class="co-sum-row"><span>Subtotal</span><span>₹${subtotal.toFixed(0)}</span></div>
            ${discount > 0 ? `<div class="co-sum-row co-sum-disc"><span>Discount (${appliedCoupon.label})</span><span>-₹${discount.toFixed(0)}</span></div>` : ''}
            <div class="co-sum-row"><span>Delivery</span><span>${delivery === 0 ? '<span class="co-free">FREE 🎉</span>' : '₹'+delivery}</span></div>
            <div class="co-sum-row co-sum-total"><span>Total</span><span>₹${grandTotal.toFixed(0)}</span></div>
          </div>
        </div>
      </div>
      <div class="co-footer">
        <div class="co-secure">🔒 Secure & Encrypted Checkout</div>
        <button class="co-btn-primary" onclick="goToPayment(${grandTotal})">Continue to Payment →</button>
      </div>
    `;
  }

  if (checkoutStep === 2) {
    const name    = document.getElementById('co_name')?.value    || window._co?.name    || '';
    const phone   = document.getElementById('co_phone')?.value   || window._co?.phone   || '';
    const email   = document.getElementById('co_email')?.value   || window._co?.email   || '';
    const address = document.getElementById('co_address')?.value || window._co?.address || '';
    const city    = document.getElementById('co_city')?.value    || window._co?.city    || '';
    const pincode = document.getElementById('co_pincode')?.value || window._co?.pincode || '';
    window._co = { name, phone, email, address, city, pincode };

    box.innerHTML = `
      <div class="co-header">
        <div class="co-logo">🪔 Lalla Halwai</div>
        <button class="co-close" onclick="closeCheckout()">✕</button>
      </div>
      <div class="co-progress">
        <div class="co-step co-done"><span>✓</span> Details</div>
        <div class="co-divider co-divider-done"></div>
        <div class="co-step co-active"><span>2</span> Payment</div>
        <div class="co-divider"></div>
        <div class="co-step"><span>3</span> Done</div>
      </div>
      <div class="co-body co-body-center">
        <div class="co-pay-summary">
          <div class="co-pay-amount">₹${grandTotal.toFixed(0)}</div>
          <div class="co-pay-label">Total Payable</div>
          <div class="co-pay-addr">📍 ${window._co.address}, ${window._co.city} ${window._co.pincode}</div>
        </div>
        <div class="co-pay-methods">
          <div class="co-pay-card co-pay-selected" id="payCard_razorpay" onclick="selectPayMethod('razorpay')">
            <div class="co-pay-icon">💳</div>
            <div>
              <div class="co-pay-name">Pay Online</div>
              <div class="co-pay-sub">UPI · Cards · NetBanking · Wallets</div>
            </div>
            <div class="co-pay-check" id="check_razorpay">✓</div>
          </div>
          <div class="co-pay-card" id="payCard_cod" onclick="selectPayMethod('cod')">
            <div class="co-pay-icon">💵</div>
            <div>
              <div class="co-pay-name">Cash on Delivery</div>
              <div class="co-pay-sub">Pay when your order arrives</div>
            </div>
            <div class="co-pay-check co-pay-check-hidden" id="check_cod">✓</div>
          </div>
        </div>
      </div>
      <div class="co-footer">
        <button class="co-btn-ghost" onclick="checkoutStep=1;renderCheckout()">← Back</button>
        <button class="co-btn-primary" id="coPlaceBtn" onclick="placeOrder()">Place Order →</button>
      </div>
    `;
    window._selectedPayMethod = 'razorpay';
  }
}

function selectPayMethod(method) {
  window._selectedPayMethod = method;
  ['razorpay','cod'].forEach(m => {
    document.getElementById('payCard_'+m).classList.toggle('co-pay-selected', m === method);
    document.getElementById('check_'+m).classList.toggle('co-pay-check-hidden', m !== method);
  });
}

function applyCheckoutCoupon() {
  const code     = document.getElementById('co_coupon').value.trim().toUpperCase();
  const subtotal = cart.reduce((s, x) => s + x.price * x.qty, 0);
  if (!code) { showToast('⚠️ Enter a coupon code'); return; }

  fetch('php/coupon.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `code=${encodeURIComponent(code)}&subtotal=${subtotal}`
  })
  .then(r => r.json())
  .then(data => {
    const msgEl = document.getElementById('co_coupon_msg');
    msgEl.style.display = 'block';
    if (data.success) {
      appliedCoupon = { code: data.code, discount: data.discount, label: data.label };
      msgEl.className = 'co-coupon-msg co-coupon-ok';
      msgEl.textContent = '✅ ' + data.label + ' applied!';
      renderCheckout(); // re-render totals
    } else {
      msgEl.className = 'co-coupon-msg co-coupon-err';
      msgEl.textContent = '❌ ' + data.error;
    }
  });
}

function goToPayment(total) {
  const name    = document.getElementById('co_name').value.trim();
  const phone   = document.getElementById('co_phone').value.trim();
  const address = document.getElementById('co_address').value.trim();

  if (!name)    { showToast('⚠️ Please enter your name');    document.getElementById('co_name').focus();    return; }
  if (!phone || phone.length < 10) { showToast('⚠️ Enter valid 10-digit phone'); document.getElementById('co_phone').focus(); return; }
  if (!address) { showToast('⚠️ Please enter delivery address'); document.getElementById('co_address').focus(); return; }

  checkoutStep = 2;
  renderCheckout();
}

function placeOrder() {
  const btn = document.getElementById('coPlaceBtn');
  if (btn) { btn.textContent = 'Placing Order…'; btn.disabled = true; }

  const co = window._co;
  const method = window._selectedPayMethod || 'cod';

  const orderPayload = {
    action:         'place_order',
    name:           co.name,
    phone:          co.phone,
    email:          co.email,
    address:        co.address,
    city:           co.city,
    pincode:        co.pincode,
    items:          JSON.stringify(cart),
    payment_method: method,
    coupon:         appliedCoupon ? appliedCoupon.code : '',
  };

  if (method === 'razorpay') {
    const subtotal   = cart.reduce((s, x) => s + x.price * x.qty, 0);
    const discount   = appliedCoupon ? appliedCoupon.discount : 0;
    const delivery   = (subtotal - discount) >= 599 ? 0 : 40;
    const totalPaise = Math.round(Math.max(0, subtotal - discount + delivery) * 100);

    fetch('php/checkout.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `action=create_razorpay_order&amount=${totalPaise}`
    })
    .then(r => r.json())
    .then(rzp => {
      if (!rzp.success) { showToast('❌ ' + rzp.error); if(btn){btn.textContent='Place Order →';btn.disabled=false;} return; }
      const options = {
        key:         rzp.key,
        amount:      rzp.amount,
        currency:    'INR',
        name:        'Lalla Halwai',
        description: 'Premium Indian Sweets',
        order_id:    rzp.razorpay_order_id,
        prefill:     { name: co.name, contact: co.phone, email: co.email },
        theme:       { color: '#6B1226' },
        handler: function(response) {
          orderPayload.razorpay_order_id   = response.razorpay_order_id;
          orderPayload.razorpay_payment_id = response.razorpay_payment_id;
          orderPayload.razorpay_signature  = response.razorpay_signature;
          submitOrder(orderPayload);
        },
        modal: { ondismiss: function() { if(btn){btn.textContent='Place Order →';btn.disabled=false;} } }
      };
      const rzpInst = new Razorpay(options);
      rzpInst.open();
    });
    return;
  }

  submitOrder(orderPayload);
}

function submitOrder(payload) {
  fetch('php/checkout.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ ...payload, action: 'place_order' })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      cart = [];
      appliedCoupon = null;
      updateCartUI();
      showSuccessScreen(data.order_number, data.total);
    } else {
      showToast('❌ ' + data.error);
      const btn = document.getElementById('coPlaceBtn');
      if (btn) { btn.textContent = 'Place Order →'; btn.disabled = false; }
    }
  })
  .catch(() => {
    showToast('❌ Network error. Please try again.');
    const btn = document.getElementById('coPlaceBtn');
    if (btn) { btn.textContent = 'Place Order →'; btn.disabled = false; }
  });
}

function showSuccessScreen(orderNumber, total) {
  const box = document.getElementById('checkoutBox');
  box.innerHTML = `
    <div class="co-success">
      <div class="co-success-anim">🎉</div>
      <h2 class="co-success-title">Order Placed!</h2>
      <p class="co-success-sub">Thank you for your order. Your sweets are being packed with love 🍬</p>
      <div class="co-success-card">
        <div class="co-success-row"><span>Order Number</span><strong>#${orderNumber}</strong></div>
        <div class="co-success-row"><span>Total Paid</span><strong>₹${total}</strong></div>
        <div class="co-success-row"><span>Delivery</span><strong>2–4 business days</strong></div>
      </div>
      <button class="co-btn-primary" onclick="closeCheckout()" style="margin-top:24px;width:100%;">Continue Shopping →</button>
    </div>
  `;
}

/* ═══════════════════════════════════════════════════════
   QUICK VIEW
   ═══════════════════════════════════════════════════════ */
function openQuickView(id) {
  const p = products.find(x => x.id === id);
  if (!p) return;
  currentModalProduct = p;
  const imgEl = document.getElementById('modalImg');
  if (p.image) {
    imgEl.innerHTML = `<img src="${p.image}" alt="${p.name}" style="width:100%;height:100%;object-fit:cover;" onerror="this.style.display='none'; this.parentElement.textContent='${p.emoji}'">`;
  } else {
    imgEl.textContent = p.emoji;
  }
  document.getElementById('modalCat').textContent   = p.cat.toUpperCase();
  document.getElementById('modalName').textContent  = p.name;
  document.getElementById('modalPrice').textContent = '₹ ' + p.price;
  document.getElementById('modalDesc').textContent  = p.desc || 'Fresh, handcrafted with pure ingredients.';
  document.getElementById('modalOverlay').classList.add('open');
}
function addFromModal() {
  if (currentModalProduct) { addToCart(currentModalProduct.id); closeModal(); }
}
function closeModal(e) {
  if (!e || e.target === document.getElementById('modalOverlay'))
    document.getElementById('modalOverlay').classList.remove('open');
}
document.querySelectorAll('.weight-opt').forEach(btn =>
  btn.addEventListener('click', function() {
    document.querySelectorAll('.weight-opt').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
  })
);

/* ═══════════════════════════════════════════════════════
   MISC UI
   ═══════════════════════════════════════════════════════ */
function toggleWishlist(btn) {
  btn.classList.toggle('active');
  btn.textContent = btn.classList.contains('active') ? '❤️' : '🤍';
  showToast(btn.classList.contains('active') ? '❤️ Added to wishlist!' : 'Removed from wishlist');
}

function checkDelivery() {
  const pin    = document.getElementById('pinInput').value.trim();
  const result = document.getElementById('deliveryResult');
  if (pin.length === 6 && /^\d+$/.test(pin)) {
    result.className = 'delivery-result show';
    result.style.color = '#2D7A2D';
    result.innerHTML = '✅ Delivery available! Estimated: <strong>2-3 business days</strong>';
  } else {
    result.className = 'delivery-result show';
    result.style.color = '#C0392B';
    result.innerHTML = '⚠️ Please enter a valid 6-digit PIN code';
    setTimeout(() => { result.style.color = '#2D7A2D'; result.className = 'delivery-result'; }, 2500);
  }
}

function subscribeNewsletter() {
  const email = document.getElementById('emailInput').value.trim();
  if (!email || !email.includes('@')) { showToast('⚠️ Please enter a valid email'); return; }

  fetch('php/newsletter.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'email=' + encodeURIComponent(email)
  })
  .then(r => r.json())
  .then(data => {
    showToast(data.success ? data.message : '❌ ' + data.error);
    if (data.success) document.getElementById('emailInput').value = '';
  });
}

let toastTimer;
function showToast(msg) {
  let t = document.getElementById('toast');
  
  // If toast doesn't exist, create it
  if (!t) {
    t = document.createElement('div');
    t.id = 'toast';
    t.className = 'toast';
    document.body.appendChild(t);
  }
  
  t.textContent = msg;
  t.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => t.classList.remove('show'), 2800);
}

/* ═══════════════════════════════════════════════════════
   CHECKOUT MODAL STYLES (injected once)
   ═══════════════════════════════════════════════════════ */
(function injectCheckoutStyles() {
  const style = document.createElement('style');
  style.textContent = `
    #checkoutModal {
      position:fixed; inset:0; background:rgba(0,0,0,0.55); backdrop-filter:blur(4px);
      display:none; align-items:center; justify-content:center; z-index:500; padding:16px;
    }
    #checkoutBox {
      background:#fff; border-radius:24px; width:100%; max-width:860px;
      max-height:92vh; overflow-y:auto; box-shadow:0 30px 80px rgba(0,0,0,0.25);
      transform:translateY(30px) scale(0.97); opacity:0;
      transition:transform 0.3s ease, opacity 0.3s ease;
      font-family:'Poppins',sans-serif;
    }
    #checkoutBox.is-open { transform:translateY(0) scale(1); opacity:1; }
    .co-header {
      display:flex; align-items:center; justify-content:space-between;
      padding:20px 28px 0; border-bottom:1px solid #f0e8e0; padding-bottom:16px;
    }
    .co-logo { font-size:1rem; font-weight:700; color:#6B1226; }
    .co-close {
      width:32px; height:32px; border-radius:50%; border:none;
      background:#f5f0ea; cursor:pointer; font-size:14px; color:#666;
      transition:background 0.2s;
    }
    .co-close:hover { background:#e0d8d0; }
    .co-progress {
      display:flex; align-items:center; padding:18px 28px;
      gap:0; border-bottom:1px solid #f0e8e0;
    }
    .co-step {
      display:flex; align-items:center; gap:8px;
      font-size:0.8rem; font-weight:600; color:#bbb;
    }
    .co-step span {
      width:26px; height:26px; border-radius:50%;
      background:#e8e0d8; display:flex; align-items:center; justify-content:center;
      font-size:0.75rem; font-weight:700; color:#aaa; transition:all 0.3s;
    }
    .co-step.co-active { color:#6B1226; }
    .co-step.co-active span { background:#6B1226; color:#fff; }
    .co-step.co-done { color:#2D7A2D; }
    .co-step.co-done span { background:#2D7A2D; color:#fff; }
    .co-divider { flex:1; height:2px; background:#e8e0d8; margin:0 12px; }
    .co-divider-done { background:#2D7A2D; }
    .co-body { display:grid; grid-template-columns:1fr 1fr; gap:0; }
    .co-body-center { grid-template-columns:1fr; align-items:center; }
    .co-left { padding:24px 28px; border-right:1px solid #f0e8e0; }
    .co-right { padding:24px 28px; background:#faf6f0; }
    .co-section-title { font-size:0.88rem; font-weight:700; color:#2A1A0E; margin-bottom:16px; }
    .co-form { display:flex; flex-direction:column; gap:12px; }
    .co-field-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .co-field label { display:block; font-size:0.75rem; font-weight:600; color:#666; margin-bottom:5px; }
    .co-field input, .co-field textarea {
      width:100%; padding:10px 13px; border:1.5px solid #e0d0c0;
      border-radius:10px; font-size:0.85rem; font-family:'Poppins',sans-serif;
      outline:none; transition:border-color 0.2s; resize:none; background:#fff;
    }
    .co-field input:focus, .co-field textarea:focus { border-color:#C9920A; }
    .co-coupon-bar {
      display:flex; gap:0; margin-top:16px;
    }
    .co-coupon-bar input {
      flex:1; padding:10px 14px; border:1.5px solid #e0d0c0; border-right:none;
      border-radius:10px 0 0 10px; font-size:0.82rem; font-family:'Poppins',sans-serif;
      outline:none; background:#fff;
    }
    .co-coupon-bar input:focus { border-color:#C9920A; }
    .co-coupon-bar button {
      padding:10px 18px; background:#C9920A; color:#fff;
      border:none; border-radius:0 10px 10px 0; font-size:0.82rem;
      font-weight:600; cursor:pointer; white-space:nowrap;
    }
    .co-coupon-msg { margin-top:8px; font-size:0.8rem; font-weight:500; padding:7px 12px; border-radius:8px; }
    .co-coupon-ok  { background:#d1fae5; color:#065f46; }
    .co-coupon-err { background:#fee2e2; color:#991b1b; }
    .co-items { display:flex; flex-direction:column; gap:8px; margin-bottom:16px; max-height:180px; overflow-y:auto; }
    .co-item { display:flex; align-items:center; gap:10px; font-size:0.82rem; padding:8px 10px; background:#fff; border-radius:10px; }
    .co-item-emoji { font-size:1.4rem; flex-shrink:0; }
    .co-item-name { flex:1; color:#333; }
    .co-item-name em { font-style:normal; color:#999; }
    .co-item-price { font-weight:700; color:#6B1226; }
    .co-summary { border-top:1px solid #e8e0d8; padding-top:14px; display:flex; flex-direction:column; gap:8px; }
    .co-sum-row { display:flex; justify-content:space-between; font-size:0.82rem; color:#555; }
    .co-sum-disc { color:#2D7A2D; font-weight:600; }
    .co-sum-total { font-size:1rem; font-weight:700; color:#6B1226; border-top:1px solid #e8e0d8; padding-top:10px; margin-top:4px; }
    .co-free { color:#2D7A2D; font-weight:700; }
    .co-footer {
      display:flex; align-items:center; justify-content:space-between;
      padding:18px 28px; border-top:1px solid #f0e8e0; gap:12px;
    }
    .co-secure { font-size:0.75rem; color:#999; }
    .co-btn-primary {
      background:linear-gradient(135deg,#6B1226,#E8751A);
      color:#fff; border:none; padding:12px 28px; border-radius:50px;
      font-size:0.88rem; font-weight:600; cursor:pointer;
      font-family:'Poppins',sans-serif; transition:opacity 0.2s;
    }
    .co-btn-primary:hover { opacity:0.9; }
    .co-btn-primary:disabled { opacity:0.6; cursor:not-allowed; }
    .co-btn-ghost {
      background:none; border:1.5px solid #e0d0c0; padding:11px 22px;
      border-radius:50px; font-size:0.85rem; cursor:pointer;
      color:#666; font-family:'Poppins',sans-serif;
    }
    /* Payment step */
    .co-pay-summary { text-align:center; padding:24px 28px 8px; }
    .co-pay-amount { font-size:2.6rem; font-weight:700; color:#6B1226; font-family:'Playfair Display',serif; }
    .co-pay-label { font-size:0.78rem; color:#999; margin-top:2px; }
    .co-pay-addr { font-size:0.8rem; color:#777; margin-top:8px; }
    .co-pay-methods { display:flex; flex-direction:column; gap:12px; padding:16px 28px 24px; }
    .co-pay-card {
      display:flex; align-items:center; gap:14px;
      padding:16px 18px; border:2px solid #e0d0c0; border-radius:14px;
      cursor:pointer; transition:all 0.2s;
    }
    .co-pay-card:hover { border-color:#C9920A; }
    .co-pay-selected { border-color:#6B1226; background:#fdf5f0; }
    .co-pay-icon { font-size:1.8rem; }
    .co-pay-name { font-weight:700; font-size:0.9rem; color:#2A1A0E; }
    .co-pay-sub  { font-size:0.75rem; color:#999; margin-top:2px; }
    .co-pay-check { margin-left:auto; width:24px; height:24px; border-radius:50%; background:#6B1226; color:#fff; font-size:0.75rem; font-weight:700; display:flex; align-items:center; justify-content:center; }
    .co-pay-check-hidden { background:#e0d0c0; color:transparent; }
    /* Success */
    .co-success { text-align:center; padding:48px 28px; }
    .co-success-anim { font-size:4rem; margin-bottom:12px; animation:bounce 0.6s ease; }
    @keyframes bounce { 0%{transform:scale(0)} 60%{transform:scale(1.2)} 100%{transform:scale(1)} }
    .co-success-title { font-family:'Playfair Display',serif; font-size:2rem; color:#6B1226; margin-bottom:8px; }
    .co-success-sub { color:#777; font-size:0.9rem; margin-bottom:24px; }
    .co-success-card { background:#faf6f0; border:1.5px solid #e8d8c0; border-radius:16px; padding:20px 24px; max-width:360px; margin:0 auto; }
    .co-success-row { display:flex; justify-content:space-between; font-size:0.85rem; padding:8px 0; border-bottom:1px solid #f0e8e0; }
    .co-success-row:last-child { border:none; }
    .co-success-row strong { color:#6B1226; }
    @media(max-width:640px) {
      #checkoutBox { border-radius:16px; }
      .co-body { grid-template-columns:1fr; }
      .co-left { border-right:none; border-bottom:1px solid #f0e8e0; padding:20px; }
      .co-right { padding:20px; }
      .co-field-row { grid-template-columns:1fr; }
    }
  `;
  document.head.appendChild(style);
})();

/* ═══════════════════════════════════════════════════════
   USER AUTHENTICATION
   ═══════════════════════════════════════════════════════ */
function toggleUserDropdown(e) {
  e.preventDefault();
  const dropdown = document.getElementById('userDropdown');
  if (dropdown) {
    dropdown.classList.toggle('show');
  }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
  const dropdown = document.getElementById('userDropdown');
  const btn = event.target.closest('.user-dropdown-btn');
  if (dropdown && !btn && !event.target.closest('.user-dropdown-menu')) {
    dropdown.classList.remove('show');
  }
});

async function logoutUser(e) {
  if (e) {
    e.preventDefault();
    e.stopPropagation();
  }
  
  // Close any open dropdowns
  const dropdown = document.getElementById('userDropdown');
  if (dropdown) {
    dropdown.classList.remove('show');
  }
  
  try {
    showToast('⏳ Logging out...');
    
    const response = await fetch('php/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'action=logout',
      credentials: 'same-origin'
    });

    let data;
    try {
      data = await response.json();
    } catch (parseErr) {
      console.error('Failed to parse logout response:', parseErr);
      showToast('👋 Logged out successfully!');
      setTimeout(() => {
        window.location.href = 'login.php';
      }, 1000);
      return;
    }

    if (data && data.success) {
      // Reset global login state
      window.isLoggedIn = false;
      cart = [];
      
      showToast('👋 Logged out successfully!');
      setTimeout(() => {
        window.location.href = 'login.php';
      }, 1000);
    } else {
      const errorMsg = data && data.error ? data.error : 'Logout failed';
      showToast('❌ ' + errorMsg);
      console.error('Logout response:', data);
    }
  } catch (err) {
    console.error('Logout error:', err);
    showToast('❌ Logout failed: ' + err.message);
    
    // Still redirect after showing error
    setTimeout(() => {
      window.location.href = 'login.php';
    }, 2000);
  }
}

/* ═══════════════════════════════════════════════════════
   INIT
   ═══════════════════════════════════════════════════════ */
fetch('php/getProducts.php')
  .then(r => r.json())
  .then(data => { products = data; renderProducts(); });

loadCart();