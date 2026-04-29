<?php
require_once '../config/api.php';

// Check login
if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit();
}

// Ambil data order dari API
$ordersResponse = apiRequest('GET', '/api/orders/my', null, true);
$orders = [];

if ($ordersResponse['success'] && is_array($ordersResponse['data'])) {
    $orders = $ordersResponse['data'];
}

// Debug: tampilkan response jika perlu
// echo "<pre>"; print_r($ordersResponse); echo "</pre>";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Concert Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../guest/index.php">Concert Ticket</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../guest/index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="my-orders.php">My Orders</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link text-light">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../auth/logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <h2 class="mb-4">Pesanan Saya</h2>
        
        <?php displayFlashMessage(); ?>
        
        <?php if (!$ordersResponse['success']): ?>
            <div class="alert alert-warning">
                Gagal memuat data pesanan. 
                <?php if (isset($ordersResponse['data']['message'])): ?>
                    Error: <?php echo htmlspecialchars($ordersResponse['data']['message']); ?>
                <?php else: ?>
                    Silakan coba lagi nanti.
                <?php endif; ?>
            </div>
        <?php elseif (empty($orders)): ?>
            <div class="alert alert-info">
                Anda belum memiliki pesanan. <a href="../guest/index.php">Lihat konser tersedia</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Order</th>
                            <th>Konser</th>
                            <th>Tanggal Konser</th>
                            <th>Jumlah Tiket</th>
                            <th>Total Harga</th>
                            <th>Tanggal Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <?php 
                                $concert = $order['concert'] ?? [];
                                $totalPrice = ($order['quantity'] ?? 0) * ($concert['ticketPrice'] ?? 0);
                            ?>
                            <tr>
                                <td>#<?php echo str_pad($order['id'] ?? 0, 6, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo htmlspecialchars($concert['concertName'] ?? 'N/A'); ?></td>
                                <td>
                                    <?php if (isset($concert['concertDate'])): ?>
                                        <?php echo date('d F Y', strtotime($concert['concertDate'])); ?>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $order['quantity'] ?? 0; ?></td>
                                <td>Rp <?php echo number_format($totalPrice, 0, ',', '.'); ?></td>
                                <td>
                                    <?php if (isset($order['orderDate'])): ?>
                                        <?php echo date('d F Y H:i', strtotime($order['orderDate'])); ?>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>