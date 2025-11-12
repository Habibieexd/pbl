<?php
$query = "SELECT * FROM layanan ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<section id="layanan" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-4xl font-bold mb-6">Layanan Kami</h2>
        <p class="text-lg text-gray-600 mb-12">Berbagai layanan untuk masyarakat Lintau Buo.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Card 1 -->
            <?php while ($data = mysqli_fetch_assoc($result)) { ?>
                <div class="relative p-8 rounded-lg border bg-[#faf8f3] overflow-hidden group">

                    <div
                        class="absolute inset-0 bg-cover bg-center opacity-10 group-hover:opacity-20 transition-all duration-300"
                        style="background-image: url('https://source.unsplash.com/600x400/?office,administration');">
                    </div>

                    <div class="relative z-10">
                        <div class="text-5xl mb-4">📄</div>
                        <h3 class="text-xl font-bold mb-2">
                            <?php echo $data['nama']; ?></h3>
                        <div class="whitespace-pre-line">
                            <?= htmlspecialchars($data['deskripsi']) ?>
                        </div>
                    </div>

                </div>
            <?php } ?>
        </div>

    </div>
</section>