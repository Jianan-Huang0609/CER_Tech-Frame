<?php
// api/modules/create.php - 创建新模块

require_once '../Database.php';

$database = new Database();
$db = $database->getConnection();

// 获取POST数据
$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['title'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Title is required']);
    exit;
}

try {
    $query = "INSERT INTO modules (id, title, icon, category, summary, content, metrics, team, order_index) 
              VALUES (:id, :title, :icon, :category, :summary, :content, :metrics, :team, :order_index)";
    
    $stmt = $db->prepare($query);
    
    $id = $data['id'] ?? 'module_' . uniqid();
    $metrics = json_encode($data['metrics'] ?? []);
    $team = json_encode($data['team'] ?? []);
    
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':title', $data['title']);
    $stmt->bindParam(':icon', $data['icon']);
    $stmt->bindParam(':category', $data['category']);
    $stmt->bindParam(':summary', $data['summary']);
    $stmt->bindParam(':content', $data['content']);
    $stmt->bindParam(':metrics', $metrics);
    $stmt->bindParam(':team', $team);
    $stmt->bindParam(':order_index', $data['order_index']);
    
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Module created successfully',
        'id' => $id
    ]);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>