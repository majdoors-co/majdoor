/**
 * Majdoors.com Modular Frontend JS
 * - Blinkit-style instant Add / - 1 + quantity stepper
 * - Slide-over Cart Drawer with coupon support
 * - Live instant Search dropdown
 * - Pincode selector & Profile dropdown
 */

(() => {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

  const toast = (msg) => {
    let el = document.getElementById('app-toast');
    if (!el) return;
    el.textContent = msg;
    el.classList.add('show');
    clearTimeout(toast._t);
    toast._t = setTimeout(() => el.classList.remove('show'), 2400);
  };

  const apiPost = async (url, payload = {}) => {
    const res = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': csrfToken,
      },
      body: JSON.stringify(payload),
    });
    return res.json();
  };

  const fmt = (n) => '₹' + Math.round(Number(n || 0)).toLocaleString('en-IN');

  const renderCart = (cart) => {
    if (!cart) return;
    document.querySelectorAll('[data-cart-count]').forEach((el) => {
      el.textContent = cart.count;
    });
    document.querySelectorAll('[data-cart-total]').forEach((el) => {
      el.textContent = fmt(cart.total);
    });
    document.querySelectorAll('[data-pincode-val]').forEach((el) => {
      el.textContent = cart.pincode ? cart.pincode : '------';
    });
    const locBtn = document.getElementById('header-location-btn');
    if (locBtn && typeof cart.serviceable !== 'undefined') {
      locBtn.classList.toggle('is-unavailable', !cart.serviceable);
      locBtn.title = cart.serviceable ? `Delivering to ${cart.pincode}` : `Delivery not available at ${cart.pincode}`;
    }

    const mobileBar = document.getElementById('mobile-cart-bar');
    if (mobileBar) {
      mobileBar.classList.toggle('has-items', cart.count > 0);
    }

    const body = document.getElementById('cart-drawer-body');
    const foot = document.getElementById('cart-drawer-foot');
    if (!body || !foot) return;

    if (!cart.items || cart.items.length === 0) {
      body.innerHTML = `<div style="text-align:center;padding:48px 16px;color:#64748b;">
        <div style="font-size:2rem;margin-bottom:8px;">🛒</div>
        <div style="font-weight:700;color:#0f172a;margin-bottom:4px;">Your cart is empty</div>
        <div style="font-size:0.86rem;">Add building materials or book skilled workforce.</div>
      </div>`;
      foot.style.display = 'none';
    } else {
      body.innerHTML = cart.items.map((item) => `
        <div class="drawer-item">
          <div style="flex:1;">
            <div class="drawer-item-title">${item.title}</div>
            <div class="drawer-item-meta">${item.unit || ''} · ${fmt(item.price)}</div>
          </div>
          <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px;">
            <div class="qty-stepper">
              <button type="button" data-qty-change="-1" data-type="${item.item_type}" data-id="${item.item_type === 'service' ? item.service_id : item.product_id}" data-qty="${item.quantity}">−</button>
              <span>${item.quantity}</span>
              <button type="button" data-qty-change="1" data-type="${item.item_type}" data-id="${item.item_type === 'service' ? item.service_id : item.product_id}" data-qty="${item.quantity}">+</button>
            </div>
            <div style="font-weight:700;font-size:0.84rem;">${fmt(item.line_total)}</div>
          </div>
        </div>
      `).join('');
      foot.style.display = 'block';
      document.getElementById('bill-subtotal').textContent = fmt(cart.subtotal);
      document.getElementById('bill-delivery').textContent = cart.delivery_fee > 0 ? fmt(cart.delivery_fee) : 'FREE';
      document.getElementById('bill-discount').textContent = cart.discount > 0 ? '-' + fmt(cart.discount) : '₹0';
      document.getElementById('bill-total').textContent = fmt(cart.total);
      const cStatus = document.getElementById('coupon-status');
      if (cStatus) {
        cStatus.innerHTML = cart.coupon_code
          ? `<span style="color:#15803d;font-weight:600;font-size:0.8rem;">Applied: ${cart.coupon_code} <a href="#" id="remove-coupon-btn" style="color:#dc2626;margin-left:6px;">Remove</a></span>`
          : '';
      }
    }

    // Sync inline ADD -> - 1 + buttons on cards
    const map = {};
    cart.items.forEach((it) => {
      const k = `${it.item_type}:${it.item_type === 'service' ? it.service_id : it.product_id}`;
      map[k] = it.quantity;
    });
    document.querySelectorAll('[data-cart-control]').forEach((wrap) => {
      const type = wrap.dataset.type;
      const id = wrap.dataset.id;
      const qty = map[`${type}:${id}`] || 0;
      if (qty > 0) {
        wrap.innerHTML = `<div class="qty-stepper">
          <button type="button" data-qty-change="-1" data-type="${type}" data-id="${id}" data-qty="${qty}">−</button>
          <span>${qty}</span>
          <button type="button" data-qty-change="1" data-type="${type}" data-id="${id}" data-qty="${qty}">+</button>
        </div>`;
      } else {
        wrap.innerHTML = `<button type="button" class="add-btn" data-add-item data-type="${type}" data-id="${id}">${type === 'service' ? 'BOOK' : 'ADD'}</button>`;
      }
    });
  };

  const openCart = () => {
    document.getElementById('cart-drawer')?.classList.add('open');
    document.getElementById('drawer-backdrop')?.classList.add('open');
  };
  const closeCart = () => {
    document.getElementById('cart-drawer')?.classList.remove('open');
    document.getElementById('drawer-backdrop')?.classList.remove('open');
  };

  document.addEventListener('click', async (e) => {
    // Open/Close cart drawer
    if (e.target.closest('[data-open-cart]')) { openCart(); return; }
    if (e.target.closest('[data-close-cart]') || e.target.id === 'drawer-backdrop') { closeCart(); return; }

    // Profile dropdown
    const profTrigger = e.target.closest('[data-profile-toggle]');
    if (profTrigger) {
      e.stopPropagation();
      profTrigger.closest('.profile-menu')?.classList.toggle('open');
      return;
    }
    if (!e.target.closest('.profile-menu')) {
      document.querySelectorAll('.profile-menu.open').forEach((m) => m.classList.remove('open'));
    }

    // Add item
    const addBtn = e.target.closest('[data-add-item]');
    if (addBtn) {
      const data = await apiPost('/api/cart/add', {
        item_type: addBtn.dataset.type,
        item_id: Number(addBtn.dataset.id),
        quantity: 1,
      });
      if (data.ok) {
        renderCart(data.cart);
        toast('Added to cart');
      }
      return;
    }

    // Update qty stepper
    const qtyBtn = e.target.closest('[data-qty-change]');
    if (qtyBtn) {
      const nextQty = Number(qtyBtn.dataset.qty) + Number(qtyBtn.dataset.qtyChange);
      const data = await apiPost('/api/cart/update', {
        item_type: qtyBtn.dataset.type,
        item_id: Number(qtyBtn.dataset.id),
        quantity: nextQty,
      });
      if (data.ok) renderCart(data.cart);
      return;
    }

    // Remove coupon
    if (e.target.id === 'remove-coupon-btn') {
      e.preventDefault();
      const data = await apiPost('/api/cart/coupon/remove');
      if (data.ok) renderCart(data.cart);
      return;
    }

    // Pincode modal
    if (e.target.closest('[data-open-pincode]')) {
      document.getElementById('pincode-modal')?.classList.add('open');
      return;
    }
    if (e.target.closest('[data-close-pincode]') || e.target.id === 'pincode-modal') {
      document.getElementById('pincode-modal')?.classList.remove('open');
    }
  });

  // Apply coupon
  document.getElementById('coupon-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const input = document.getElementById('coupon-input');
    const data = await apiPost('/api/cart/coupon', { code: input?.value || '' });
    if (data.ok) {
      renderCart(data.cart);
      toast(data.message || 'Coupon applied');
    } else {
      toast(data.message || 'Invalid coupon');
    }
  });

  // Save pincode
  document.getElementById('pincode-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const val = document.getElementById('pincode-input')?.value || '';
    const data = await apiPost('/api/pincode', { pincode: val });
    if (data.ok) {
      renderCart(data.cart);
      document.getElementById('pincode-modal')?.classList.remove('open');
      toast(data.serviceable ? `Delivering to ${data.pincode} (${data.eta})` : `Pincode set to ${data.pincode}`);
    } else {
      toast(data.message || 'Enter valid 6-digit pincode');
    }
  });

  // Auto-detect pincode using browser geolocation
  document.getElementById('auto-locate-btn')?.addEventListener('click', () => {
    const btn = document.getElementById('auto-locate-btn');
    if (!navigator.geolocation) {
      toast('Geolocation not supported in this browser.');
      return;
    }
    btn.textContent = 'Detecting location...';
    navigator.geolocation.getCurrentPosition(async (pos) => {
      try {
        const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${pos.coords.latitude}&lon=${pos.coords.longitude}`);
        const json = await res.json();
        const pin = (json?.address?.postcode || '').replace(/\D/g, '').slice(0, 6);
        if (pin.length === 6) {
          document.getElementById('pincode-input').value = pin;
          const data = await apiPost('/api/pincode', { pincode: pin });
          if (data.ok) {
            renderCart(data.cart);
            document.getElementById('pincode-modal')?.classList.remove('open');
            toast(`Location set to ${pin}`);
          }
        } else {
          toast('Could not find pincode. Please enter manually.');
        }
      } catch {
        toast('Location lookup failed. Please enter pincode manually.');
      } finally {
        btn.textContent = '📍 Auto-Detect My Pincode';
      }
    }, () => {
      btn.textContent = '📍 Auto-Detect My Pincode';
      toast('Location permission denied.');
    });
  });

  // Live instant search
  const searchInput = document.getElementById('live-search-input');
  const searchDrop = document.getElementById('search-dropdown');
  let sTimer = null;
  searchInput?.addEventListener('input', () => {
    clearTimeout(sTimer);
    const q = searchInput.value.trim();
    if (q.length < 2) {
      searchDrop?.classList.remove('open');
      return;
    }
    sTimer = setTimeout(async () => {
      const res = await fetch('/api/search?q=' + encodeURIComponent(q));
      const data = await res.json();
      if (!data.ok || (!data.products.length && !data.services.length)) {
        searchDrop.innerHTML = '<div style="padding:14px;color:#64748b;font-size:0.86rem;">No matching products or services found.</div>';
        searchDrop.classList.add('open');
        return;
      }
      let html = '';
      if (data.products.length) {
        html += '<div class="search-dd-label">Products</div>';
        html += data.products.map((p) => `<a class="search-dd-item" href="/product/${p.slug}"><span>${p.title}</span><strong>${fmt(p.selling_price)}</strong></a>`).join('');
      }
      if (data.services.length) {
        html += '<div class="search-dd-label">Services</div>';
        html += data.services.map((s) => `<a class="search-dd-item" href="/service/${s.slug}"><span>${s.title}</span><strong>${fmt(s.base_price)}</strong></a>`).join('');
      }
      searchDrop.innerHTML = html;
      searchDrop.classList.add('open');
    }, 220);
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('.search-wrap')) searchDrop?.classList.remove('open');
  });

  // Initial cart hydrate
  fetch('/api/cart').then((r) => r.json()).then((d) => { if (d.ok) renderCart(d.cart); }).catch(() => {});

  // Hamburger & Categories dropdown toggles
  document.getElementById('mobile-menu-toggle')?.addEventListener('click', (e) => {
    e.stopPropagation();
    document.getElementById('mobile-nav-drawer')?.classList.toggle('open');
  });
  document.getElementById('cat-drop-toggle')?.addEventListener('click', (e) => {
    e.stopPropagation();
    document.getElementById('cat-drop-menu')?.classList.toggle('open');
  });
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.cat-drop-wrap')) {
      document.getElementById('cat-drop-menu')?.classList.remove('open');
    }
    if (!e.target.closest('#mobile-nav-drawer') && !e.target.closest('#mobile-menu-toggle')) {
      document.getElementById('mobile-nav-drawer')?.classList.remove('open');
    }
  });

  // Compact Categories & Search bar on scroll
  const siteHeader = document.querySelector('.site-header');
  const searchWrap = document.querySelector('.search-in-cat');
  const searchBtn = searchWrap?.querySelector('button[type="submit"]');
  let lastY = window.scrollY;
  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    if (y > 80 && y > lastY) {
      siteHeader?.classList.add('is-scrolled');
      searchWrap?.classList.remove('expanded');
    } else if (y < lastY - 8 || y < 50) {
      siteHeader?.classList.remove('is-scrolled');
      searchWrap?.classList.remove('expanded');
    }
    lastY = y;
  }, { passive: true });
  searchBtn?.addEventListener('click', (e) => {
    if (siteHeader?.classList.contains('is-scrolled') && !searchWrap?.classList.contains('expanded')) {
      e.preventDefault();
      searchWrap?.classList.add('expanded');
      document.getElementById('live-search-input')?.focus();
    }
  });
  // Touch/click liquid orange glass slide feedback (mobile + desktop)
  document.addEventListener('pointerdown', (e) => {
    const target = e.target.closest('.mbn-item, .cat-drop-menu a, .mobile-nav-links a, .desktop-cat-list .cat-pill');
    if (!target) return;
    if (target.classList.contains('mbn-item')) {
      document.querySelectorAll('.mbn-item').forEach((el) => el.classList.remove('active'));
      target.classList.add('active');
    } else {
      target.classList.add('active');
      setTimeout(() => target.classList.remove('active'), 450);
    }
  });
})();
