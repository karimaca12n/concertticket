<?php
require_once '../config/api.php';

// Ambil data konser dari API
$concertsResponse = apiRequest('GET', '/api/concerts', null, false);
$concerts = [];

if ($concertsResponse['success'] && is_array($concertsResponse['data'])) {
    $concerts = $concertsResponse['data'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konser - Concert Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Concert Ticket</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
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
                        <li class="nav-item">
                            <a class="nav-link" href="../auth/register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <h2 class="mb-4">Daftar Konser</h2>
        
        <?php displayFlashMessage(); ?>
        
        <?php if (!$concertsResponse['success']): ?>
            <div class="alert alert-warning">
                Gagal memuat data konser. 
                <?php if (isset($concertsResponse['data']['message'])): ?>
                    Error: <?php echo htmlspecialchars($concertsResponse['data']['message']); ?>
                <?php elseif (isset($concertsResponse['data'])): ?>
                    Response: <?php echo htmlspecialchars(json_encode($concertsResponse['data'])); ?>
                <?php else: ?>
                    Unknown error
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <?php if (empty($concerts)): ?>
                <div class="col-12">
                    <div class="alert alert-info">Tidak ada konser tersedia saat ini.</div>
                </div>
            <?php else: ?>
                <?php foreach ($concerts as $concert): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($concert['concertName'] ?? $concert['name'] ?? 'N/A'); ?></h5>
                                <p class="card-text">
                                    <i class="bi bi-person"></i> 
                                    <?php echo htmlspecialchars($concert['artist'] ?? 'Unknown Artist'); ?><br>
                                    <i class="bi bi-calendar"></i> 
                                    <?php echo isset($concert['concertDate']) ? date('d F Y', strtotime($concert['concertDate'])) : 'TBA'; ?><br>
                                    <i class="bi bi-geo-alt"></i> 
                                    <?php echo htmlspecialchars($concert['location'] ?? 'TBA'); ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-success">
                                        Rp <?php echo isset($concert['ticketPrice']) ? number_format($concert['ticketPrice'], 0, ',', '.') : '0'; ?>
                                    </span>
                                    <span class="badge bg-info">
                                        <?php echo $concert['availableSeat'] ?? 0; ?> kursi tersedia
                                    </span>
                                </div>
                                <div class="mt-3">
                                    <a href="detail.php?id=<?php echo $concert['id'] ?? 0; ?>" class="btn btn-primary btn-sm w-100">
                                        Detail & Beli Tiket
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>