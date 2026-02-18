<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<section class="section-padding">
    <div class="container">
        <h2 class="section-title">Daftar Armada Rental Hiace</h2>

        <!-- Filter Section -->
        <div class="filter-section">
            <h3 style="text-align: center; margin-bottom: 1.5rem; color: var(--primary-blue);">Filter Mobil</h3>
            <div class="filter-group">
                <select id="filterJenis" class="filter-select">
                    <option value="semua">Semua Jenis</option>
                    <option value="standard">Standard</option>
                    <option value="premium">Premium</option>
                    <option value="executive">Executive</option>
                    <option value="family">Family</option>
                </select>

                <input type="number" id="filterHargaMin" class="filter-input" placeholder="Harga Minimum (Rp)">

                <input type="number" id="filterHargaMax" class="filter-input" placeholder="Harga Maksimum (Rp)">

                <button onclick="filterMobil()" class="filter-button">
                    <i class="fas fa-filter"></i> Filter
                </button>

                <button onclick="resetFilter()" class="filter-button" style="background-color: var(--gray);">
                    <i class="fas fa-redo"></i> Reset
                </button>
            </div>
        </div>

        <!-- Mobil Grid -->
        <div class="mobil-grid">
            <?php
            // Get all available cars
            $stmt = $conn->prepare("SELECT * FROM mobil WHERE status = 'tersedia' ORDER BY harga_per_hari ASC");
            $stmt->execute();
            $mobils = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($mobils) > 0):
                foreach ($mobils as $mobil):
            ?>
                    <div class="mobil-card" data-jenis="<?php echo $mobil['jenis']; ?>" data-harga="<?php echo $mobil['harga_per_hari']; ?>">
                        <img src="assets/images/<?php echo $mobil['gambar'] ?: 'default-car.jpg'; ?>" alt="<?php echo $mobil['nama']; ?>" class="mobil-img">
                        <div class="mobil-info">
                            <h3><?php echo $mobil['nama']; ?></h3>
                            <div class="mobil-features">
                                <span><i class="fas fa-users"></i> <?php echo $mobil['kapasitas']; ?> Orang</span>
                                <span><i class="fas fa-tag"></i> <?php echo $mobil['jenis']; ?></span>
                            </div>
                            <p class="mobil-price">Rp <?php echo number_format($mobil['harga_per_hari'], 0, ',', '.'); ?>/hari</p>
                            <p><?php echo $mobil['deskripsi']; ?></p>
                            <a href="kontak.php?mobil=<?php echo urlencode($mobil['nama']); ?>" class="sewa-button">Sewa Sekarang</a>
                        </div>
                    </div>
                <?php
                endforeach;
            else:
                ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                    <h3 style="color: var(--gray);">Tidak ada mobil tersedia saat ini.</h3>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
    function resetFilter() {
        document.getElementById('filterJenis').value = 'semua';
        document.getElementById('filterHargaMin').value = '';
        document.getElementById('filterHargaMax').value = '';
        filterMobil();
    }
</script>

<?php include 'includes/footer.php'; ?>