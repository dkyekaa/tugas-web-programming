<?php
require_once __DIR__ . '/../src/lib.php';
include __DIR__ . '/../partials/header.php';
?>
<section class="max-w-6xl mx-auto px-4 md:px-8 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
  <div>
    <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Belajar, Bermain, dan Berkembang di Sekolah Dasar Teknologi Aldenaire</h1>
    <p class="mt-4 text-gray-600 max-w-xl">Sekolah dasar yang menempatkan kreativitas dan karakter anak sebagai prioritas. Kurikulum berbasis proyek dengan kegiatan ekstrakurikuler yang menyenangkan.</p>
    <div class="mt-6 flex flex-wrap gap-3">
      <a href="/programs.php" class="px-5 py-3 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 hover:scale-105 transition duration-300">Program Unggulan</a>
      <a href="/contact.php" class="px-5 py-3 bg-white border border-gray-200 rounded-lg shadow-sm">Kontak</a>
    </div>

    <div class="mt-8 grid grid-cols-3 gap-3 max-w-sm">
      <div class="p-3 bg-white rounded-lg shadow-sm text-center">
        <div class="text-2xl font-bold">+200</div>
        <div class="text-xs text-gray-500">Siswa</div>
      </div>
      <div class="p-3 bg-white rounded-lg shadow-sm text-center">
        <div class="text-2xl font-bold">15</div>
        <div class="text-xs text-gray-500">Guru</div>
      </div>
      <div class="p-3 bg-white rounded-lg shadow-sm text-center">
        <div class="text-2xl font-bold">8</div>
        <div class="text-xs text-gray-500">Ekstra</div>
      </div>
    </div>
  </div>

  <div class="flex justify-center md:justify-end">
    <div class="w-full max-w-md rounded-2xl overflow-hidden shadow-lg bg-gradient-to-br from-white to-gray-50 p-6">
      <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?q=80&w=800&auto=format&fit=crop" alt="kelas" class="w-full h-56 object-cover rounded-lg mb-4">
      <div class="text-sm text-gray-600">Kegiatan belajar interaktif bersama guru</div>
    </div>
  </div>
</section>

<section id="about" class="mt-16 bg-[#182c50] text-white py-12">
  <div class="max-w-6xl mx-auto px-4 md:px-8 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
    <div>
      <h2 class="text-2xl font-bold">Tentang Sekolah Dasar Teknologi Aldenaire</h2>
      <p class="mt-4 text-white">Sekolah Dasar Teknologi Aldenaire adalah sekolah dasar yang menggabungkan pengajaran akademik dengan pengembangan soft-skill. Kami percaya setiap anak mempunyai potensi unik — tugas kami adalah menyalurkannya.</p>
      <ul class="mt-6 space-y-3">
        <li class="flex items-start gap-3">
          <div class="w-9 h-9 bg-indigo-100 text-indigo-600 rounded-md flex items-center justify-center font-semibold">1</div>
          <div>
            <div class="font-medium">Kurikulum Berbasis Proyek</div>
            <div class="text-sm text-white">Pembelajaran melalui praktik dan proyek kolaboratif.</div>
          </div>
        </li>
        <li class="flex items-start gap-3">
          <div class="w-9 h-9 bg-white text-[#182c50] rounded-md flex items-center justify-center font-semibold">2</div>
          <div>
            <div class="font-medium">Fasilitas Modern</div>
            <div class="text-sm text-white">Ruang kelas nyaman, laboratorium, dan lapangan hijau.</div>
          </div>
        </li>
      </ul>
    </div>

    <div>
      <img src="https://images.unsplash.com/photo-1529070538774-1843cb3265df?q=80&w=800&auto=format&fit=crop" alt="students" class="w-full h-64 object-cover rounded-lg">
    </div>
  </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
