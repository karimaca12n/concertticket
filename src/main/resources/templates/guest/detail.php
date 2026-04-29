<?php
require_once '../config/api.php';

$concertId = $_GET['id'] ?? 0;

// Ambil detail konser
$concertResponse = apiRequest('GET', "/api/concerts/{$concertId}", null, false);
$concert = $concertResponse['success'] ? $concertResponse['data'] : null;

if (!$concert) {
    redirectWithMessage('index.php', 'error', 'Konser tidak ditemukan');
    exit();
}

$success = '';
$error = '';

// Proses pembelian tiket
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $quantity = $_POST['quantity'] ?? 1;
    
    $response = apiRequest('POST', '/api/orders/buy', [
        'concertId' => $concertId,
        'quantity' => (int)$quantity
    ], true);
    
    if ($response['success']) {
        redirectWithMessage('../user/my-orders.php', 'success', 'Pembelian tiket berhasil!');
    } else {
        $error = $response['data']['message'] ?? $response['data']['error'] ?? 'Pembelian gagal';
        if (!$response['success']) {
            $error .= ' (HTTP ' . $response['status'] . ')';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($concert['concertName'] ?? 'Detail Konser'); ?> - Concert Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Concert Ticket</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="../user/my-orders.php">My Orders</a>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link text-light">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../auth/logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="../auth/login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <a href="index.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Konser</a>
        
        <?php displayFlashMessage(); ?>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title"><?php echo htmlspecialchars($concert['concertName'] ?? 'N/A'); ?></h2>
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <p><strong><i class="bi bi-person"></i> Artis:</strong><br>
                                <?php echo htmlspecialchars($concert['artist'] ?? 'Unknown Artist'); ?></p>
                                
                                <p><strong><i class="bi bi-calendar"></i> Tanggal:</strong><br>
                                <?php echo isset($concert['concertDate']) ? date('d F Y', strtotime($concert['concertDate'])) : 'TBA'; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong><i class="bi bi-geo-alt"></i> Lokasi:</strong><br>
                                <?php echo htmlspecialchars($concert['location'] ?? 'TBA'); ?></p>
                                
                                <p><strong><i class="bi bi-ticket"></i> Harga Tiket:</strong><br>
                                <span class="badge bg-success fs-6">Rp <?php echo isset($concert['ticketPrice']) ? number_format($concert['ticketPrice'], 0, ',', '.') : '0'; ?></span></p>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h5>Informasi</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Kursi Tersedia:</strong> 
                                    <span class="badge bg-<?php echo ($concert['availableSeat'] ?? 0) > 0 ? 'success' : 'danger'; ?>">
                                        <?php echo $concert['availableSeat'] ?? 0; ?> kursi
                                    </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Beli Tiket</h5>
                    </div>
                    <div class="card-body">
                        <?php if (isLoggedIn()): ?>
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                            <?php endif; ?>
                            
                            <?php if (($concert['availableSeat'] ?? 0) > 0): ?>
                                <form method="POST" action="">
                                    <div class="mb-3">
                                        <label for="quantity" class="form-label">Jumlah Tiket</label>
                                        <input type="number" class="form-control" id="quantity" name="quantity" 
                                               min="1" max="<?php echo min(10, $concert['availableSeat'] ?? 1); ?>" 
                                               value="1" required>
                                        <small class="text-muted">Maksimal: <?php echo min(10, $concert['availableSeat'] ?? 1); ?> tiket</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <p><strong>Total Harga:</strong> 
                                        <span id="totalPrice" class="text-success fw-bold">
                                            Rp <?php echo isset($concert['ticketPrice']) ? number_format($concert['ticketPrice'], 0, ',', '.') : '0'; ?>
                                        </span></p>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-cart-check"></i> Beli Sekarang
                                    </button>
                                </form>
                                
                                <script>
                                    document.getElementById('quantity').addEventListener('input', function() {
                                        var price = <?php echo $concert['ticketPrice'] ?? 0; ?>;
                                        var quantity = this.value;
                                        var total = price * quantity;
                                        document.getElementById('totalPrice').textContent = 'Rp ' + total.toLocaleString('id-ID');
                                    });
                                </script>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle"></i> Tiket sudah habis terjual.
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Silakan <a href="../auth/login.php">login</a> untuk membeli tiket.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>