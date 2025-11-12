<section id="kontak" class="py-20 sm:py-32 bg-secondary/30">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl sm:text-5xl font-serif font-bold text-foreground mb-4">
                Hubungi Kami
            </h2>
            <p class="text-lg text-foreground/60">
                Kami ingin mendengar dari Anda. Kirimkan pesan atau pertanyaan Anda
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="text-center">
                <div class="text-3xl mb-3">📍</div>
                <h3 class="font-serif font-bold text-foreground mb-2">Lokasi</h3>
                <p class="text-foreground/70">
                    Kecamatan Lintau Buo<br />

                </p>
            </div>
            <div class="text-center">
                <div class="text-3xl mb-3">📞</div>
                <h3 class="font-serif font-bold text-foreground mb-2">Telepon</h3>
                <p class="text-foreground/70">
                    +62 (274) 123-4567
                    <br />
                    +62 812-3456-7890
                </p>
            </div>
            <div class="text-center">
                <div class="text-3xl mb-3">✉️</div>
                <h3 class="font-serif font-bold text-foreground mb-2">Email</h3>
                <p class="text-foreground/70">
                    info@lintau buo.id
                    <br />
                    contact@desasejahtera.id
                </p>
            </div>
        </div>
        <form
            onsubmit="{handleSubmit}"
            class="bg-background border border-border p-8 sm:p-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label
                        htmlfor="name"
                        class="block text-sm font-medium text-foreground mb-2">
                        Nama Lengkap
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        defaultValue="{formData.name}"
                        onchange="{handleChange}"
                        required=""
                        class="w-full px-4 py-3 bg-secondary/50 border border-border text-foreground placeholder-foreground/50 focus:outline-none focus:border-primary"
                        placeholder="Nama Anda" />
                </div>
                <div>
                    <label
                        htmlfor="email"
                        class="block text-sm font-medium text-foreground mb-2">
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        defaultValue="{formData.email}"
                        onchange="{handleChange}"
                        required=""
                        class="w-full px-4 py-3 bg-secondary/50 border border-border text-foreground placeholder-foreground/50 focus:outline-none focus:border-primary"
                        placeholder="email@example.com" />
                </div>
            </div>
            <div class="mb-6">
                <label
                    htmlfor="message"
                    class="block text-sm font-medium text-foreground mb-2">
                    Pesan
                </label>
                <textarea
                    id="message"
                    name="message"
                    required=""
                    rows="6"
                    class="w-full px-4 py-3 bg-secondary/50 border border-border text-foreground placeholder-foreground/50 focus:outline-none focus:border-primary resize-none"
                    placeholder="Tulis pesan Anda di sini..."></textarea>
            </div>
            <button
                type="submit"
                class="w-full px-8 py-3 bg-primary text-primary-foreground font-medium hover:bg-primary/90 transition-colors">
                Kirim Pesan
            </button>
        </form>
    </div>
</section>