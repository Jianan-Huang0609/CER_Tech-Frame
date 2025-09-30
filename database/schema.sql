-- CER项目管理平台数据库结构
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
 '["XZR", "HJN"]', 3),

('module_4', '第四章节 2.2.3+2.2.4 DCU数据融合', '📌', '模板处理',
 'DCU更新后的Input原样抓取填充',
 '{"accuracy": "100%", "speed": "<3秒", "format": "完全保持"}',
 '["HJN", "ZXH"]', 4),

('module_5', '第四章节 3 智能文献搜索', '📚', '文献检索',
 'Pubmed API搜索 + 自动化爬虫工具',
 '{"accuracy": "≥90%", "speed": "50篇<5分钟", "dedup": "100%"}',
 '["Software Engineer"]', 5),

('module_6', 'UI界面 - 工作流与前端设计', '🎨', '用户界面',
 '简洁高效的工作流定义 + 直观的文件目录管理',
 '{"response": "<2秒", "file_size": "50MB", "concurrent": "3份"}',
 '["XZR"]', 6);

-- 插入时间线数据
INSERT INTO timelines (id, phase, start_date, end_date, tasks) VALUES
('timeline_1', 'Phase 1: MVP', '2024-10-15', '2024-10-31',
 '[{"name": "核心解析模块开发", "status": "in_progress"}, {"name": "LLM Prompt设计", "status": "pending"}, {"name": "单章节验证", "status": "pending"}, {"name": "8份CER回归测试", "status": "pending"}]'),
 
('timeline_2', 'Phase 2: 完整功能', '2024-11-01', '2024-11-15',
 '[{"name": "全章节集成", "status": "pending"}, {"name": "Chatbot系统", "status": "pending"}, {"name": "Review机制", "status": "pending"}, {"name": "端到端测试", "status": "pending"}]'),
 
('timeline_3', 'Phase 3: UI交付', '2024-11-16', '2024-11-27',
 '[{"name": "界面开发", "status": "pending"}, {"name": "性能优化", "status": "pending"}, {"name": "Demo准备", "status": "pending"}, {"name": "11.27展示", "status": "pending"}]');