# CER项目管理平台 - XAMPP快速部署方案

## 一、为什么选择XAMPP？

### ✅ 优势
- **零配置**：一键安装Apache + MySQL + PHP
- **快速启动**：5分钟内可以运行起来
- **简单易用**：可视化管理界面（phpMyAdmin）
- **跨平台**：Windows/Mac/Linux都支持
- **无需Docker**：不需要容器化知识

### 📦 XAMPP包含组件
- **Apache**：Web服务器（托管前端HTML/JS）
- **MySQL**：数据库
- **PHP**：后端语言
- **phpMyAdmin**：数据库管理工具

---

## 二、技术栈调整（基于XAMPP）

### 原方案 vs XAMPP方案对比

| 组件 | 原方案 | XAMPP方案 | 优势 |
|------|--------|-----------|------|
| 前端 | React + Node.js | 纯HTML/JS/CSS 或 简化的React | 无需编译，直接刷新 |
| 后端 | FastAPI(Python) | PHP | XAMPP原生支持 |
| 数据库 | PostgreSQL | MySQL | XAMPP自带 |
| 部署 | Docker + Nginx | XAMPP一键启动 | 零配置 |

### 推荐技术栈（XAMPP版）

```
前端：
  - 原生HTML/CSS/JavaScript（最快）
  或
  - Vue.js CDN版本（无需编译）
  
后端：
  - PHP 8.x
  - Slim Framework（轻量级路由框架）
  
数据库：
  - MySQL 8.0
  
样式：
  - Tailwind CSS（CDN版本）
  - 或纯CSS（极简黑白风格）
```

---

## 三、项目目录结构（XAMPP版）

### 3.1 文件组织

```
C:/xampp/htdocs/cer-project/    ← XAMPP的htdocs目录
│
├── index.html                   ← 主页面
├── assets/
│   ├── css/
│   │   └── style.css           ← 黑白风格样式
│   ├── js/
│   │   ├── app.js              ← 主应用逻辑
│   │   ├── api.js              ← API调用封装
│   │   └── editor.js           ← 编辑器功能
│   └── images/
│
├── api/                         ← 后端PHP接口
│   ├── index.php               ← API路由入口
│   ├── config.php              ← 数据库配置
│   ├── Database.php            ← 数据库连接类
│   ├── modules/
│   │   ├── get.php            ← 获取模块列表
│   │   ├── create.php         ← 创建模块
│   │   ├── update.php         ← 更新模块
│   │   └── delete.php         ← 删除模块
│   ├── timelines/
│   │   ├── get.php
│   │   └── update.php
│   └── export/
│       ├── pdf.php
│       └── markdown.php
│
├── database/
│   └── schema.sql              ← 数据库建表脚本
│
└── README.md
```

### 3.2 访问地址

```
前端：http://localhost/cer-project/
后端API：http://localhost/cer-project/api/
数据库管理：http://localhost/phpmyadmin/
```

---

## 四、数据库设计（MySQL版）

### 4.1 建表SQL脚本

```sql
-- database/schema.sql

-- 创建数据库
CREATE DATABASE IF NOT EXISTS cer_project 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE cer_project;

-- 1. 模块表
CREATE TABLE modules (
    id VARCHAR(50) PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    icon VARCHAR(10),
    category VARCHAR(50),
    summary TEXT,
    content TEXT,
    metrics JSON,
    team JSON,
    order_index INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. 时间线表
CREATE TABLE timelines (
    id VARCHAR(50) PRIMARY KEY,
    phase VARCHAR(100) NOT NULL,
    start_date DATE,
    end_date DATE,
    tasks JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. 版本历史表
CREATE TABLE versions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    module_id VARCHAR(50),
    content TEXT,
    changed_by VARCHAR(50),
    change_type VARCHAR(20),
    diff JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. 用户表（可选）
CREATE TABLE users (
    id VARCHAR(50) PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role VARCHAR(20) DEFAULT 'viewer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 插入初始数据
INSERT INTO modules (id, title, icon, category, summary, metrics, team, order_index) VALUES
('module_1', '第一、二、三、五、六、七、八章节', '📄', '基础章节', 
 '固定特征正则抽取 + Hardcode写死 + Json框架',
 '{"accuracy": "100%", "speed": "<5秒", "tech": "python-docx"}',
 '["HJN"]', 1),

('module_2', '第四章节 2.1 对标表', '📊', '对比分析',
 '智能差异性分析 + 规则映射',
 '{"accuracy": "≥85%", "speed": "<10秒", "coverage": "≥80%"}',
 '["HJN", "ZXH"]', 2),

('module_3', '第四章节 2.2.1+2.2.2 LLM核心', '🤖', 'LLM推理',
 'LLM理解指令 → 调用模块 → 输出reasoning',
 '{"success_rate": "≥95%", "response_time": "<30秒"}',
 '["XZR", "HJN"]', 3);

-- 插入时间线数据
INSERT INTO timelines (id, phase, start_date, end_date, tasks) VALUES
('timeline_1', 'Phase 1: MVP', '2024-10-15', '2024-10-31',
 '[{"name": "核心解析模块开发", "status": "in_progress"}]'),
 
('timeline_2', 'Phase 2: 完整功能', '2024-11-01', '2024-11-15',
 '[{"name": "Chatbot系统", "status": "pending"}]'),
 
('timeline_3', 'Phase 3: UI交付', '2024-11-16', '2024-11-27',
 '[{"name": "界面开发", "status": "pending"}]');
```

---

## 五、后端API实现（PHP版）

### 5.1 数据库配置

```php
<?php
// api/config.php

define('DB_HOST', 'localhost');
define('DB_NAME', 'cer_project');
define('DB_USER', 'root');          // XAMPP默认用户
define('DB_PASS', '');              // XAMPP默认密码为空
define('DB_CHARSET', 'utf8mb4');

// CORS设置（允许跨域）
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

// 处理OPTIONS预检请求
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
?>
```

### 5.2 数据库连接类

```php
<?php
// api/Database.php

class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $conn;

    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->exec("set names utf8mb4");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => 'Database connection failed: ' . $e->getMessage()
            ]);
            exit;
        }
        
        return $this->conn;
    }
}
?>
```

### 5.3 API路由入口

```php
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
```

### 5.4 模块管理接口

```php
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
```

```php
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
```

```php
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
```

---

## 六、前端实现（纯JavaScript版）

### 6.1 主页面HTML

```html
<!-- index.html -->
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CER项目管理平台</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- 侧边栏 -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h1>CER项目</h1>
            <p>自动化生成系统</p>
        </div>
        <nav class="nav-menu">
            <div class="nav-item active" data-page="overview">项目概览</div>
            <div class="nav-item" data-page="timeline">时间线</div>
            <div class="nav-item" data-page="modules">模块管理</div>
            <div class="nav-item" data-page="architecture">技术架构</div>
            <div class="nav-item" data-page="quality">质量保证</div>
        </nav>
    </div>

    <!-- 主内容区 -->
    <div class="main-content">
        <header class="header">
            <h1 id="page-title">项目概览</h1>
            <div class="header-actions">
                <button class="btn btn-secondary" onclick="exportData('pdf')">导出PDF</button>
                <button class="btn btn-primary" onclick="toggleEditMode()">编辑模式</button>
            </div>
        </header>

        <div id="content-area">
            <!-- 动态加载内容 -->
        </div>
    </div>

    <!-- 编辑器模态框 -->
    <div id="editor-modal" class="modal hidden">
        <div class="modal-content">
            <div class="modal-header">
                <h2>编辑模块</h2>
                <button onclick="closeEditor()">&times;</button>
            </div>
            <div class="modal-body">
                <input type="text" id="edit-title" placeholder="标题">
                <textarea id="edit-content" placeholder="内容（支持Markdown）"></textarea>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeEditor()">取消</button>
                <button class="btn btn-primary" onclick="saveModule()">保存</button>
            </div>
        </div>
    </div>

    <script src="assets/js/api.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
```

### 6.2 样式文件（黑白极简风格）

```css
/* assets/css/style.css */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'PingFang SC', sans-serif;
    background: #ffffff;
    color: #1a1a1a;
    line-height: 1.6;
}

/* 侧边栏 */
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 260px;
    height: 100vh;
    background: #000000;
    color: #ffffff;
    padding: 30px 0;
    overflow-y: auto;
}

.sidebar-header {
    padding: 0 25px 30px 25px;
    border-bottom: 1px solid #333;
}

.sidebar-header h1 {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 5px;
}

.sidebar-header p {
    font-size: 12px;
    color: #999;
}

.nav-menu {
    margin-top: 20px;
}

.nav-item {
    padding: 12px 25px;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 14px;
    color: #999;
    border-left: 3px solid transparent;
}

.nav-item:hover {
    background: #1a1a1a;
    color: #ffffff;
}

.nav-item.active {
    background: #1a1a1a;
    color: #ffffff;
    border-left-color: #ffffff;
}

/* 主内容区 */
.main-content {
    margin-left: 260px;
    padding: 40px 60px;
}

.header {
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 2px solid #000000;
}

.header h1 {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 15px;
}

.header-actions {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

/* 按钮 */
.btn {
    padding: 10px 24px;
    border: none;
    font-size: 14px;
    cursor: pointer;
    border-radius: 4px;
    transition: all 0.2s;
}

.btn-primary {
    background: #000000;
    color: #ffffff;
}

.btn-primary:hover {
    background: #333333;
}

.btn-secondary {
    background: #ffffff;
    color: #000000;
    border: 1px solid #000000;
}

.btn-secondary:hover {
    background: #f5f5f5;
}

/* 模块卡片 */
.module-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
    margin-top: 30px;
}

.module-card {
    background: #ffffff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 24px;
    transition: all 0.2s;
}

.module-card:hover {
    border-color: #000000;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.module-card h3 {
    font-size: 18px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.module-card .summary {
    color: #666;
    font-size: 14px;
    margin-bottom: 15px;
}

.module-card .metrics {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 15px;
}

.metric-tag {
    background: #f5f5f5;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 12px;
    color: #666;
}

.team-tag {
    background: #000000;
    color: #ffffff;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 12px;
    margin-top: 10px;
    display: inline-block;
}

/* 模态框 */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
}

.modal.visible {
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-content {
    background: #ffffff;
    width: 90%;
    max-width: 800px;
    border-radius: 8px;
    overflow: hidden;
}

.modal-header {
    padding: 20px;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-body {
    padding: 20px;
}

.modal-body input,
.modal-body textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    font-size: 14px;
    margin-bottom: 15px;
}

.modal-body textarea {
    min-height: 300px;
    font-family: monospace;
}

.modal-footer {
    padding: 20px;
    border-top: 1px solid #e0e0e0;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.hidden {
    display: none !important;
}
```

### 6.3 API调用封装

```javascript
// assets/js/api.js

const API_BASE = '/cer-project/api';

const API = {
    // 获取所有模块
    async getModules() {
        const response = await fetch(`${API_BASE}/modules`);
        return await response.json();
    },

    // 获取单个模块
    async getModule(id) {
        const response = await fetch(`${API_BASE}/modules?id=${id}`);
        return await response.json();
    },

    // 创建模块
    async createModule(data) {
        const response = await fetch(`${API_BASE}/modules`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });
        return await response.json();
    },

    // 更新模块
    async updateModule(id, data) {
        const response = await fetch(`${API_BASE}/modules?id=${id}`, {
            method: 'PUT',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data)
        });
        return await response.json();
    },

    // 删除模块
    async deleteModule(id) {
        const response = await fetch(`${API_BASE}/modules?id=${id}`, {
            method: 'DELETE'
        });
        return await response.json();
    },

    // 获取时间线
    async getTimelines() {
        const response = await fetch(`${API_BASE}/timelines`);
        return await response.json();
    },

    // 导出数据
    async exportData(format) {
        window.open(`${API_BASE}/export/${format}`, '_blank');
    }
};
```

### 6.4 主应用逻辑

```javascript
// assets/js/app.js

let currentModules = [];
let editMode = false;
let currentEditId = null;

// 初始化
document.addEventListener('DOMContentLoaded', () => {
    loadModules();
    setupNavigation();
});

// 设置导航
function setupNavigation() {
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(item => {
        item.addEventListener('click', () => {
            navItems.forEach(i => i.classList.remove('active'));
            item.classList.add('active');
            const page = item.getAttribute('data-page');
            loadPage(page);
        });
    });
}

// 加载页面
async function loadPage(page) {
    const contentArea = document.getElementById('content-area');
    const pageTitle = document.getElementById('page-title');
    
    switch(page) {
        case 'overview':
            pageTitle.textContent = '项目概览';
            contentArea.innerHTML = renderOverview();
            break;
        case 'modules':
            pageTitle.textContent = '模块管理';
            await loadModules();
            break;
        case 'timeline':
            pageTitle.textContent = '项目时间线';
            await loadTimeline();
            break;
    }
}

// 加载模块列表
async function loadModules() {
    const response = await API.getModules();
    if (response.success) {
        currentModules = response.data;
        renderModules();
    }
}

// 渲染模块
function renderModules() {
    const contentArea = document.getElementById('content-area');
    const html = `
        <div class="module-grid">
            ${currentModules.map(module => `
                <div class="module-card" data-id="${module.id}">
                    <h3>
                        <span>${module.icon}</span>
                        ${module.title}
                    </h3>
                    <p class="summary">${module.summary || ''}</p>
                    <div class="metrics">
                        ${Object.entries(module.metrics || {}).map(([key, value]) => 
                            `<span class="metric-tag">${key}: ${value}</span>`
                        ).join('')}
                    </div>
                    <div>
                        ${(module.team || []).map(member => 
                            `<span class="team-tag">${member}</span>`
                        ).join('')}
                    </div>
                    ${editMode ? `
                        <div style="margin-top: 15px; display: flex; gap: 10px;">
                            <button class="btn btn-primary" onclick="editModule('${module.id}')">编辑</button>
                            <button class="btn btn-secondary" onclick="deleteModule('${module.id}')">删除</button>
                        </div>
                    ` : ''}
                </div>
            `).join('')}
        </div>
    `;
    contentArea.innerHTML = html;
}

// 渲染概览页
function renderOverview() {
    return `
        <div style="max-width: 800px;">
            <h2 style="margin-bottom: 20px;">CER报告自动化生成系统</h2>
            <p style="color: #666; line-height: 1.8; margin-bottom: 30px;">
                基于LLM的智能化临床评估报告解决方案，实现从多源数据输入到结构化Word报告输出的端到端流程。
            </p>
            
            <div style="background: #f5f5f5; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h3 style="margin-bottom: 15px;">项目状态</h3>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div>
                        <div style="font-size: 24px; font-weight: bold;">6</div>
                        <div style="color: #666; font-size: 14px;">核心模块</div>
                    </div>
                    <div>
                        <div style="font-size: 24px; font-weight: bold;">3</div>
                        <div style="color: #666; font-size: 14px;">开发阶段</div>
                    </div>
                    <div>
                        <div style="font-size: 24px; font-weight: bold;">42天</div>
                        <div style="color: #666; font-size: 14px;">项目周期</div>
                    </div>
                </div>
            </div>
            
            <div>
                <h3 style="margin-bottom: 15px;">核心价值</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="padding: 10px 0; border-bottom: 1px solid #e0e0e0;">
                        <strong>效率提升</strong> - 节省60-80%人工时间
                    </li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #e0e0e0;">
                        <strong>质量保证</strong> - 结构化差异分析，减少人为疏漏
                    </li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #e0e0e0;">
                        <strong>可追溯性</strong> - 完整的reasoning链条
                    </li>
                    <li style="padding: 10px 0;">
                        <strong>可扩展性</strong> - 模块化设计，支持多产品线复用
                    </li>
                </ul>
            </div>
        </div>
    `;
}

// 加载时间线
async function loadTimeline() {
    const response = await API.getTimelines();
    if (response.success) {
        renderTimeline(response.data);
    }
}

// 渲染时间线
function renderTimeline(timelines) {
    const contentArea = document.getElementById('content-area');
    const html = `
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            ${timelines.map(timeline => `
                <div class="module-card">
                    <h3>${timeline.phase}</h3>
                    <p style="color: #666; font-size: 14px; margin: 10px 0;">
                        ${timeline.start_date} 至 ${timeline.end_date}
                    </p>
                    <ul style="list-style: none; padding: 0; margin-top: 15px;">
                        ${timeline.tasks.map(task => `
                            <li style="padding: 8px 0; border-bottom: 1px solid #e0e0e0;">
                                <span style="font-size: 16px; margin-right: 8px;">
                                    ${task.status === 'completed' ? '✓' : 
                                      task.status === 'in_progress' ? '⏳' : '⏸'}
                                </span>
                                ${task.name}
                            </li>
                        `).join('')}
                    </ul>
                </div>
            `).join('')}
        </div>
    `;
    contentArea.innerHTML = html;
}

// 切换编辑模式
function toggleEditMode() {
    editMode = !editMode;
    const btn = event.target;
    btn.textContent = editMode ? '查看模式' : '编辑模式';
    btn.className = editMode ? 'btn btn-secondary' : 'btn btn-primary';
    renderModules();
}

// 编辑模块
async function editModule(id) {
    currentEditId = id;
    const module = currentModules.find(m => m.id === id);
    
    document.getElementById('edit-title').value = module.title;
    document.getElementById('edit-content').value = module.content || '';
    
    const modal = document.getElementById('editor-modal');
    modal.classList.remove('hidden');
    modal.classList.add('visible');
}

// 保存模块
async function saveModule() {
    const title = document.getElementById('edit-title').value;
    const content = document.getElementById('edit-content').value;
    
    if (!title) {
        alert('请输入标题');
        return;
    }
    
    const data = {
        title: title,
        content: content,
        changed_by: 'current_user'
    };
    
    const response = await API.updateModule(currentEditId, data);
    
    if (response.success) {
        alert('保存成功！');
        closeEditor();
        loadModules();
    } else {
        alert('保存失败：' + response.error);
    }
}

// 关闭编辑器
function closeEditor() {
    const modal = document.getElementById('editor-modal');
    modal.classList.remove('visible');
    modal.classList.add('hidden');
    currentEditId = null;
}

// 删除模块
async function deleteModule(id) {
    if (!confirm('确定要删除这个模块吗？')) {
        return;
    }
    
    const response = await API.deleteModule(id);
    
    if (response.success) {
        alert('删除成功！');
        loadModules();
    } else {
        alert('删除失败：' + response.error);
    }
}

// 导出数据
function exportData(format) {
    API.exportData(format);
}
```

---

## 七、快速部署步骤

### 7.1 安装XAMPP

1. **下载XAMPP**
   - 官网：https://www.apachefriends.org/
   - 选择适合你操作系统的版本（Windows/Mac/Linux）
   - 推荐版本：PHP 8.x

2. **安装并启动**
   ```
   安装到默认路径：C:\xampp (Windows) 或 /Applications/XAMPP (Mac)
   启动XAMPP Control Panel
   启动Apache和MySQL服务
   ```

### 7.2 创建项目

1. **创建项目目录**
   ```bash
   # Windows
   cd C:\xampp\htdocs
   mkdir cer-project
   
   # Mac/Linux
   cd /Applications/XAMPP/htdocs
   mkdir cer-project
   ```

2. **复制文件**
   ```
   按照上面的目录结构创建文件：
   - index.html
   - assets/css/style.css
   - assets/js/api.js
   - assets/js/app.js
   - api/index.php
   - api/config.php
   - api/Database.php
   - database/schema.sql
   等等...
   ```

### 7.3 配置数据库

1. **访问phpMyAdmin**
   ```
   浏览器打开：http://localhost/phpmyadmin
   用户名：root
   密码：（留空）
   ```

2. **创建数据库**
   - 点击"新建"
   - 数据库名：`cer_project`
   - 字符集：`utf8mb4_unicode_ci`
   - 点击"创建"

3. **导入表结构**
   - 选择 `cer_project` 数据库
   - 点击"SQL"标签
   - 粘贴 `database/schema.sql` 的内容
   - 点击"执行"

### 7.4 测试运行

1. **访问前端**
   ```
   浏览器打开：http://localhost/cer-project/
   ```

2. **测试API**
   ```
   浏览器打开：http://localhost/cer-project/api/modules
   应该看到JSON格式的模块列表
   ```

3. **如果遇到问题**
   - 检查XAMPP的Apache和MySQL是否都已启动
   - 检查 `api/config.php` 中的数据库配置
   - 查看XAMPP的错误日志：`C:\xampp\apache\logs\error.log`

---

## 八、功能扩展建议

### 8.1 添加富文本编辑器

可以集成TinyMCE或Quill.js（通过CDN）：

```html
<!-- 在index.html的<head>中添加 -->
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script>

<script>
// 在assets/js/app.js中初始化
tinymce.init({
    selector: '#edit-content',
    height: 400,
    menubar: false,
    plugins: 'lists link code',
    toolbar: 'undo redo | bold italic | bullist numlist | link code'
});
</script>
```

### 8.2 添加Markdown支持

```html
<!-- 添加Marked.js库 -->
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

<script>
// 渲染Markdown
function renderMarkdown(content) {
    return marked.parse(content);
}
</script>
```

### 8.3 添加PDF导出

```php
<?php
// api/export/pdf.php
require_once '../Database.php';

// 使用TCPDF库
require_once '../vendor/tcpdf/tcpdf.php';

$database = new Database();
$db = $database->getConnection();

// 获取所有模块
$query = "SELECT * FROM modules ORDER BY order_index ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$modules = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 创建PDF
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);

// 添加标题
$pdf->Write(0, 'CER项目管理报告', '', 0, 'C', true);

// 添加模块内容
foreach ($modules as $module) {
    $pdf->Write(0, $module['title'], '', 0, 'L', true);
    $pdf->Write(0, $module['content'], '', 0, 'L', true);
}

// 输出PDF
$pdf->Output('cer_report.pdf', 'D');
?>
```

---

## 九、优势总结

### XAMPP方案 vs 传统方案对比

| 对比项 | XAMPP方案 | 传统方案 |
|--------|-----------|---------|
| **安装时间** | 5分钟 | 30-60分钟 |
| **配置难度** | 极低 | 中等 |
| **技术门槛** | 低（会HTML/PHP即可） | 中高（需要Node.js/Docker等） |
| **调试便利性** | 高（直接刷新浏览器） | 中（需要编译） |
| **数据库管理** | 可视化（phpMyAdmin） | 命令行为主 |
| **适用场景** | 个人项目、快速Demo | 生产环境、团队协作 |

### XAMPP方案的最佳实践

✅ **适合场景**：
- 个人学习和实验
- 快速原型开发
- 小型内部工具
- 需要频繁修改调试

❌ **不适合场景**：
- 高并发生产环境
- 需要容器化部署
- 复杂的微服务架构
- 严格的安全要求

---

## 十、后续升级路径

当项目需要更强大的功能时，可以这样升级：

### 阶段1：当前XAMPP方案
```
前端：纯HTML/JS
后端：PHP
数据库：MySQL
部署：本地XAMPP
```

### 阶段2：引入前端框架
```
前端：Vue.js (CDN版本)
后端：PHP
数据库：MySQL
部署：本地XAMPP
优势：更好的组件化和状态管理
```

### 阶段3：迁移到现代架构
```
前端：React + Vite
后端：FastAPI / Express.js
数据库：PostgreSQL
部署：Docker + Nginx
优势：更适合团队协作和生产环境
```

---

## 总结

这个基于XAMPP的方案具有以下特点：

✨ **快速启动**：5分钟即可运行
✨ **简单易懂**：不需要复杂的配置
✨ **完整功能**：支持CRUD、版本控制、导出
✨ **易于调试**：直接修改文件刷新浏览器
✨ **成本低廉**：完全免费开源

**建议实施步骤**：
1. 先用XAMPP快速搭建起来
2. 验证核心功能和交互流程
3. 如果后期需要更强大的功能，再考虑迁移到现代架构

需要我帮你生成具体的某个文件代码吗？或者有其他问题？