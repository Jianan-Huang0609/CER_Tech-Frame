<?php
// api/modules/update.php - 更新模块

require_once '../Database.php';

$database = new Database();
$db = $database->getConnection();

// 获取PUT数据
$data = json_decode(file_get_contents("php://input"), true);
$module_id = $_GET['id'] ?? null;

if (!$module_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Module ID is required']);
    exit;
}

try {
    $query = "UPDATE modules SET 
              title = :title,
              icon = :icon,
              category = :category,
              summary = :summary,
              content = :content,
              metrics = :metrics,
              team = :team,
              order_index = :order_index
              WHERE id = :id";
    
    $stmt = $db->prepare($query);
    
    $metrics = json_encode($data['metrics'] ?? []);
    $team = json_encode($data['team'] ?? []);
    
    $stmt->bindParam(':id', $module_id);
    $stmt->bindParam(':title', $data['title']);
    $stmt->bindParam(':icon', $data['icon']);
    $stmt->bindParam(':category', $data['category']);
    $stmt->bindParam(':summary', $data['summary']);
    $stmt->bindParam(':content', $data['content']);
    $stmt->bindParam(':metrics', $metrics);
    $stmt->bindParam(':team', $team);
    $stmt->bindParam(':order_index', $data['order_index']);
    
    $stmt->execute();
    
    // 保存版本历史
    $version_query = "INSERT INTO versions (module_id, content, changed_by, change_type) 
                      VALUES (:module_id, :content, :changed_by, 'update')";
    $version_stmt = $db->prepare($version_query);
    $version_stmt->bindParam(':module_id', $module_id);
    $version_stmt->bindParam(':content', $data['content']);
    $version_stmt->bindParam(':changed_by', $data['changed_by'] ?? 'anonymous');
    $version_stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Module updated successfully'
    ]);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>