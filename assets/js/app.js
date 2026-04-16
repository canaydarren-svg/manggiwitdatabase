/* Mang Inasar – Customer App JS (CodeIgniter 3 version) */
$(function () {

  /* ── Toast ─────────────────────────────────────────────── */
  window.toast = function(msg, type) {
    type = type || 'success';
    var t = $('<div class="toast ' + type + '">').text(msg).appendTo('#toast-wrap');
    setTimeout(function(){ t.addClass('show'); }, 10);
    setTimeout(function(){ t.removeClass('show'); setTimeout(function(){ t.remove(); }, 400); }, 3000);
  };

  /* ── Cart ───────────────────────────────────────────────── */
  function loadCart() {
    $.get(BASE_URL + 'cart/get', function(r) {
      if (r.success) { renderCart(r.cart); updateBadge(r.cart); }
    });
  }

  function updateBadge(cart) {
    var count = cart.reduce(function(s,i){ return s + i.qty; }, 0);
    $('#cart-count').text(count);
  }

  function cartTotal(cart) {
    return cart.reduce(function(s,i){ return s + i.price * i.qty; }, 0);
  }

  function renderCart(cart) {
    var $body = $('#cart-body'), $foot = $('#cart-foot');
    if (!cart || !cart.length) {
      $body.html('<div class="cart-empty-msg"><span class="big-icon">🛒</span><p style="font-weight:700">Your cart is empty</p><p style="font-size:.82rem;margin-top:6px;opacity:.6">Browse the menu and add your favorites!</p></div>');
      $foot.hide(); return;
    }
    $foot.show();
    var html = '';
    cart.forEach(function(it) {
      var img = it.image
        ? '<img src="' + BASE_URL + 'assets/images/food/' + it.image + '" onerror="this.parentElement.innerHTML=\'🍽️\'">'
        : '🍽️';
      html += '<div class="cart-item">' +
        '<div class="ci-img">' + img + '</div>' +
        '<div class="ci-info">' +
          '<div class="ci-name">' + esc(it.name) + '</div>' +
          '<div class="ci-price">₱' + (it.price * it.qty).toFixed(2) + '</div>' +
          '<div class="qty-row">' +
            '<button class="qty-btn" data-action="dec" data-id="' + it.id + '">−</button>' +
            '<span class="qty-n">' + it.qty + '</span>' +
            '<button class="qty-btn" data-action="inc" data-id="' + it.id + '">+</button>' +
          '</div>' +
        '</div>' +
        '<button class="ci-del" data-id="' + it.id + '">✕</button>' +
      '</div>';
    });
    $body.html(html);
    var sub = cartTotal(cart), del = DELIVERY_FEE, tot = sub + del;
    $('#cart-subtotal').text('₱' + sub.toFixed(2));
    $('#cart-delivery').text('₱' + del.toFixed(2));
    $('#cart-grand').text('₱' + tot.toFixed(2));
    window._cart = cart;
  }

  /* ── Cart events ────────────────────────────────────────── */
  $(document).on('click', '.add-btn', function() {
    var $b = $(this);
    var data = { id: parseInt($b.data('id')) };
    $.ajax({ url: BASE_URL + 'cart/add', method: 'POST', contentType: 'application/json', data: JSON.stringify(data),
      success: function(r) {
        if (r.success) { renderCart(r.cart); updateBadge(r.cart); toast('🔥 ' + $b.data('name') + ' added!'); $b.addClass('added').text('✓ Added!'); setTimeout(function(){ $b.removeClass('added').text('+ Add'); }, 1200); }
      }
    });
  });

  $(document).on('click', '.qty-btn', function() {
    var id = parseInt($(this).data('id')), action = $(this).data('action');
    var item = (window._cart || []).find(function(c){ return c.id == id; });
    if (!item) return;
    var newQty = action === 'inc' ? item.qty + 1 : item.qty - 1;
    $.ajax({ url: BASE_URL + 'cart/update', method: 'POST', contentType: 'application/json', data: JSON.stringify({ id: id, qty: newQty }),
      success: function(r) { if (r.success) { renderCart(r.cart); updateBadge(r.cart); } }
    });
  });

  $(document).on('click', '.ci-del', function() {
    var id = parseInt($(this).data('id'));
    $.ajax({ url: BASE_URL + 'cart/remove', method: 'POST', contentType: 'application/json', data: JSON.stringify({ id: id }),
      success: function(r) { if (r.success) { renderCart(r.cart); updateBadge(r.cart); } }
    });
  });

  /* ── Cart sidebar ───────────────────────────────────────── */
  function openCart()  { $('#cart-overlay,#cart-sidebar').addClass('open'); $('body').css('overflow','hidden'); }
  function closeCart() { $('#cart-overlay,#cart-sidebar').removeClass('open'); $('body').css('overflow',''); }

  $('#cart-toggle-btn').on('click', openCart);
  $('#cart-close').on('click', closeCart);
  $('#cart-overlay').on('click', closeCart);

  /* ── Category tabs ──────────────────────────────────────── */
  $(document).on('click', '.cat-tab', function() {
    $('.cat-tab').removeClass('active');
    $(this).addClass('active');
    var catId = parseInt($(this).data('cat'));
    $('#menu-search').val('');
    $('#search-clear').hide();
    $('#search-count').hide();
    $('.menu-cat-block').each(function() {
      if (catId === 0 || parseInt($(this).data('cat')) === catId) $(this).show();
      else $(this).hide();
    });
  });

  /* ── Search ─────────────────────────────────────────────── */
  $('#menu-search').on('input', function() {
    var q = $(this).val().trim().toLowerCase();
    if (!q) { $('#search-clear').hide(); $('#search-count').hide(); $('.menu-cat-block').show(); $('.food-card').show(); return; }
    $('#search-clear').show();
    var count = 0;
    $('.menu-cat-block').each(function() {
      var blockVisible = false;
      $(this).find('.food-card').each(function() {
        var name = $(this).data('name') || '', desc = $(this).data('desc') || '';
        var match = name.includes(q) || desc.includes(q);
        $(this)[match ? 'show' : 'hide']();
        if (match) { blockVisible = true; count++; }
      });
      $(this)[blockVisible ? 'show' : 'hide']();
    });
    $('#search-count').html('Found <b>' + count + '</b> dish' + (count !== 1 ? 'es' : '') + ' for "<b>' + esc(q) + '</b>"').show();
  });

  $('#search-clear').on('click', function() {
    $('#menu-search').val('').trigger('input');
  });

  /* ── Checkout ───────────────────────────────────────────── */
  var selPayment = 'cash';

  $(document).on('click', '.pay-opt', function() {
    $('.pay-opt').removeClass('sel'); $(this).addClass('sel');
    selPayment = $(this).data('method');
    renderPaymentDetails(selPayment);
  });

  $('#checkout-btn').on('click', function() {
    if (!window._cart || !window._cart.length) { toast('Cart is empty!', 'error'); return; }
    closeCart();
    buildCheckoutSummary();
    openModal('checkout-modal');
  });

  function buildCheckoutSummary() {
    var cart = window._cart || [];
    var items = '';
    cart.forEach(function(it) {
      items += '<div class="os-item"><span><b>' + it.qty + '×</b> ' + esc(it.name) + '</span><span>₱' + (it.price * it.qty).toFixed(2) + '</span></div>';
    });
    var sub = cartTotal(cart), del = DELIVERY_FEE, tot = sub + del;
    $('#co-items').html(items);
    $('#co-sub').text('₱' + sub.toFixed(2));
    $('#co-del').text('₱' + del.toFixed(2));
    $('#co-tot').text('₱' + tot.toFixed(2));
    selPayment = 'cash';
    $('.pay-opt').removeClass('sel').filter('[data-method="cash"]').addClass('sel');
    renderPaymentDetails('cash');
  }

  function renderPaymentDetails(method) {
    var $wrap = $('#pay-details-wrap');
    var total = ((window._cart || []).reduce(function(s,i){ return s + i.price*i.qty; }, 0) + DELIVERY_FEE).toFixed(2);
    if (method === 'cash') {
      $wrap.html('<div class="pay-details-box"><div class="pd-title">💵 Cash on Delivery</div><div class="pd-note">💡 Please prepare the <b>exact amount of ₱' + total + '</b> upon delivery. Our rider will collect payment when your order arrives. No change guaranteed.</div></div>');
    } else if (method === 'gcash') {
      var g = GCASH_INFO || {};
      var qrHtml = g.qr
        ? '<img src="' + BASE_URL + g.qr + '" style="width:140px;height:140px;object-fit:contain;border-radius:10px;border:1px solid #ddd;background:#fff;padding:4px;display:block;margin:0 auto 10px" alt="QR">'
        : '<div style="width:140px;height:140px;border:2px dashed #0062FF;border-radius:12px;display:flex;flex-direction:column;align-items:center;justify-content:center;margin:0 auto 10px;color:#0062FF;font-size:2.2rem">📱<span style="font-size:.7rem;font-weight:700;margin-top:4px">QR CODE</span></div>';
      $wrap.html('<div class="pay-details-box"><div class="pd-title">📱 GCash Payment</div>' +
        '<div style="background:#fff;border:1.5px solid #0062FF33;border-radius:12px;padding:16px;text-align:center;margin-bottom:14px">' +
          '<div style="font-size:.72rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:1.5px;margin-bottom:10px">📲 Scan QR or Send to Number</div>' +
          qrHtml +
          '<div class="gcash-num">' + (g.number||'0917 XXX XXXX') + '</div>' +
          '<div style="font-size:.84rem;color:var(--smoke);font-weight:700;margin-bottom:8px">Account Name: <span style="color:var(--flame)">' + (g.name||'Mang Inasar') + '</span></div>' +
          '<div style="background:#EBF4FF;border-radius:8px;padding:9px 14px;display:inline-block"><div style="font-size:.72rem;color:#0062FF;margin-bottom:2px;font-weight:600">Total Amount to Send</div><div style="font-size:1.3rem;font-weight:800;color:#0062FF">₱' + total + '</div></div>' +
        '</div>' +
        '<div class="form-group"><label>Your GCash Number <span style="color:var(--flame)">*</span></label><input type="tel" id="pd-gcash-num" class="form-control" placeholder="09XX XXX XXXX" maxlength="13"></div>' +
        '<div class="form-group"><label>GCash Reference Number <span style="color:var(--flame)">*</span></label><input type="text" id="pd-gcash-ref" class="form-control" placeholder="13-digit reference number"><small style="font-size:.73rem;color:var(--muted);margin-top:3px;display:block">📋 Found in GCash → Transaction History after sending</small></div>' +
        '<div class="form-group"><label>Account Name Used</label><input type="text" id="pd-gcash-acct" class="form-control" placeholder="Name on your GCash"></div>' +
        '<div class="pd-note">⚠️ <b>Send exactly ₱' + total + '.</b> Your order will be confirmed only after we verify your reference number. Screenshot your GCash receipt!</div>' +
      '</div>');
    }
  }

  $('#place-order-btn').on('click', function() {
    var name    = $('#co-name').val().trim();
    var phone   = $('#co-phone').val().trim();
    var address = $('#co-address').val().trim();
    var email   = $('#co-email').val().trim();
    var notes   = $('#co-notes').val().trim();
    if (!name || !phone || !address) { toast('Please fill in Name, Phone & Address', 'error'); return; }
    if (selPayment === 'gcash') {
      if (!$('#pd-gcash-num').val().trim()) { toast('Enter your GCash number', 'error'); return; }
      if (!$('#pd-gcash-ref').val().trim()) { toast('Enter your GCash reference number', 'error'); return; }
    }
    var $btn = $(this).prop('disabled', true).text('Placing order…');
    $.ajax({
      url: BASE_URL + 'order/place', method: 'POST', contentType: 'application/json',
      data: JSON.stringify({
        customer_name: name, customer_phone: phone, customer_email: email, customer_address: address,
        delivery_notes: notes, payment_method: selPayment,
        gcash_number: $('#pd-gcash-num').val() || '', gcash_reference: $('#pd-gcash-ref').val() || ''
      }),
      success: function(r) {
        if (r.success) {
          window._cart = [];
          renderCart([]);
          updateBadge([]);
          closeModal('checkout-modal');
          $('#suc-num').text(r.order_number);
          $('#suc-total').text('₱' + parseFloat(r.total).toFixed(2));
          openModal('success-modal');
        } else { toast(r.message || 'Order failed', 'error'); $btn.prop('disabled', false).text('🔥 Place Order'); }
      },
      error: function() { toast('Server error. Please try again.', 'error'); $btn.prop('disabled', false).text('🔥 Place Order'); }
    });
  });

  $('#track-from-success').on('click', function() {
    var num = $('#suc-num').text();
    closeModal('success-modal');
    window.location.href = BASE_URL + 'track/' + num;
  });

  /* ── Modal helpers ──────────────────────────────────────── */
  function openModal(id)  { $('#'+id).addClass('open'); $('body').css('overflow','hidden'); }
  function closeModal(id) { $('#'+id).removeClass('open'); $('body').css('overflow',''); }

  $(document).on('click', '.modal-overlay', function(e) { if ($(e.target).is('.modal-overlay')) closeModal($(this).attr('id')); });
  $(document).on('click', '.modal-x', function() { closeModal($(this).closest('.modal-overlay').attr('id')); });

  /* ── Fade in ────────────────────────────────────────────── */
  function initFadeIn() {
    var obs = new IntersectionObserver(function(entries) {
      entries.forEach(function(en) { if (en.isIntersecting) { $(en.target).addClass('vis'); obs.unobserve(en.target); } });
    }, { threshold: 0.09 });
    document.querySelectorAll('.fade-in:not(.vis)').forEach(function(el){ obs.observe(el); });
  }

  $(window).on('scroll', function() {
    document.querySelectorAll('.fade-in:not(.vis)').forEach(function(el) {
      if (el.getBoundingClientRect().top < window.innerHeight - 50) $(el).addClass('vis');
    });
  });

  function esc(s) { return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

  /* ── Init ───────────────────────────────────────────────── */
  loadCart();
  initFadeIn();
  window._cart = window._cart || [];
});
