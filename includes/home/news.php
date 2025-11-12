<?php
$query = "SELECT berita.*, kategori.nama AS nama_kategori, users.username
            FROM berita 
            LEFT JOIN kategori ON berita.id_kategori = kategori.id 
            LEFT JOIN users ON berita.id_user = users.id
            ORDER BY berita.id DESC";
$result = mysqli_query($conn, $query);
?>

<section id="berita" class="py-20 sm:py-28 bg-[#faf8f3]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-16">
            <div class="flex justify-between">
                <div class="space-y-2">
                    <h2 class="text-4xl sm:text-5xl font-serif font-bold text-[#1a1a1a] mb-4 text-center sm:text-left">
                        Berita Terkini
                    </h2>
                    <p class="text-lg text-[#6b6b6b] max-w-2xl text-center sm:text-left mx-auto sm:mx-0">
                        Ikuti perkembangan terbaru dan informasi penting dari desa kami.
                    </p>
                </div>
                <a href="http://localhost/kuliah/pbl/berita" class="inline-flex px-4 py-2 border rounded-md border-primary h-fit">
                    Lihat semua
                </a>
            </div>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php while ($data = mysqli_fetch_assoc($result)) { ?>
                <article class="bg-white rounded-lg overflow-hidden hover:shadow-lg transition-shadow duration-300 border border-[#e8e6e1]">
                    <div class="relative h-48 overflow-hidden bg-[#f0ede8]">

                        <img
                            src="http://localhost/kuliah/pbl/uploads/<?= $data['gambar'] ?>"
                            alt="<?php echo $data['judul']; ?>"
                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-300" />
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="text-xs font-semibold text-white bg-[#2d5016] px-3 py-1 rounded-full">
                                <?php echo $data['nama_kategori']; ?>
                            </span>
                            <span class="text-xs text-[#999999]">
                                <?php echo date('d M Y', strtotime($data['tanggal'])); ?>
                            </span>
                        </div>
                        <h3 class="text-xl font-serif font-bold text-[#1a1a1a] mb-3">
                            <?php echo $data['judul']; ?>
                        </h3>
                        <p class="text-[#6b6b6b] text-sm leading-relaxed mb-4">
                            <?php echo substr($data['isi'], 0, 120) . '...'; ?>
                        </p>
                        <a href="detail-berita.php?id=<?php echo $data['id']; ?>" class="inline-flex items-center text-[#2d5016] font-semibold text-sm hover:gap-2 transition-all duration-300">
                            Baca Selengkapnya <span class="ml-2">→</span>
                        </a>
                    </div>
                </article>
            <?php } ?>
        </div>
    </div>
</section>