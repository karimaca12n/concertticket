<?php
require_once 'config/api.php';

echo "<h1>API Debug Console</h1>";
echo "<p>API Base URL: " . API_BASE_URL . "</p>";

echo "<h3>Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<hr><h3>Testing Endpoints:</h3>";

// Test 1: Get concerts
echo "<h4>1. GET /api/concerts</h4>";
$response1 = apiRequest('GET', '/api/concerts', null, false);
echo "<pre>";
print_r($response1);
echo "</pre>";

// Test 2: Login
echo "<h4>2. POST /api/users/login</h4>";
$response2 = apiRequest('POST', '/api/users/login', [
    'email' => 'admin@example.com',
    'password' => 'password123'
], false);
echo "<pre>";
print_r($response2);
echo "</pre>";

// Test 3: Register
echo "<h4>3. POST /api/users/register</h4>";
$random = rand(1000, 9999);
$response3 = apiRequest('POST', '/api/users/register', [
    'username' => 'testuser' . $random,
    'email' => 'test' . $random . '@test.com',
    'password' => 'password123'
], false);
echo "<pre>";
print_r($response3);
echo "</pre>";

// Test 4: Get orders (if logged in)
if (isset($_SESSION['token'])) {
    echo "<h4>4. GET /api/orders/my (with auth)</h4>";
    $response4 = apiRequest('GET', '/api/orders/my', null, true);
    echo "<pre>";
    print_r($response4);
    echo "</pre>";
    
    echo "<h4>5. GET /api/orders/admin (with auth)</h4>";
    $response5 = apiRequest('GET', '/api/orders/admin', null, true);
    echo "<pre>";
    print_r($response5);
    echo "</pre>";
}

echo "<hr><h3>PHP Info:</h3>";
echo "PHP Version: " . phpversion() . "<br>";
echo "CURL Enabled: " . (function_exists('curl_version') ? 'Yes' : 'No') . "<br>";
if (function_exists('curl_version')) {
    $curl_info = curl_version();
    echo "CURL Version: " . $curl_info['version'] . "<br>";
}
?>