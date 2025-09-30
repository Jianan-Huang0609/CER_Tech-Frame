<?php
// api/timelines/get.php - 获取时间线

require_once '../Database.php';

$database = new Database();
$db = $database->getConnection();

try {
    $query = "SELECT * FROM timelines ORDER BY start_date ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $timelines = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 解析JSON字段
    foreach ($timelines as &$timeline) {
        $timeline['tasks'] = json_decode($timeline['tasks'], true);
    }
    
    echo json_encode([
        'success' => true,
        'data' => $timelines
    ]);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>