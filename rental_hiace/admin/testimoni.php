<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['tambah'])) {
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $rating = $_POST['rating'];
        $pesan = $_POST['pesan'];
        $status = $_POST['status'];

        // Handle foto upload
        $foto = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array(strtolower($ext), $allowed_ext)) {
                $foto = 'testimoni_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/images/testimoni/" . $foto);
            }
        }

        $stmt = $conn->prepare("INSERT INTO testimoni (nama, email, rating, pesan, foto, tanggal, status) 
                               VALUES (?, ?, ?, ?, ?, CURDATE(), ?)");
        $stmt->execute([$nama, $email, $rating, $pesan, $foto, $status]);

        header('Location: testimoni.php?msg=added');
        exit();
    } elseif (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $rating = $_POST['rating'];
        $pesan = $_POST['pesan'];
        $status = $_POST['status'];

        // Handle foto upload for edit
        $foto_update = '';
        $foto = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array(strtolower($ext), $allowed_ext)) {
                $foto = 'testimoni_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/images/testimoni/" . $foto);
                $foto_update = ", foto = ?";
            }
        }

        if ($foto_update) {
            // Update with foto
            $stmt = $conn->prepare("UPDATE testimoni SET nama=?, email=?, rating=?, pesan=?, status=?, foto=? WHERE id=?");
            $stmt->execute([$nama, $email, $rating, $pesan, $status, $foto, $id]);
        } else {
            // Update without foto
            $stmt = $conn->prepare("UPDATE testimoni SET nama=?, email=?, rating=?, pesan=?, status=? WHERE id=?");
            $stmt->execute([$nama, $email, $rating, $pesan, $status, $id]);
        }

        header('Location: testimoni.php?msg=updated');
        exit();
    } elseif (isset($_POST['hapus'])) {
        $id = $_POST['id'];

        // Delete foto file if exists
        $stmt = $conn->prepare("SELECT foto FROM testimoni WHERE id = ?");
        $stmt->execute([$id]);
        $foto = $stmt->fetchColumn();
        if ($foto && file_exists("../assets/images/testimoni/" . $foto)) {
            unlink("../assets/images/testimoni/" . $foto);
        }

        $stmt = $conn->prepare("DELETE FROM testimoni WHERE id = ?");
        $stmt->execute([$id]);

        header('Location: testimoni.php?msg=deleted');
        exit();
    }
}

// Get all testimonials
$stmt = $conn->query("SELECT * FROM testimoni ORDER BY tanggal DESC");
$testimonis = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Testimoni - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 2rem;
            min-height: 100vh;
        }

        .admin-sidebar {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            height: fit-content;
        }

        .admin-sidebar ul {
            list-style: none;
        }

        .admin-sidebar ul li {
            margin-bottom: 0.5rem;
        }

        .admin-sidebar ul li a {
            display: block;
            padding: 1rem;
            color: var(--dark);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .admin-sidebar ul li a:hover {
            background-color: var(--light-blue);
            color: var(--primary-blue);
        }

        .admin-sidebar ul li a.active {
            background-color: var(--primary-blue);
            color: white;
        }

        .admin-main {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th,
        td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background-color: #f9fafb;
            font-weight: 600;
            color: var(--primary-blue);
        }

        tr:hover {
            background-color: #f9fafb;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-edit,
        .btn-delete {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background-color: var(--secondary-blue);
            color: white;
        }

        .btn-edit:hover {
            background-color: #2563eb;
        }

        .btn-delete {
            background-color: #dc2626;
            color: white;
        }

        .btn-delete:hover {
            background-color: #b91c1c;
        }

        .rating-stars {
            color: var(--gold);
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.875rem;
            display: inline-block;
        }

        .status-aktif {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-nonaktif {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>
    <?php include '../includes/header.php'; ?>

    <div class="container" style="margin-top: 2rem; margin-bottom: 2rem;">
        <div class="admin-container">
            <div class="admin-sidebar">
                <h3 style="color: var(--primary-blue); margin-bottom: 1.5rem;">Menu Admin</h3>
                <ul>
                    <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="mobil.php"><i class="fas fa-car"></i> Kelola Mobil</a></li>
                    <li><a href="testimoni.php" class="active"><i class="fas fa-comments"></i> Kelola Testimoni</a></li>
                    <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Lihat Website</a></li>
                    <li><a href="logout.php" style="color: #dc2626;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>

            <div class="admin-main">
                <?php if (isset($_GET['msg'])): ?>
                    <?php if ($_GET['msg'] == 'added'): ?>
                        <div class="message success">
                            <i class="fas fa-check-circle"></i> Testimoni berhasil ditambahkan!
                        </div>
                    <?php elseif ($_GET['msg'] == 'updated'): ?>
                        <div class="message success">
                            <i class="fas fa-check-circle"></i> Testimoni berhasil diperbarui!
                        </div>
                    <?php elseif ($_GET['msg'] == 'deleted'): ?>
                        <div class="message success">
                            <i class="fas fa-check-circle"></i> Testimoni berhasil dihapus!
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2>Kelola Testimoni</h2>
                    <button onclick="showTestimoniModal()"
                        class="submit-btn" style="padding: 0.8rem 1.5rem;">
                        <i class="fas fa-plus"></i> Tambah Testimoni
                    </button>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th> <!-- TAMBAH KOLOM FOTO -->
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Rating</th>
                                <th>Pesan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($testimonis) > 0): ?>
                                <?php foreach ($testimonis as $index => $t): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td>
                                            <?php if (!empty($t['foto'])): ?>
                                                <img src="../assets/images/testimoni/<?php echo $t['foto']; ?>"
                                                    alt="<?php echo htmlspecialchars($t['nama']); ?>"
                                                    style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                            <?php else: ?>
                                                <div style="width: 50px; height: 50px; background: #e5e7eb; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-user" style="color: #6b7280;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($t['nama']); ?></td>
                                        <td><?php echo htmlspecialchars($t['email']); ?></td>
                                        <td>
                                            <div class="rating-stars">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star<?php echo $i <= $t['rating'] ? '' : '-empty'; ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars(substr($t['pesan'], 0, 50) . '...'); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($t['tanggal'])); ?></td>
                                        <td>
                                            <span class="status-badge <?php echo $t['status'] == 'aktif' ? 'status-aktif' : 'status-nonaktif'; ?>">
                                                <?php echo $t['status']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button onclick="editTestimoni(
                                '<?php echo $t['id']; ?>',
                                '<?php echo addslashes($t['nama']); ?>',
                                '<?php echo addslashes($t['email']); ?>',
                                '<?php echo $t['rating']; ?>',
                                '<?php echo addslashes($t['pesan']); ?>',
                                '<?php echo $t['status']; ?>'
                            )" class="btn-edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                                                    <button type="submit" name="hapus" class="btn-delete"
                                                        onclick="return confirm('Yakin ingin menghapus testimoni ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" style="text-align: center; padding: 2rem;">
                                        Belum ada data testimoni.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit Testimoni -->
    <div id="addTestimoniModal" style="display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.7); overflow: auto;">
        <div style="background-color: white; margin: 5% auto; padding: 2.5rem; border-radius: 15px; width: 90%; max-width: 500px; max-height: 85vh; overflow-y: auto; box-shadow: 0 10px 40px rgba(0,0,0,0.3); position: relative; border: 3px solid var(--gold);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid var(--light-blue);">
                <h3 style="color: var(--primary-blue); margin: 0; font-size: 1.5rem;" id="modalTitle">Tambah Testimoni Baru</h3>
                <button onclick="closeTestimoniModal()" style="background: none; border: none; font-size: 2rem; cursor: pointer; color: var(--gray); transition: color 0.3s ease; padding: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                    &times;
                </button>
            </div>

            <form method="POST" id="testimoniForm" enctype="multipart/form-data" action="testimoni.php">
                <input type="hidden" name="id" id="testimoniId">

                <!-- Input Foto -->
                <div class="form-group" style="margin-bottom: 1.5rem; text-align: center;">
                    <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Foto Pelanggan (Opsional)</label>

                    <!-- Foto Preview -->
                    <div id="fotoPreviewContainer" style="margin-bottom: 1rem;">
                        <img id="fotoPreview" src="" alt="Preview Foto" style="max-width: 150px; max-height: 150px; border-radius: 10px; display: none; border: 3px solid var(--light-blue);">
                    </div>

                    <!-- File Input -->
                    <div style="position: relative; display: inline-block;">
                        <input type="file" name="foto" id="foto" accept="image/*" onchange="previewFoto(event)"
                            style="position: absolute; left: 0; top: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer;">
                        <button type="button" style="background: var(--light-blue); color: var(--primary-blue); border: 2px dashed var(--secondary-blue); padding: 0.8rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 500; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-camera"></i> Pilih Foto...
                        </button>
                    </div>
                    <p style="font-size: 0.85rem; color: var(--gray); margin-top: 0.5rem;">Max. 2MB, format: JPG, PNG, GIF</p>
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Nama *</label>
                    <input type="text" name="nama" id="testimoniNama" class="form-control" required>
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="testimoniEmail" class="form-control">
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Rating *</label>
                    <select name="rating" id="testimoniRating" class="form-control" required>
                        <option value="5">★★★★★ - Sangat Baik</option>
                        <option value="4">★★★★☆ - Baik</option>
                        <option value="3">★★★☆☆ - Cukup</option>
                        <option value="2">★★☆☆☆ - Kurang</option>
                        <option value="1">★☆☆☆☆ - Sangat Kurang</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Pesan *</label>
                    <textarea name="pesan" id="testimoniPesan" class="form-control" rows="4" required></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label">Status *</label>
                    <select name="status" id="testimoniStatus" class="form-control" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" name="tambah" id="testimoniSubmit" class="submit-btn" style="flex: 1; background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); color: white; border: none; padding: 1rem 2rem; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 1rem;">
                        <i class="fas fa-save"></i> Simpan Testimoni
                    </button>
                    <button type="button" onclick="closeTestimoniModal()" class="submit-btn" style="background-color: var(--gray); color: white; flex: 0.5;">
                        <i class="fas fa-times"></i> Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Simple modal functions - NO FORM VALIDATION
        function showTestimoniModal() {
            const modal = document.getElementById('addTestimoniModal');
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';

                // Reset form for add
                document.getElementById('testimoniForm').reset();
                document.getElementById('testimoniId').value = '';
                document.getElementById('testimoniSubmit').name = 'tambah';
                document.getElementById('testimoniSubmit').innerHTML = '<i class="fas fa-save"></i> Simpan Testimoni';
                document.getElementById('modalTitle').textContent = 'Tambah Testimoni Baru';

                // Reset foto preview
                const fotoPreview = document.getElementById('fotoPreview');
                if (fotoPreview) {
                    fotoPreview.style.display = 'none';
                    fotoPreview.src = '';
                }
            }
        }

        function closeTestimoniModal() {
            const modal = document.getElementById('addTestimoniModal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        function editTestimoni(id, nama, email, rating, pesan, status) {
            showTestimoniModal();

            // Set form values for edit
            document.getElementById('testimoniId').value = id;
            document.getElementById('testimoniNama').value = nama || '';
            document.getElementById('testimoniEmail').value = email || '';
            document.getElementById('testimoniRating').value = rating || '5';
            document.getElementById('testimoniPesan').value = pesan || '';
            document.getElementById('testimoniStatus').value = status || 'aktif';

            // Update button for edit
            document.getElementById('testimoniSubmit').name = 'edit';
            document.getElementById('testimoniSubmit').innerHTML = '<i class="fas fa-save"></i> Update Testimoni';
            document.getElementById('modalTitle').textContent = 'Edit Testimoni';
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(event) {
            const modal = document.getElementById('addTestimoniModal');
            if (modal && event.target === modal) {
                closeTestimoniModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            const modal = document.getElementById('addTestimoniModal');
            if (modal && modal.style.display === 'block' && event.key === 'Escape') {
                closeTestimoniModal();
            }
        });

        // Foto preview function
        function previewFoto(event) {
            const input = event.target;
            const preview = document.getElementById('fotoPreview');

            if (input.files && input.files[0]) {
                const file = input.files[0];
                const maxSize = 2 * 1024 * 1024; // 2MB

                // Check file size
                if (file.size > maxSize) {
                    alert('File terlalu besar! Maksimal 2MB.');
                    input.value = '';
                    preview.style.display = 'none';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }

                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }

        // Check for success messages on page load
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('msg')) {
                const msg = urlParams.get('msg');
                let message = '';

                switch (msg) {
                    case 'added':
                        message = '✅ Testimoni berhasil ditambahkan!';
                        break;
                    case 'updated':
                        message = '✅ Testimoni berhasil diperbarui!';
                        break;
                    case 'deleted':
                        message = '✅ Testimoni berhasil dihapus!';
                        break;
                }

                if (message) {
                    alert(message);
                    // Remove message from URL without reload
                    const newUrl = window.location.pathname;
                    window.history.replaceState({}, document.title, newUrl);
                }
            }
        });
    </script>

    <?php include '../includes/footer.php'; ?>
</body>

</html>