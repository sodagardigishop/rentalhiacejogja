<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['tambah'])) {
        // Add new car
        $nama = $_POST['nama'];
        $jenis = $_POST['jenis'];
        $kapasitas = $_POST['kapasitas'];
        $harga = $_POST['harga_per_hari'];
        $deskripsi = $_POST['deskripsi'];
        $status = $_POST['status'];

        // Handle image upload
        $gambar = 'default-car.jpg';
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $gambar = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/images/" . $gambar);
        }

        $stmt = $conn->prepare("INSERT INTO mobil (nama, jenis, kapasitas, harga_per_hari, gambar, deskripsi, status) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nama, $jenis, $kapasitas, $harga, $gambar, $deskripsi, $status]);

        header('Location: mobil.php?msg=added');
        exit();
    } elseif (isset($_POST['edit'])) {
        // Edit car
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $jenis = $_POST['jenis'];
        $kapasitas = $_POST['kapasitas'];
        $harga = $_POST['harga_per_hari'];
        $deskripsi = $_POST['deskripsi'];
        $status = $_POST['status'];

        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $gambar = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/images/" . $gambar);

            // Delete old image
            $stmt = $conn->prepare("SELECT gambar FROM mobil WHERE id = ?");
            $stmt->execute([$id]);
            $old_img = $stmt->fetchColumn();
            if ($old_img && file_exists("../assets/images/" . $old_img) && $old_img != 'default-car.jpg') {
                unlink("../assets/images/" . $old_img);
            }

            $stmt = $conn->prepare("UPDATE mobil SET nama=?, jenis=?, kapasitas=?, harga_per_hari=?, 
                                   gambar=?, deskripsi=?, status=? WHERE id=?");
            $stmt->execute([$nama, $jenis, $kapasitas, $harga, $gambar, $deskripsi, $status, $id]);
        } else {
            $stmt = $conn->prepare("UPDATE mobil SET nama=?, jenis=?, kapasitas=?, harga_per_hari=?, 
                                   deskripsi=?, status=? WHERE id=?");
            $stmt->execute([$nama, $jenis, $kapasitas, $harga, $deskripsi, $status, $id]);
        }

        header('Location: mobil.php?msg=updated');
        exit();
    } elseif (isset($_POST['hapus'])) {
        // Delete car
        $id = $_POST['id'];

        // Delete image
        $stmt = $conn->prepare("SELECT gambar FROM mobil WHERE id = ?");
        $stmt->execute([$id]);
        $gambar = $stmt->fetchColumn();
        if ($gambar && file_exists("../assets/images/" . $gambar) && $gambar != 'default-car.jpg') {
            unlink("../assets/images/" . $gambar);
        }

        $stmt = $conn->prepare("DELETE FROM mobil WHERE id = ?");
        $stmt->execute([$id]);

        header('Location: mobil.php?msg=deleted');
        exit();
    }
}

// Get car data for edit
$mobil = null;
if ($action == 'edit' && $id > 0) {
    $stmt = $conn->prepare("SELECT * FROM mobil WHERE id = ?");
    $stmt->execute([$id]);
    $mobil = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all cars for listing
$stmt = $conn->query("SELECT * FROM mobil ORDER BY created_at DESC");
$mobils = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Mobil - Admin</title>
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

        .error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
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

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
        }

        .submit-btn {
            background-color: var(--primary-blue);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #1e40af;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 1.5rem;
            color: var(--primary-blue);
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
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
                    <li><a href="mobil.php" class="active"><i class="fas fa-car"></i> Kelola Mobil</a></li>
                    <li><a href="testimoni.php"><i class="fas fa-comments"></i> Kelola Testimoni</a></li>
                    <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Lihat Website</a></li>
                    <li><a href="logout.php" style="color: #dc2626;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>

            <div class="admin-main">
                <?php if (isset($_GET['msg'])): ?>
                    <?php if ($_GET['msg'] == 'added'): ?>
                        <div class="message success">
                            <i class="fas fa-check-circle"></i> Mobil berhasil ditambahkan!
                        </div>
                    <?php elseif ($_GET['msg'] == 'updated'): ?>
                        <div class="message success">
                            <i class="fas fa-check-circle"></i> Mobil berhasil diperbarui!
                        </div>
                    <?php elseif ($_GET['msg'] == 'deleted'): ?>
                        <div class="message success">
                            <i class="fas fa-check-circle"></i> Mobil berhasil dihapus!
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($action == 'list'): ?>
                    <h2>Kelola Mobil</h2>
                    <a href="mobil.php?action=tambah" class="submit-btn" style="display: inline-block; margin-bottom: 1.5rem;">
                        <i class="fas fa-plus"></i> Tambah Mobil Baru
                    </a>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Nama Mobil</th>
                                    <th>Jenis</th>
                                    <th>Kapasitas</th>
                                    <th>Harga/Hari</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($mobils) > 0): ?>
                                    <?php foreach ($mobils as $index => $m): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td>
                                                <img src="../assets/images/<?php echo $m['gambar']; ?>"
                                                    alt="<?php echo $m['nama']; ?>"
                                                    style="width: 80px; height: 60px; object-fit: cover; border-radius: 6px;">
                                            </td>
                                            <td><?php echo $m['nama']; ?></td>
                                            <td><?php echo $m['jenis']; ?></td>
                                            <td><?php echo $m['kapasitas']; ?> orang</td>
                                            <td>Rp <?php echo number_format($m['harga_per_hari'], 0, ',', '.'); ?></td>
                                            <td>
                                                <span style="padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.875rem;
                                                  background-color: <?php echo $m['status'] == 'tersedia' ? '#d1fae5' : '#fee2e2'; ?>;
                                                  color: <?php echo $m['status'] == 'tersedia' ? '#065f46' : '#991b1b'; ?>;">
                                                    <?php echo $m['status']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="mobil.php?action=edit&id=<?php echo $m['id']; ?>" class="btn-edit">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                                                        <button type="submit" name="hapus" class="btn-delete"
                                                            onclick="return confirm('Yakin ingin menghapus mobil ini?')">
                                                            <i class="fas fa-trash"></i> Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" style="text-align: center; padding: 2rem;">
                                            Belum ada data mobil. <a href="mobil.php?action=tambah">Tambah mobil pertama</a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                <?php elseif ($action == 'tambah' || $action == 'edit'): ?>
                    <a href="mobil.php" class="back-link">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Mobil
                    </a>

                    <h2><?php echo $action == 'tambah' ? 'Tambah Mobil Baru' : 'Edit Mobil'; ?></h2>

                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $mobil['id'] ?? ''; ?>">

                        <div class="form-group">
                            <label class="form-label">Nama Mobil *</label>
                            <input type="text" name="nama" class="form-control"
                                value="<?php echo $mobil['nama'] ?? ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Jenis Mobil *</label>
                            <select name="jenis" class="form-control" required>
                                <option value="">Pilih Jenis</option>
                                <option value="standard" <?php echo isset($mobil['jenis']) && $mobil['jenis'] == 'standard' ? 'selected' : ''; ?>>Standard</option>
                                <option value="premium" <?php echo isset($mobil['jenis']) && $mobil['jenis'] == 'premium' ? 'selected' : ''; ?>>Premium</option>
                                <option value="executive" <?php echo isset($mobil['jenis']) && $mobil['jenis'] == 'executive' ? 'selected' : ''; ?>>Executive</option>
                                <option value="family" <?php echo isset($mobil['jenis']) && $mobil['jenis'] == 'family' ? 'selected' : ''; ?>>Family</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Kapasitas (orang) *</label>
                            <input type="number" name="kapasitas" class="form-control" min="1"
                                value="<?php echo $mobil['kapasitas'] ?? ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Harga Per Hari (Rp) *</label>
                            <input type="number" name="harga_per_hari" class="form-control" min="0"
                                value="<?php echo $mobil['harga_per_hari'] ?? ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Gambar</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                            <?php if (isset($mobil['gambar'])): ?>
                                <p style="margin-top: 0.5rem;">
                                    Gambar saat ini:
                                    <img src="../assets/images/<?php echo $mobil['gambar']; ?>"
                                        alt="Current" style="width: 100px; margin-left: 1rem;">
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4"><?php echo $mobil['deskripsi'] ?? ''; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-control" required>
                                <option value="tersedia" <?php echo isset($mobil['status']) && $mobil['status'] == 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                                <option value="disewa" <?php echo isset($mobil['status']) && $mobil['status'] == 'disewa' ? 'selected' : ''; ?>>Disewa</option>
                            </select>
                        </div>

                        <button type="submit" name="<?php echo $action == 'tambah' ? 'tambah' : 'edit'; ?>" class="submit-btn">
                            <i class="fas fa-save"></i> <?php echo $action == 'tambah' ? 'Simpan Mobil' : 'Update Mobil'; ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>

</html>