<?php
// api/modules/get.php - 获取所有模块

require_once '../Database.php';

$database = new Database();
$db = $database->getConnection();

try {
    $query = "SELECT * FROM modules ORDER BY order_index ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $modules = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 解析JSON字段
    foreach ($modules as &$module) {
        $module['metrics'] = json_decode($module['metrics'], true);
        $module['team'] = json_decode($module['team'], true);
    }
    
    echo json_encode([
        'success' => true,
        'data' => $modules
    ]);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>