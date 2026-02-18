<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Sewa Mobil Hiace Premium</h1>
            <p>Nikmati kenyamanan perjalanan Anda dengan armada Hiace terbaik kami. Pelayanan profesional, harga terjangkau, dan pengalaman tak terlupakan.</p>
            <a href="mobil.php" class="cta-button">Sewa Sekarang <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- Featured Mobil -->
<section class="section-padding">
    <div class="container">
        <h2 class="section-title">Armada Terpopuler</h2>

        <?php
        // Get featured cars
        $stmt = $conn->prepare("SELECT * FROM mobil WHERE status = 'tersedia' ORDER BY created_at DESC LIMIT 3");
        $stmt->execute();
        $mobils = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <div class="mobil-grid">
            <?php foreach ($mobils as $mobil): ?>
                <div class="mobil-card" data-jenis="<?php echo $mobil['jenis']; ?>" data-harga="<?php echo $mobil['harga_per_hari']; ?>">
                    <img src="assets/images/<?php echo $mobil['gambar'] ?: 'default-car.jpg'; ?>" alt="<?php echo $mobil['nama']; ?>" class="mobil-img">
                    <div class="mobil-info">
                        <h3><?php echo $mobil['nama']; ?></h3>
                        <div class="mobil-features">
                            <span><i class="fas fa-users"></i> <?php echo $mobil['kapasitas']; ?> Orang</span>
                            <span><i class="fas fa-tag"></i> <?php echo $mobil['jenis']; ?></span>
                        </div>
                        <p class="mobil-price">Rp <?php echo number_format($mobil['harga_per_hari'], 0, ',', '.'); ?>/hari</p>
                        <p><?php echo substr($mobil['deskripsi'], 0, 100) . '...'; ?></p>
                        <a href="kontak.php?mobil=<?php echo urlencode($mobil['nama']); ?>" class="sewa-button">Sewa Sekarang</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="mobil.php" class="cta-button">Lihat Semua Armada</a>
        </div>
    </div>
</section>

<!-- Testimoni Section -->
<section class="testimoni-section">
    <div class="container">
        <h2 class="section-title">Testimoni Pelanggan</h2>

        <?php
        // Get active testimonials
        $stmt = $conn->prepare("SELECT * FROM testimoni WHERE status = 'aktif' ORDER BY tanggal DESC");
        $stmt->execute();
        $testimonis = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <?php if (count($testimonis) > 0): ?>
            <!-- SLIDER WRAPPER - INI PENTING! -->
            <div class="slider-container">
                <div class="testimoni-slider" id="testimoniSlider">
                    <div class="testimoni-track" id="testimoniTrack">
                        <?php foreach ($testimonis as $testimoni): ?>
                            <div class="testimoni-card">
                                <!-- Foto testimoni -->
                                <div class="testimoni-photo">
                                    <?php if (!empty($testimoni['foto']) && file_exists("assets/images/testimoni/" . $testimoni['foto'])): ?>
                                        <img src="assets/images/testimoni/<?php echo htmlspecialchars($testimoni['foto']); ?>"
                                            alt="Foto <?php echo htmlspecialchars($testimoni['nama']); ?>"
                                            class="testimoni-img"
                                            loading="lazy">
                                    <?php else: ?>
                                        <!-- Fallback jika tidak ada foto -->
                                        <div class="default-avatar">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Rating -->
                                <div class="rating">
                                    <?php
                                    $rating = intval($testimoni['rating']);
                                    for ($i = 1; $i <= 5; $i++):
                                        if ($i <= $rating):
                                    ?>
                                            <i class="fas fa-star"></i>
                                        <?php else: ?>
                                            <i class="far fa-star"></i>
                                    <?php
                                        endif;
                                    endfor;
                                    ?>
                                </div>

                                <!-- Pesan -->
                                <p class="testimoni-message"><?php echo htmlspecialchars($testimoni['pesan']); ?></p>

                                <!-- Author Info -->
                                <div class="testimoni-author">
                                    <div class="author-info">
                                        <h4><?php echo htmlspecialchars($testimoni['nama']); ?></h4>
                                        <p class="testimoni-date"><?php echo date('d F Y', strtotime($testimoni['tanggal'])); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="slider-nav">
                    <button class="nav-btn" id="prevBtn" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                    <button class="nav-btn" id="nextBtn" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                </div>

                <!-- Dots Indicator -->
                <div class="slider-dots" id="sliderDots"></div>
            </div>

        <?php else: ?>
            <p style="text-align: center; color: var(--gray);">Belum ada testimoni.</p>
        <?php endif; ?>
    </div>
</section>

<section class="section-padding why-choose-us">
    <div class="container">
        <h2 class="section-title">Mengapa Memilih Kami?</h2>
        <p class="section-subtitle">Kami berkomitmen memberikan pengalaman sewa mobil terbaik dengan layanan premium</p>

        <div class="features-grid">
            <!-- Feature 1 -->
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="feature-title">Armada Terawat</h3>
                <p class="feature-desc">Mobil selalu dalam kondisi prima, bersih, dan nyaman untuk perjalanan Anda</p>
            </div>

            <!-- Feature 2 -->
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3 class="feature-title">Supir Profesional</h3>
                <p class="feature-desc">Pengemudi berpengalaman, ramah, dan mengutamakan keselamatan penumpang</p>
            </div>

            <!-- Feature 3 -->
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="feature-title">Layanan 24/7</h3>
                <p class="feature-desc">Siap melayani kapan saja, termasuk hari libur dan keadaan darurat</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>