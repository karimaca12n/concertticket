<?php
require_once '../config/api.php';

// Check admin login
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../auth/login.php');
    exit();
}

// Ambil semua order dari API
$ordersResponse = apiRequest('GET', '/api/orders/admin', null, true);
$orders = [];

if ($ordersResponse['success'] && is_array($ordersResponse['data'])) {
    $orders = $ordersResponse['data'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Orders Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../guest/index.php">Concert Ticket Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../guest/index.php">View Site</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="orders.php">Orders</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link text-light">Admin: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../auth/logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <h2 class="mb-4">Order Management</h2>
        
        <?php displayFlashMessage(); ?>
        
        <?php if (!$ordersResponse['success']): ?>
            <div class="alert alert-danger">
                Gagal memuat data orders. 
                <?php if (isset($ordersResponse['data']['message'])): ?>
                    Error: <?php echo htmlspecialchars($ordersResponse['data']['message']); ?>
                <?php endif; ?>
            </div>
        <?php elseif (empty($orders)): ?>
            <div class="alert alert-info">Tidak ada order ditemukan.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Konser</th>
                            <th>Tanggal Konser</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Total</th>
                            <th>Tanggal Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <?php 
                                $user = $order['user'] ?? [];
                                $concert = $order['concert'] ?? [];
                                $totalPrice = ($order['quantity'] ?? 0) * ($concert['ticketPrice'] ?? 0);
                            ?>
                            <tr>
                                <td>#<?php echo str_pad($order['id'] ?? 0, 6, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo htmlspecialchars($user['username'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($concert['concertName'] ?? 'N/A'); ?></td>
                                <td>
                                    <?php if (isset($concert['concertDate'])): ?>
                                        <?php echo date('d F Y', strtotime($concert['concertDate'])); ?>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $order['quantity'] ?? 0; ?></td>
                                <td>Rp <?php echo isset($concert['ticketPrice']) ? number_format($concert['ticketPrice'], 0, ',', '.') : '0'; ?></td>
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