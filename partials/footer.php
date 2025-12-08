<?php
// partials/footer.php
$year = date('Y');
?>
</main>
<footer class="mt-12 bg-[#182c50] text-white py-8 ">
  <div class="max-w-6xl mx-auto px-4 md:px-8 text-sm text-white flex flex-col md:flex-row items-center justify-between gap-4">
    <div>© <?php echo $year; ?> Sekolah Dasar Teknologi Aldenaire — Semua hak cipta</div>
    <div class="flex items-center gap-4">
      <a href="#">Kebijakan Privasi</a>
      <a href="#">Syarat & Ketentuan</a>
    </div>
  </div>
</footer>
<script src="/assets/app.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const logoutBtn = document.querySelector('#logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            
            Swal.fire({
                title: 'Logout',
                text: "Anda yakin ingin logout?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Logout!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    }
});
</script>
</body>
</html>
