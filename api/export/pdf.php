<?php
// api/export/pdf.php - 导出为PDF

require_once '../Database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // 获取所有模块
    $query = "SELECT * FROM modules ORDER BY order_index ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $modules = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 简单的HTML输出（实际项目中可以使用TCPDF等库）
    header('Content-Type: text/html; charset=utf-8');
    
    echo '<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>CER项目管理报告</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #333; border-bottom: 2px solid #333; }
        h2 { color: #666; margin-top: 30px; }
        .module { margin: 20px 0; padding: 15px; border: 1px solid #ddd; }
        .metrics { background: #f5f5f5; padding: 10px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>CER项目管理报告</h1>
    <p>生成时间: ' . date('Y-m-d H:i:s') . '</p>';
    
    foreach ($modules as $module) {
        $metrics = json_decode($module['metrics'], true);
        $team = json_decode($module['team'], true);
        
        echo '<div class="module">
            <h2>' . htmlspecialchars($module['title']) . '</h2>
            <p><strong>摘要:</strong> ' . htmlspecialchars($module['summary']) . '</p>';
            
        if ($metrics) {
            echo '<div class="metrics"><strong>指标:</strong> ';
            foreach ($metrics as $key => $value) {
                echo $key . ': ' . $value . '; ';
            }
            echo '</div>';
        }
        
        if ($team) {
            echo '<p><strong>团队:</strong> ' . implode(', ', $team) . '</p>';
        }
        
        echo '</div>';
    }
    
    echo '</body></html>';
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>