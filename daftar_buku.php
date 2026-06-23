<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
  <div style="background-color: #d4edda; color: #155724; padding: 12px 20px; border-left: 5px solid #28a745; margin: 20px auto; width: 90%; max-width: 600px; border-radius: 6px; text-align:center;">
    📚 Peminjaman berhasil silakan tunggu konfirmasi dari admin !
  </div>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
  <div style="background-color: #f8d7da; color: #721c24; padding: 12px 20px; border-left: 5px solid #dc3545; margin: 20px auto; width: 90%; max-width: 600px; border-radius: 6px; text-align:center;">
    ❌ Terjadi kesalahan. Silakan isi semua data.
  </div>
<?php endif; ?>
