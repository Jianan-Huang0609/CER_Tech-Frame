<?php
// api/modules/delete.php - 删除模块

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
    // 先删除相关版本历史
    $version_query = "DELETE FROM versions WHERE module_id = :module_id";
    $version_stmt = $db->prepare($version_query);
    $version_stmt->bindParam(':module_id', $module_id);
    $version_stmt->execute();
    
    // 删除模块
    $query = "DELETE FROM modules WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $module_id);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Module not found']);
        exit;
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Module deleted successfully'
    ]);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>