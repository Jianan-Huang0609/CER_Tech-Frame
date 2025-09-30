# CER项目管理平台 - XAMPP快速部署方案

## 项目简介

基于XAMPP的CER报告自动化生成系统项目管理平台，支持模块管理、时间线跟踪、版本控制等功能。

## 技术栈

- **前端**: HTML5 + CSS3 + JavaScript (原生)
- **后端**: PHP 8.x
- **数据库**: MySQL 8.0
- **服务器**: Apache (XAMPP)
- **样式**: 黑白极简风格

## 快速部署

### 1. 安装XAMPP

1. 下载XAMPP：https://www.apachefriends.org/
2. 安装到默认路径：`C:\xampp` (Windows) 或 `/Applications/XAMPP` (Mac)
3. 启动XAMPP Control Panel
4. 启动Apache和MySQL服务

### 2. 部署项目

1. 将整个项目文件夹复制到XAMPP的htdocs目录：
   ```
   Windows: C:\xampp\htdocs\cer-project\
   Mac: /Applications/XAMPP/htdocs/cer-project/
   ```

2. 访问phpMyAdmin：http://localhost/phpmyadmin
   - 用户名：root
   - 密码：（留空）

3. 创建数据库：
   - 点击"新建"
   - 数据库名：`cer_project`
   - 字符集：`utf8mb4_unicode_ci`
   - 点击"创建"

4. 导入数据库结构：
   - 选择 `cer_project` 数据库
   - 点击"SQL"标签
   - 复制 `database/schema.sql` 的内容并粘贴
   - 点击"执行"

### 3. 访问网站

- **前端**: http://localhost/cer-project/
- **API**: http://localhost/cer-project/api/
- **数据库管理**: http://localhost/phpmyadmin/

## 项目结构

```
Plan/
├── index.html                  # 主页面
├── assets/
│   ├── css/
│   │   └── style.css          # 样式文件
│   └── js/
│       ├── api.js            # API调用封装
│       └── app.js            # 主应用逻辑
├── api/                       # 后端PHP接口
│   ├── index.php             # API路由入口
│   ├── config.php            # 数据库配置
│   ├── Database.php          # 数据库连接类
│   ├── modules/              # 模块管理接口
│   ├── timelines/            # 时间线接口
│   └── export/               # 导出功能
├── database/
│   └── schema.sql            # 数据库建表脚本
└── README.md
```

## 功能特性

### 📝 内容管理
- 模块卡片展示
- 富文本编辑器
- 实时保存功能
- 版本控制

### 📊 可视化展示
- 项目概览
- 时间线管理
- 技术架构图
- 质量保证体系

### 🔧 管理功能
- 编辑模式切换
- 模块增删改查
- 数据导出（PDF/Markdown）
- 响应式设计

## API接口

### 模块管理
- `GET /api/modules` - 获取所有模块
- `GET /api/modules?id={id}` - 获取单个模块
- `POST /api/modules` - 创建模块
- `PUT /api/modules?id={id}` - 更新模块
- `DELETE /api/modules?id={id}` - 删除模块

### 时间线管理
- `GET /api/timelines` - 获取时间线
- `PUT /api/timelines?id={id}` - 更新时间线

### 导出功能
- `GET /api/export/pdf` - 导出为PDF
- `GET /api/export/markdown` - 导出为Markdown

## 数据库表结构

### modules（模块表）
- `id` - 模块ID
- `title` - 标题
- `icon` - 图标
- `category` - 分类
- `summary` - 摘要
- `content` - 内容
- `metrics` - 指标（JSON）
- `team` - 团队（JSON）
- `order_index` - 排序

### timelines（时间线表）
- `id` - 时间线ID
- `phase` - 阶段名称
- `start_date` - 开始日期
- `end_date` - 结束日期
- `tasks` - 任务列表（JSON）

### versions（版本历史表）
- `id` - 版本ID
- `module_id` - 模块ID
- `content` - 内容
- `changed_by` - 修改者
- `change_type` - 修改类型
- `diff` - 差异（JSON）

## 开发说明

### 本地开发
1. 修改 `api/config.php` 中的数据库配置
2. 使用浏览器开发者工具调试
3. 查看Apache错误日志：`C:\xampp\apache\logs\error.log`

### 自定义配置
- 修改 `assets/css/style.css` 调整样式
- 修改 `assets/js/app.js` 调整功能
- 修改 `api/` 目录下的PHP文件调整后端逻辑

## 故障排除

### 常见问题

1. **数据库连接失败**
   - 检查XAMPP的MySQL服务是否启动
   - 确认 `api/config.php` 中的数据库配置

2. **页面无法访问**
   - 检查XAMPP的Apache服务是否启动
   - 确认项目文件在正确的htdocs目录

3. **API返回错误**
   - 检查数据库表是否正确创建
   - 查看浏览器控制台和网络请求

### 日志查看
- Apache错误日志：`C:\xampp\apache\logs\error.log`
- PHP错误日志：`C:\xampp\php\logs\php_error_log`

## 后续升级

当项目需要更强大的功能时，可以考虑：

1. **引入前端框架**：Vue.js CDN版本
2. **升级后端**：使用Slim Framework
3. **迁移到现代架构**：React + FastAPI + PostgreSQL

## 许可证

MIT License

## 联系方式

如有问题，请联系项目维护者。