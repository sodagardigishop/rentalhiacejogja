<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<?php
// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // In a real application, you would save to database or send email
    // For now, we'll just show a success message

    $success = true;
}
?>

<section class="section-padding">
    <div class="container">
        <h2 class="section-title">Hubungi Kami</h2>
        <p style="text-align: center; margin-bottom: 3rem; max-width: 800px; margin-left: auto; margin-right: auto;">
            Siap melayani kebutuhan perjalanan Anda. Hubungi kami untuk informasi lebih lanjut atau konsultasi gratis.
        </p>

        <?php if (isset($success) && $success): ?>
            <div style="background-color: #d1fae5; color: #065f46; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem; text-align: center;">
                <i class="fas fa-check-circle" style="margin-right: 10px;"></i>
                Terima kasih! Pesan Anda telah berhasil dikirim. Tim kami akan menghubungi Anda dalam 1x24 jam.
            </div>
        <?php endif; ?>

        <div class="contact-container">
            <div>
                <div class="contact-form">
                    <h3 style="color: var(--primary-blue); margin-bottom: 1.5rem;">Kirim Pesan</h3>
                    <form method="POST" id="contactForm">
                        <input type="hidden" name="mobil" value="<?php echo $_GET['mobil'] ?? ''; ?>">

                        <div class="form-group">
                            <label for="name">Nama Lengkap *</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Nomor Telepon/WhatsApp *</label>
                            <input type="tel" id="phone" name="phone" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subjek *</label>
                            <select id="subject" name="subject" class="form-control" required>
                                <option value="">Pilih Subjek</option>
                                <option value="Sewa Mobil" <?php echo isset($_GET['mobil']) ? 'selected' : ''; ?>>Sewa Mobil</option>
                                <option value="Informasi Harga">Informasi Harga</option>
                                <option value="Konsultasi">Konsultasi</option>
                                <option value="Kerjasama">Kerjasama</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message">Pesan *</label>
                            <textarea id="message" name="message" class="form-control" rows="5" required><?php
                                                                                                            if (isset($_GET['mobil'])) {
                                                                                                                echo "Halo, saya tertarik untuk menyewa mobil " . htmlspecialchars($_GET['mobil']) . ". Tolong informasikan ketersediaan dan harga detailnya. Terima kasih.";
                                                                                                            }
                                                                                                            ?></textarea>
                        </div>

                        <button type="submit" class="submit-button">
                            <i class="fas fa-paper-plane"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>

            <div>
                <h3 style="color: var(--primary-blue); margin-bottom: 1.5rem;">Informasi Kontak</h3>

                <div style="background-color: var(--light-blue); padding: 2rem; border-radius: 10px; margin-bottom: 2rem;">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">
                        <i class="fas fa-map-marker-alt" style="color: var(--gold); margin-right: 10px;"></i>
                        Alamat Kantor
                    </h4>
                    <p>Jl. Godean Gg. Merpati No.71 RT01 RW10 Nglarang Lor<br>
                        Sidoarum, Jogjakarta 55564</p>
                </div>

                <div style="background-color: var(--light-blue); padding: 2rem; border-radius: 10px; margin-bottom: 2rem;">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">
                        <i class="fas fa-phone" style="color: var(--gold); margin-right: 10px;"></i>
                        Telepon & WhatsApp
                    </h4>
                    <p><strong>Customer Service:</strong> 0896-5253-9991</p>
                    <p><strong>Reservasi:</strong> 0813-2844-9850</p>
                    <p><strong>WhatsApp:</strong> 0813-2844-9850</p>
                </div>


                <div style="background-color: var(--light-blue); padding: 2rem; border-radius: 10px;">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">
                        <i class="fas fa-clock" style="color: var(--gold); margin-right: 10px;"></i>
                        Jam Operasional
                    </h4>
                    <p><strong>Senin - Jumat:</strong> 08:00 - 21:00 WIB</p>
                    <p><strong>Sabtu:</strong> 08:00 - 18:00 WIB</p>
                    <p><strong>Minggu & Hari Libur:</strong> 09:00 - 17:00 WIB</p>
                    <p style="margin-top: 0.5rem; font-style: italic;">* Reservasi 24 jam via WhatsApp</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section style="padding: 4rem 0;">
    <div class="container">
        <h3 style="color: var(--primary-blue); text-align: center; margin-bottom: 2rem;">Lokasi Kantor Kami</h3>
        <div style="border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <!-- Google Maps Embed -->
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31625.5141245389!2d110.31862297724612!3d-7.769744627031159!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7af7b5cad8dd45%3A0xa578e6e2a7cf696f!2sJMS%20garasi%20hiace%20sewa%20mobil%20sewa%20hiace%20jogja!5e0!3m2!1sen!2sid!4v1769864931414!5m2!1sen!2sid"
                width="100%"
                height="400"
                frameborder="0"
                style="border:0;"
                allowfullscreen="">
            </iframe>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>