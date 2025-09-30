<?php
// api/export/markdown.php - 导出为Markdown

require_once '../Database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // 获取所有模块
    $query = "SELECT * FROM modules ORDER BY order_index ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $modules = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    header('Content-Type: text/markdown; charset=utf-8');
    header('Content-Disposition: attachment; filename="cer_project_report.md"');
    
    echo "# CER项目管理报告\n\n";
    echo "生成时间: " . date('Y-m-d H:i:s') . "\n\n";
    
    foreach ($modules as $module) {
        $metrics = json_decode($module['metrics'], true);
        $team = json_decode($module['team'], true);
        
        echo "## " . $module['title'] . "\n\n";
        echo "**摘要:** " . $module['summary'] . "\n\n";
        
        if ($metrics) {
            echo "**指标:**\n";
            foreach ($metrics as $key => $value) {
                echo "- " . $key . ": " . $value . "\n";
            }
            echo "\n";
        }
        
        if ($team) {
            echo "**团队:** " . implode(', ', $team) . "\n\n";
        }
        
        if ($module['content']) {
            echo "**内容:**\n" . $module['content'] . "\n\n";
        }
        
        echo "---\n\n";
    }
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>