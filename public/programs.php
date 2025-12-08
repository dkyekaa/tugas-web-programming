<?php
require_once __DIR__ . '/../src/lib.php';
include __DIR__ . '/../partials/header.php';

$programs = [
  ['id'=>1,'title'=>'Pembelajaran Komputasional','desc'=>'Kelas dasar pemrograman dan robotik untuk anak.','img'=>'https://picsum.photos/seed/stem/600/400'],
  ['id'=>2,'title'=>'Program Kepemimpinan','desc'=>'Menggambar, musik, dan drama untuk menumbuhkan ekspresi.','img'=>'https://picsum.photos/seed/seni/600/400'],
  ['id'=>3,'title'=>'Digital Litersi & Etika Internet','desc'=>'Badminton, futsal, dan senam untuk kesehatan.','img'=>'https://picsum.photos/seed/olahraga/600/400']
];
?>
<section class="max-w-6xl mx-auto px-4 md:px-8 py-12">
  <h2 class="text-2xl font-bold">Program Unggulan</h2>
  <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
    <?php foreach($programs as $p): ?>
      <div class="bg-white rounded-xl p-5 shadow-sm">
        <img src="<?php echo $p['img']; ?>" class="w-full h-40 object-cover rounded-md mb-4" alt="">
        <div class="text-sm font-semibold text-indigo-600 mb-2"><?php echo htmlspecialchars($p['title']); ?></div>
        <div class="text-gray-600 text-sm"><?php echo htmlspecialchars($p['desc']); ?></div>
        <div class="mt-4">
          <a href="/program-detail.php?id=<?php echo $p['id']; ?>" class="text-sm px-3 py-2 border rounded-md">Lihat</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
