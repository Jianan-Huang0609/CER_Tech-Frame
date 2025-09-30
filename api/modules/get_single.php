<?php
// api/modules/get_single.php - 获取单个模块

require_once '../Database.php';

$database = new Database();
$db = $database->getConnection();

$module_id = $_GET['id'] ?? null;

if (!$module_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Module ID is required']);
    exit;
}

try {
    $query = "SELECT * FROM modules WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $module_id);
    $stmt->execute();
    
    $module = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$module) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Module not found']);
        exit;
    }
    
    // 解析JSON字段
    $module['metrics'] = json_decode($module['metrics'], true);
    $module['team'] = json_decode($module['team'], true);
    
    echo json_encode([
        'success' => true,
        'data' => $module
    ]);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>