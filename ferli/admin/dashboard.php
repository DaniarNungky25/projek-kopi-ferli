<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) {
    header('Location: login.php');
    exit();
}
// admin/dashboard.php
include 'header.php';
include '../koneksi.php';

// Hitung Statistik Sederhana
$total_menu = $koneksi->query("SELECT COUNT(*) as total FROM menu")->fetch_assoc()['total'];
$total_ulasan = $koneksi->query("SELECT COUNT(*) as total FROM ulasan")->fetch_assoc()['total'];
?>

<style>
    /* Modifikasi warna background kartu */
    .card-orange {
        background-color: #f491e2ff; /* oranye */
        color: white;
    }
    .card-purple {
        background-color: #7bc6ffff; /* ungu */
        color: white;
    }
    /* Hover efek untuk link */
    a.text-white:hover {
        text-decoration: underline;
        color: #ffd54f;
    }
    /* Styling tambahan untuk paragraf */
    p.welcome-text {
        font-size: 1.1rem;
        margin-bottom: 1rem;
    }
</style>

<h1 class="h2">Dashboard</h1>
<p class="welcome-text">Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['username'])?></strong>.</p>
<hr>

<div class="row"> 
    <div class="col-md-6 mb-4">
        <div class="card card-orange">
            <div class="card-body">
                <h5 class="card-title">Total Menu</h5>
                <p class="card-text h1"><?php echo $total_menu ?></p>
                <a href="menu.php" class="text-white">Lihat Detail &raquo;</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card card-purple">
            <div class="card-body">
                <h5 class="card-title">Total Ulasan Pelanggan</h5>
                <p class="card-text h1"><?php echo $total_ulasan ?></p>
                <a href="ulasan.php" class="text-white">Lihat Detail &raquo;</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>