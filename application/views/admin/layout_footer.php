    </div><!-- /admin-content -->
  </main><!-- /admin-main -->
</div><!-- /admin-layout -->

<div class="admin-toasts" id="admin-toasts"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
var BASE_URL = '<?= base_url() ?>';
function adminToast(msg, ok) {
  var t = $('<div class="at '+(ok?'ok':'')+'">').text(msg).appendTo('#admin-toasts');
  setTimeout(function(){ t.addClass('show'); }, 10);
  setTimeout(function(){ t.removeClass('show'); setTimeout(function(){ t.remove(); }, 400); }, 3200);
}
// Auto-hide flash messages
setTimeout(function(){ $('.flash-success,.flash-error').fadeOut(600); }, 4000);
</script>
</body>
</html>
