<?php
$query = "SELECT * FROM galeri  ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<section id="galeri" class="py-20 sm:py-32 bg-[#faf8f3]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl sm:text-5xl font-serif font-bold mb-4">Galeri Lintau Buo</h2>
            <p class="text-lg text-[#6b6b6b] max-w-2xl mx-auto">
                Koleksi momen indah yang menangkap esensi kehidupan desa kami
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- Gambar 1 -->
            <?php while ($data = mysqli_fetch_assoc($result)) { ?>
                <div class="group relative overflow-hidden bg-[#e8e4d9] aspect-video cursor-pointer">

                    <img
                        src="http://localhost/kuliah/pbl/uploads/<?= $data['gambar'] ?>"
                        alt="<?php echo $data['judul']; ?>"
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-300" />

                    <div class="absolute inset-0 bg-[rgba(0,0,0,0)] group-hover:bg-[rgba(0,0,0,0.4)] transition-colors duration-300 flex items-end">
                        <div class="p-6 w-full translate-y-full group-hover:translate-y-0 transition-transform duration-300">


                            <h3 class="text-white font-serif text-xl font-bold mb-1">
                                <?php echo $data['judul']; ?></h3>
                            <p class="text-[rgba(255,255,255,0.8)] text-sm">
                                <?php echo $data['deskripsi']; ?>
                        </div>

                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>