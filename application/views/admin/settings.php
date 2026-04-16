<div style="max-width:620px">

  <!-- Account Info -->
  <div class="apanel" style="margin-bottom:20px">
    <div class="apanel-head"><h3>👤 Account Information</h3></div>
    <div style="padding:22px 24px">
      <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;padding-bottom:18px;border-bottom:1px solid var(--border)">
        <div style="width:52px;height:52px;border-radius:50%;background:var(--flame);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.3rem;font-weight:800">
          <?= strtoupper(substr($admin['full_name'] ?? 'A', 0, 1)) ?>
        </div>
        <div>
          <div style="font-weight:800;font-size:.95rem"><?= htmlspecialchars($admin['full_name'] ?? '') ?></div>
          <div style="font-size:.8rem;color:var(--muted)">@<?= htmlspecialchars($admin['username'] ?? '') ?> ·
            <span style="background:#D4EDDA;color:#155724;padding:2px 8px;border-radius:50px;font-size:.68rem;font-weight:700;text-transform:uppercase"><?= $admin['role'] ?? 'admin' ?></span>
          </div>
        </div>
      </div>
      <form method="POST" action="<?= base_url('admin/settings/username') ?>">
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">Full Name</label>
          <input type="text" name="full_name" class="fc" value="<?= htmlspecialchars($admin['full_name'] ?? '') ?>">
        </div>
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">New Username</label>
          <input type="text" name="new_username" class="fc" placeholder="Enter new username (min 4 chars)">
        </div>
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">Current Password (to confirm)</label>
          <input type="password" name="confirm_password_un" class="fc" placeholder="Enter your current password">
        </div>
        <button type="submit" class="bsm primary">Save Account</button>
      </form>
    </div>
  </div>

  <!-- Change Password -->
  <div class="apanel" style="margin-bottom:20px">
    <div class="apanel-head"><h3>🔒 Change Password</h3></div>
    <div style="padding:22px 24px">
      <form method="POST" action="<?= base_url('admin/settings/password') ?>">
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">Current Password *</label>
          <input type="password" name="current_password" class="fc" placeholder="Enter current password" required>
        </div>
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">New Password *</label>
          <input type="password" name="new_password" class="fc" placeholder="At least 6 characters" required oninput="adminPwStrength(this.value)">
          <div style="margin-top:5px"><div style="height:4px;border-radius:2px;background:var(--border);overflow:hidden"><div id="apw-fill" style="height:100%;width:0;border-radius:2px;transition:width .3s,background .3s"></div></div><div id="apw-label" style="font-size:.73rem;margin-top:3px"></div></div>
        </div>
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">Confirm New Password *</label>
          <input type="password" name="confirm_password" class="fc" placeholder="Re-enter new password" required>
        </div>
        <button type="submit" class="bsm primary">Update Password</button>
      </form>
    </div>
  </div>

  <!-- GCash Settings -->
  <div class="apanel" style="margin-bottom:20px">
    <div class="apanel-head"><h3>📱 GCash Payment Settings</h3></div>
    <div style="padding:22px 24px">
      <p style="font-size:.83rem;color:var(--muted);margin-bottom:16px">These details will be shown to customers who choose GCash payment at checkout.</p>
      <form method="POST" action="<?= base_url('admin/settings/gcash') ?>" enctype="multipart/form-data">
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">GCash Number</label>
          <input type="text" name="gcash_number" class="fc" value="<?= htmlspecialchars($settings['gcash_number'] ?? '') ?>" placeholder="e.g. 0917 123 4567">
        </div>
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">Account Name</label>
          <input type="text" name="gcash_name" class="fc" value="<?= htmlspecialchars($settings['gcash_name'] ?? '') ?>" placeholder="e.g. Mang Inasar">
        </div>
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">GCash QR Code Image</label>
          <?php if (!empty($settings['gcash_qr'])): ?>
            <div style="margin-bottom:10px">
              <img src="<?= base_url($settings['gcash_qr']) ?>" style="width:130px;height:130px;object-fit:contain;border-radius:10px;border:1px solid var(--border);background:#fff;padding:4px" alt="QR">
              <p style="font-size:.74rem;color:var(--muted);margin-top:4px">Current QR code. Upload a new one to replace it.</p>
            </div>
          <?php endif; ?>
          <input type="file" name="gcash_qr" class="fc" accept="image/jpeg,image/png,image/webp">
          <small style="font-size:.74rem;color:var(--muted)">JPG or PNG, max 2MB.</small>
        </div>
        <button type="submit" class="bsm primary">Save GCash Settings</button>
      </form>
    </div>
  </div>

  <!-- Restaurant Info -->
  <div class="apanel" style="margin-bottom:20px">
    <div class="apanel-head"><h3>🏪 Restaurant Information</h3></div>
    <div style="padding:22px 24px">
      <form method="POST" action="<?= base_url('admin/settings/save') ?>">
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">Restaurant Name</label>
          <input type="text" name="restaurant_name" class="fc" value="<?= htmlspecialchars($settings['restaurant_name'] ?? 'Mang Inasar') ?>">
        </div>
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">Phone</label>
          <input type="text" name="restaurant_phone" class="fc" value="<?= htmlspecialchars($settings['restaurant_phone'] ?? '') ?>">
        </div>
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">Address</label>
          <input type="text" name="restaurant_address" class="fc" value="<?= htmlspecialchars($settings['restaurant_address'] ?? '') ?>">
        </div>
        <div class="form-group" style="margin-bottom:14px">
          <label style="font-size:.8rem;font-weight:700;display:block;margin-bottom:4px">Operating Hours</label>
          <input type="text" name="restaurant_hours" class="fc" value="<?= htmlspecialchars($settings['restaurant_hours'] ?? '10AM - 9PM Daily') ?>">
        </div>
        <button type="submit" class="bsm primary">Save Info</button>
      </form>
    </div>
  </div>

</div>

<script>
function adminPwStrength(v){
  var f=document.getElementById('apw-fill'),l=document.getElementById('apw-label');
  if(!v){f.style.width='0';l.textContent='';return;}
  var s=0;if(v.length>=6)s++;if(v.length>=10)s++;if(/[A-Z]/.test(v))s++;if(/[0-9]/.test(v))s++;if(/[^A-Za-z0-9]/.test(v))s++;
  var lvls=[{w:'20%',c:'#e74c3c',t:'Very weak'},{w:'40%',c:'#e67e22',t:'Weak'},{w:'60%',c:'#f1c40f',t:'Fair'},{w:'80%',c:'#2ecc71',t:'Strong'},{w:'100%',c:'#27ae60',t:'Very strong 💪'}];
  var lv=lvls[Math.min(s-1,4)]||lvls[0];
  f.style.width=lv.w;f.style.background=lv.c;l.textContent=lv.t;l.style.color=lv.c;
}
</script>
