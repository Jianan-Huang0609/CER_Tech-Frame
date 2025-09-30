<?php
// api/timelines/update.php - 更新时间线

require_once '../Database.php';

$database = new Database();
$db = $database->getConnection();

// 获取PUT数据
$data = json_decode(file_get_contents("php://input"), true);
$timeline_id = $_GET['id'] ?? null;

if (!$timeline_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Timeline ID is required']);
    exit;
}

try {
    $query = "UPDATE timelines SET 
              phase = :phase,
              start_date = :start_date,
              end_date = :end_date,
              tasks = :tasks
              WHERE id = :id";
    
    $stmt = $db->prepare($query);
    
    $tasks = json_encode($data['tasks'] ?? []);
    
    $stmt->bindParam(':id', $timeline_id);
    $stmt->bindParam(':phase', $data['phase']);
    $stmt->bindParam(':start_date', $data['start_date']);
    $stmt->bindParam(':end_date', $data['end_date']);
    $stmt->bindParam(':tasks', $tasks);
    
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Timeline updated successfully'
    ]);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>