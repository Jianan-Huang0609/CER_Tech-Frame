<?php
// api/config.php

define('DB_HOST', 'localhost');
define('DB_NAME', 'cer_project');
define('DB_USER', 'root');          // XAMPP默认用户
define('DB_PASS', '');              // XAMPP默认密码为空
define('DB_CHARSET', 'utf8mb4');

// CORS设置（允许跨域）
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

// 处理OPTIONS预检请求
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
?>