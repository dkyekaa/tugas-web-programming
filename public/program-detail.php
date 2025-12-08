<?php
require_once __DIR__ . '/../src/lib.php';
include __DIR__ . '/../partials/header.php';

$all = [
  1 => ['title'=>'Pembelajaran Komputasional','desc'=>'Kelas dasar pemrograman dan robotik untuk anak.','content'=>'Materi pengantar coding, robotik sederhana, logika dan sains.','img'=>'https://picsum.photos/seed/stem/1000/600'],
  2 => ['title'=>'Program Kepemimpinan','desc'=>'Menggambar, musik, dan drama.','content'=>'Kegiatan ekstrakurikuler yang fokus pada ekspresi seni.','img'=>'https://picsum.photos/seed/seni/1000/600'],
  3 => ['title'=>'Digital Litersi & Etika Internet','desc'=>'Badminton, futsal, senam.','content'=>'Program fisik untuk kebugaran dan kerja tim.','img'=>'https://picsum.photos/seed/olahraga/1000/600']
];

$id = intval($_GET['id'] ?? 0);
$prog = $all[$id] ?? null;
?>
<section class="max-w-4xl mx-auto px-4 md:px-8 py-12">
  <?php if (!$prog): ?>
    <div class="bg-white p-6 rounded-lg shadow">Program tidak ditemukan.</div>
  <?php else: ?>
    <div class="bg-white p-6 rounded-lg shadow">
      <h2 class="text-2xl font-bold"><?php echo htmlspecialchars($prog['title']); ?></h2>
      <p class="text-gray-600 mt-2"><?php echo htmlspecialchars($prog['desc']); ?></p>
      <img src="<?php echo $prog['img']; ?>" alt="" class="w-full h-64 object-cover rounded-lg mt-4">
      <div class="mt-4 text-gray-700"><?php echo htmlspecialchars($prog['content']); ?></div>
      <div class="mt-6">
        <a href="/programs.php" class="px-4 py-2 border rounded">Kembali</a>
      </div>
    </div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>
