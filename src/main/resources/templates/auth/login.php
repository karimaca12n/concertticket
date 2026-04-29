<?php
require_once '../config/api.php';

if (isLoggedIn()) {
    header('Location: ../index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $response = apiRequest('POST', '/api/users/login', [
        'email' => $email,
        'password' => $password
    ], false);
    
    // Debug: tampilkan response
    // echo "<pre>"; print_r($response); echo "</pre>"; exit;
    
    if ($response['success'] && isset($response['data']['token'])) {
        // Simpan data user ke session
        $_SESSION['token'] = $response['data']['token'];
        $_SESSION['user_id'] = $response['data']['userId'] ?? 0;
        $_SESSION['username'] = $response['data']['username'] ?? 'User';
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $response['data']['role'] ?? 'ROLE_USER';
        
        // Redirect berdasarkan role
        if ($_SESSION['role'] === 'ROLE_ADMIN') {
            header('Location: ../admin/orders.php');
        } else {
            header('Location: ../guest/index.php');
        }
        exit();
    } else {
        $error = $response['data']['message'] ?? $response['data']['error'] ?? 'Login failed. Please check your credentials.';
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
    <title>Login - Concert Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Login</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Login</button>
                            <a href="../guest/index.php" class="btn btn-secondary">Kembali</a>
                        </form>
                        
                        <div class="mt-3">
                            <p>Belum punya akun? <a href="register.php">Daftar disini</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>