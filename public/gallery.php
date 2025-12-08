<?php
require_once __DIR__ . '/../src/lib.php';
include __DIR__ . '/../partials/header.php';
?>
<section class="max-w-6xl mx-auto px-4 md:px-8 py-12">
  <h2 class="text-2xl font-bold">Galeri Kegiatan</h2>
  <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
    <?php for($i=1;$i<=8;$i++): ?>
      <div class="rounded-lg overflow-hidden shadow-sm">
        <img src="https://picsum.photos/seed/Sekolah Dasar Teknologi-<?php echo $i; ?>/400/300" alt="g<?php echo $i; ?>" class="w-full h-40 object-cover gallery-img cursor-pointer" data-src="https://picsum.photos/seed/Sekolah Dasar Teknologi-<?php echo $i; ?>/1200/900">
      </div>
    <?php endfor; ?>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>
