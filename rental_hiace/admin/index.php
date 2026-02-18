<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

// Get statistics
$stmt = $conn->query("SELECT COUNT(*) as total FROM mobil");
$total_mobil = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM testimoni");
$total_testimoni = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Rental Hiace</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark) 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 3rem;
        }

        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 2rem;
            min-height: calc(100vh - 200px);
        }

        .admin-sidebar {
            background: white;
            border-radius: 10px;
            padding: 2rem;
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--secondary-blue) 0%, var(--primary-blue) 100%);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .logout-btn {
            background-color: #dc2626;
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #b91c1c;
        }

        .admin-welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
    </style>
</head>

<body>
    <div class="admin-header">
        <div class="container">
            <h1><i class="fas fa-user-shield"></i> Admin Dashboard</h1>
            <p>Selamat datang, <?php echo $_SESSION['admin_nama']; ?>!</p>
        </div>
    </div>

    <div class="container">
        <div class="admin-container">
            <div class="admin-sidebar">
                <ul>
                    <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="mobil.php"><i class="fas fa-car"></i> Kelola Mobil</a></li>
                    <li><a href="testimoni.php"><i class="fas fa-comments"></i> Kelola Testimoni</a></li>
                    <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Lihat Website</a></li>
                    <li><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>

            <div class="admin-main">
                <div class="admin-welcome">
                    <h2>Dashboard Overview</h2>
                    <span><?php echo date('d F Y'); ?></span>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $total_mobil; ?></div>
                        <div>Total Mobil</div>
                        <i class="fas fa-car" style="font-size: 2rem; margin-top: 1rem;"></i>
                    </div>

                    <div class="stat-card">
                        <div class="stat-number"><?php echo $total_testimoni; ?></div>
                        <div>Total Testimoni</div>
                        <i class="fas fa-comments" style="font-size: 2rem; margin-top: 1rem;"></i>
                    </div>
                </div>

                <h3>Quick Actions</h3>
                <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                    <a href="mobil.php?action=tambah" class="cta-button" style="padding: 1rem 2rem;">
                        <i class="fas fa-plus"></i> Tambah Mobil
                    </a>
                    <a href="testimoni.php" class="cta-button" style="padding: 1rem 2rem; background-color: var(--secondary-blue);">
                        <i class="fas fa-comment-medical"></i> Tambah Testimoni
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>