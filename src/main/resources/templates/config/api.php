<?php
// src/main/resources/templates/config/api.php
session_start();

// ============================================
// KONFIGURASI API - PORT 8010
// ============================================
define('API_BASE_URL', 'http://localhost:8010');
define('API_TIMEOUT', 30);

// ============================================
// FUNGSI UTAMA API REQUEST
// ============================================
function apiRequest($method, $endpoint, $data = null, $requiresAuth = false)
{
    $url = API_BASE_URL . $endpoint;
    
    // Debug log
    error_log("API Request: {$method} {$url}");
    
    $headers = [
        'Content-Type: application/json',
        'Accept: application/json'
    ];

    // Tambahkan token JWT jika diperlukan
    if ($requiresAuth && isset($_SESSION['token'])) {
        $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
        error_log("Adding Auth token: " . substr($_SESSION['token'], 0, 20) . "...");
    }

    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, API_TIMEOUT);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    // Untuk development - disable SSL verify
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    switch ($method) {
        case 'POST':
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data) {
                $jsonData = json_encode($data);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
                error_log("POST Data: " . $jsonData);
            }
            break;
        case 'PUT':
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            if ($data) {
                $jsonData = json_encode($data);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
            }
            break;
        case 'DELETE':
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
            break;
        default:
            if ($data && is_array($data)) {
                $url = sprintf("%s?%s", $url, http_build_query($data));
                curl_setopt($ch, CURLOPT_URL, $url);
            }
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        error_log("CURL Error: " . $error);
        return [
            'error' => true, 
            'message' => 'Koneksi gagal ke API: ' . $error,
            'status' => 0
        ];
    }
    
    curl_close($ch);
    
    // Log response
    error_log("API Response - URL: {$url}, Status: {$httpCode}");
    
    $result = json_decode($response, true);
    
    return [
        'status' => $httpCode,
        'data' => $result,
        'success' => $httpCode >= 200 && $httpCode < 300,
        'raw' => $response
    ];
}

// ============================================
// HELPER FUNCTIONS
// ============================================
function redirectWithMessage($url, $type, $message)
{
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    header('Location: ' . $url);
    exit();
}

function displayFlashMessage()
{
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'] ?? 'info';
        $message = $_SESSION['flash_message'];
        
        $typeClass = '';
        switch($type) {
            case 'success': $typeClass = 'success'; break;
            case 'error': $typeClass = 'danger'; break;
            case 'warning': $typeClass = 'warning'; break;
            default: $typeClass = 'info';
        }
        
        echo '<div class="alert alert-' . $typeClass . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($message);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';
        
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
    }
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']) && isset($_SESSION['token']);
}

function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'ROLE_ADMIN';
}

function isUser()
{
    return isset($_SESSION['role']) && ($_SESSION['role'] === 'ROLE_USER' || $_SESSION['role'] === 'ROLE_ADMIN');
}

// ============================================
// FUNCTION UNTUK MENAMPILKAN ERROR
// ============================================
function displayError($message)
{
    echo '<div class="alert alert-danger">';
    echo htmlspecialchars($message);
    echo '</div>';
}
?>