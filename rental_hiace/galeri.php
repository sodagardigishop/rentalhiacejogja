<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<section class="section-padding">
    <div class="container">
        <h2 class="section-title">Galeri Armada Kami</h2>
        <p style="text-align: center; margin-bottom: 3rem; max-width: 800px; margin-left: auto; margin-right: auto;">
            Lihat koleksi armada Toyota Hiace kami yang selalu dalam kondisi prima dan siap mengantar perjalanan Anda.
        </p>

        <?php
        // Get all cars for gallery
        $stmt = $conn->query("SELECT * FROM mobil ORDER BY jenis, nama");
        $mobils = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <div class="galeri-grid">
            <?php foreach ($mobils as $mobil): ?>
                <div class="galeri-item">
                    <img src="assets/images/<?php echo $mobil['gambar'] ?: 'default-car.jpg'; ?>" alt="<?php echo $mobil['nama']; ?>">
                    <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.8)); padding: 1rem; color: white;">
                        <h4 style="margin: 0;"><?php echo $mobil['nama']; ?></h4>
                        <p style="margin: 0.5rem 0 0; font-size: 0.9rem;">
                            <?php echo $mobil['jenis']; ?> • <?php echo $mobil['kapasitas']; ?> orang
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Additional gallery images -->
            <div class="galeri-item">
                <img src="assets/images/Galeri1.jpg">
            </div>
            <div class="galeri-item">
                <img src="assets/images/Galeri2.jpg">
            </div>
            <div class="galeri-item">
                <img src="assets/images/Galeri5.jpg">
            </div>
            <div class="galeri-item">
                <img src="assets/images/Galeri6.jpg">
            </div>
        </div>
    </div>
</section>

<section style="background-color: var(--light-blue); padding: 4rem 0;">
    <div class="container">
        <h3 style="color: var(--primary-blue); text-align: center; margin-bottom: 2rem;">Video Perjalanan</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div style="background-color: var(--primary-blue); border-radius: 10px; padding: 2rem; text-align: center; color: white;">
                <i class="fas fa-play-circle" style="font-size: 4rem; color: var(--gold); margin-bottom: 1rem;"></i>
                <h4>Virtual Tour Interior</h4>
                <p>Lihat kenyamanan interior mobil Hiace kami</p>
            </div>

            <div style="background-color: var(--primary-blue); border-radius: 10px; padding: 2rem; text-align: center; color: white;">
                <i class="fas fa-play-circle" style="font-size: 4rem; color: var(--gold); margin-bottom: 1rem;"></i>
                <h4>Testimoni Pelanggan</h4>
                <p>Pengalaman nyata dari pelanggan kami</p>
            </div>

            <div style="background-color: var(--primary-blue); border-radius: 10px; padding: 2rem; text-align: center; color: white;">
                <i class="fas fa-play-circle" style="font-size: 4rem; color: var(--gold); margin-bottom: 1rem;"></i>
                <h4>Proses Perawatan</h4>
                <p>Bagaimana kami merawat armada kami</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>