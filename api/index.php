<?php
// api/index.php

require_once 'config.php';
require_once 'Database.php';

// 解析请求路径
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = dirname($_SERVER['SCRIPT_NAME']);
$path = str_replace($script_name, '', $request_uri);
$path = trim($path, '/');
$path_parts = explode('/', $path);

// 路由逻辑
$resource = $path_parts[0] ?? 'modules';
$action = $_SERVER['REQUEST_METHOD'];

// 根据资源和方法路由到对应文件
switch($resource) {
    case 'modules':
        if ($action === 'GET' && !isset($path_parts[1])) {
            require 'modules/get.php';
        } elseif ($action === 'GET' && isset($path_parts[1])) {
            require 'modules/get_single.php';
        } elseif ($action === 'POST') {
            require 'modules/create.php';
        } elseif ($action === 'PUT') {
            require 'modules/update.php';
        } elseif ($action === 'DELETE') {
            require 'modules/delete.php';
        }
        break;
        
    case 'timelines':
        if ($action === 'GET') {
            require 'timelines/get.php';
        } elseif ($action === 'PUT') {
            require 'timelines/update.php';
        }
        break;
        
    case 'export':
        if (isset($path_parts[1])) {
            $export_type = $path_parts[1];
            if ($export_type === 'pdf') {
                require 'export/pdf.php';
            } elseif ($export_type === 'markdown') {
                require 'export/markdown.php';
            }
        }
        break;
        
    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Endpoint not found']);
}
?>