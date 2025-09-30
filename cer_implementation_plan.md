# CER项目管理平台 - 需求文档与技术框架

## 一、项目概述

### 1.1 项目目标
构建一个个人可视化项目管理平台，用于展示、编辑、存储CER报告自动化生成系统的实施方案。支持内容管理、版本控制、团队协作等功能。

### 1.2 核心功能
- 📝 **内容管理**：可编辑项目方案、技术架构、模块详情
- 💾 **数据持久化**：所有修改实时保存到数据库
- 📊 **可视化展示**：清晰的模块卡片、流程图、时间线展示
- 👥 **权限管理**：支持查看/编辑权限控制
- 📈 **版本控制**：保存历史修改记录
- 🔍 **搜索功能**：快速定位模块和内容

---

## 二、功能需求详细说明

### 2.1 页面结构

#### 侧边栏导航 (Sidebar)
```
├── 项目概览 (Overview)
├── 时间线 (Timeline)
├── 模块管理 (Modules)
│   ├── 基础章节自动化
│   ├── 产品对比分析
│   ├── LLM智能推理
│   ├── 模板化处理
│   ├── 文献检索
│   └── UI界面
├── 技术架构 (Architecture)
├── 质量保证 (Quality)
├── 风险管理 (Risk)
└── 设置 (Settings)
```

#### 主内容区 (Main Content)
- 顶部工具栏：编辑模式切换、保存、导出、搜索
- 内容展示区：动态加载对应模块内容
- 底部操作栏：版本历史、评论、协作

### 2.2 核心功能模块

#### 功能1：内容编辑器
**需求描述**：
- 支持富文本编辑（标题、正文、列表、代码块）
- Markdown语法支持
- 实时预览
- 自动保存（每30秒或内容变更时）

**交互流程**：
1. 点击任意模块卡片的"编辑"按钮
2. 进入编辑模式，显示富文本编辑器
3. 修改内容
4. 自动保存或手动点击"保存"按钮
5. 更新数据库并刷新展示

#### 功能2：模块卡片管理
**需求描述**：
- 每个模块显示为独立卡片
- 卡片包含：标题、图标、内容摘要、关键指标、负责团队
- 支持拖拽排序
- 支持新增/删除模块

**卡片数据结构**：
```json
{
  "id": "module_1",
  "title": "基础章节自动化",
  "icon": "📄",
  "category": "模块",
  "summary": "固定特征正则抽取 + Hardcode写死",
  "content": "完整的Markdown内容...",
  "metrics": {
    "accuracy": "100%",
    "speed": "<5秒",
    "tech": "python-docx"
  },
  "team": ["HJN"],
  "order": 1,
  "created_at": "2024-10-15T10:00:00Z",
  "updated_at": "2024-10-20T15:30:00Z"
}
```

#### 功能3：时间线管理
**需求描述**：
- 可视化项目时间线
- 支持添加/编辑里程碑
- 标记完成状态

**时间线数据结构**：
```json
{
  "id": "timeline_1",
  "phase": "Phase 1: MVP",
  "start_date": "2024-10-15",
  "end_date": "2024-10-31",
  "tasks": [
    {
      "id": "task_1",
      "name": "核心解析模块开发",
      "status": "completed",
      "assignee": "HJN"
    }
  ]
}
```

#### 功能4：版本控制
**需求描述**：
- 记录每次内容修改
- 显示修改历史列表
- 支持回退到历史版本
- 对比版本差异

**版本数据结构**：
```json
{
  "id": "version_1",
  "module_id": "module_1",
  "content": "修改后的内容...",
  "changed_by": "用户名",
  "change_type": "update",
  "timestamp": "2024-10-20T15:30:00Z",
  "diff": {
    "added": ["新增内容"],
    "removed": ["删除内容"],
    "modified": ["修改内容"]
  }
}
```

#### 功能5：导出功能
**需求描述**：
- 导出为PDF（完整项目方案）
- 导出为Markdown
- 导出为HTML（静态页面）

---

## 三、技术架构设计

### 3.1 技术栈选型

#### 前端技术栈
```
框架：React 18.x
状态管理：Redux Toolkit / Zustand
路由：React Router v6
UI组件库：
  - Ant Design / Material-UI (组件库)
  - Tailwind CSS (样式)
编辑器：
  - React-Quill (富文本)
  - React-Markdown (Markdown预览)
图表：
  - Recharts (数据可视化)
  - React-Flow (流程图)
其他：
  - Axios (HTTP请求)
  - Day.js (时间处理)
  - React-DnD (拖拽)
```

#### 后端技术栈
```
框架：FastAPI (Python) 或 Express.js (Node.js)
数据库：
  - PostgreSQL (关系型数据)
  - Redis (缓存)
ORM：
  - SQLAlchemy (Python)
  - Prisma (Node.js)
认证：JWT
文件存储：本地文件系统 或 AWS S3
```

#### 推荐方案（Python生态）
```
前端：React + Tailwind CSS + Ant Design
后端：FastAPI + SQLAlchemy + PostgreSQL
部署：Docker + Nginx
```

### 3.2 系统架构图

```
┌─────────────────────────────────────────────┐
│              前端 (React)                    │
│  ┌────────────┐  ┌────────────┐            │
│  │  页面组件   │  │  编辑器     │            │
│  └────────────┘  └────────────┘            │
│  ┌────────────┐  ┌────────────┐            │
│  │ 状态管理    │  │  API调用    │            │
│  └────────────┘  └────────────┘            │
└─────────────────────────────────────────────┘
                    ↓ HTTP/REST API
┌─────────────────────────────────────────────┐
│           后端 (FastAPI)                     │
│  ┌────────────┐  ┌────────────┐            │
│  │  路由层     │  │  业务逻辑   │            │
│  └────────────┘  └────────────┘            │
│  ┌────────────┐  ┌────────────┐            │
│  │  数据访问   │  │  认证授权   │            │
│  └────────────┘  └────────────┘            │
└─────────────────────────────────────────────┘
                    ↓ SQL
┌─────────────────────────────────────────────┐
│         数据库 (PostgreSQL)                  │
│  ┌────────────┐  ┌────────────┐            │
│  │  modules    │  │  timeline   │           │
│  │  versions   │  │  users      │           │
│  └────────────┘  └────────────┘            │
└─────────────────────────────────────────────┘
```

### 3.3 数据库设计

#### 表结构设计

**1. modules（模块表）**
```sql
CREATE TABLE modules (
    id VARCHAR(50) PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    icon VARCHAR(10),
    category VARCHAR(50),
    summary TEXT,
    content TEXT,
    metrics JSONB,
    team JSONB,
    order_index INTEGER,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by VARCHAR(50)
);
```

**2. timelines（时间线表）**
```sql
CREATE TABLE timelines (
    id VARCHAR(50) PRIMARY KEY,
    phase VARCHAR(100) NOT NULL,
    start_date DATE,
    end_date DATE,
    tasks JSONB,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**3. versions（版本历史表）**
```sql
CREATE TABLE versions (
    id SERIAL PRIMARY KEY,
    module_id VARCHAR(50) REFERENCES modules(id),
    content TEXT,
    changed_by VARCHAR(50),
    change_type VARCHAR(20),
    diff JSONB,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**4. users（用户表）**
```sql
CREATE TABLE users (
    id VARCHAR(50) PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role VARCHAR(20) DEFAULT 'viewer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**5. settings（配置表）**
```sql
CREATE TABLE settings (
    key VARCHAR(50) PRIMARY KEY,
    value JSONB,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 3.4 API接口设计

#### 模块管理接口

**GET /api/modules**
- 描述：获取所有模块列表
- 响应：
```json
{
  "success": true,
  "data": [
    {
      "id": "module_1",
      "title": "基础章节自动化",
      "icon": "📄",
      "summary": "...",
      "metrics": {},
      "team": ["HJN"]
    }
  ]
}
```

**GET /api/modules/{id}**
- 描述：获取单个模块详情
- 响应：完整模块对象

**POST /api/modules**
- 描述：创建新模块
- 请求体：
```json
{
  "title": "新模块",
  "icon": "🎯",
  "category": "模块",
  "content": "模块内容..."
}
```

**PUT /api/modules/{id}**
- 描述：更新模块内容
- 请求体：模块对象

**DELETE /api/modules/{id}**
- 描述：删除模块

#### 时间线接口

**GET /api/timelines**
- 描述：获取时间线数据

**PUT /api/timelines/{id}**
- 描述：更新时间线

#### 版本控制接口

**GET /api/versions/{module_id}**
- 描述：获取模块的版本历史

**POST /api/versions/{module_id}/revert**
- 描述：回退到指定版本
- 请求体：
```json
{
  "version_id": "version_1"
}
```

#### 导出接口

**GET /api/export/pdf**
- 描述：导出为PDF

**GET /api/export/markdown**
- 描述：导出为Markdown

**GET /api/export/html**
- 描述：导出为静态HTML

---

## 四、前端页面设计

### 4.1 页面布局结构

```
┌─────────────────────────────────────────────────┐
│  Sidebar (260px)  │   Main Content             │
│                   │                             │
│  [Logo]           │  ┌─────────────────────┐   │
│                   │  │  Header              │   │
│  - 项目概览        │  │  Title + Actions     │   │
│  - 时间线          │  └─────────────────────┘   │
│  - 模块管理        │                             │
│    • 基础章节      │  ┌─────────────────────┐   │
│    • 对比分析      │  │                     │   │
│    • LLM推理       │  │   Content Area      │   │
│    • 模板处理      │  │                     │   │
│    • 文献检索      │  │   (Module Cards     │   │
│    • UI界面        │  │    or Editor)       │   │
│  - 技术架构        │  │                     │   │
│  - 质量保证        │  └─────────────────────┘   │
│  - 风险管理        │                             │
│  - 设置            │                             │
└─────────────────────────────────────────────────┘
```

### 4.2 样式设计规范（黑白风格）

```css
/* 配色方案 */
--color-primary: #000000;      /* 主色 - 黑色 */
--color-secondary: #FFFFFF;    /* 辅助色 - 白色 */
--color-text-primary: #1a1a1a; /* 主文本 */
--color-text-secondary: #666;  /* 次要文本 */
--color-border: #e0e0e0;       /* 边框 */
--color-bg-hover: #f5f5f5;     /* 悬停背景 */

/* 字体 */
font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 
             'PingFang SC', 'Microsoft YaHei', sans-serif;

/* 卡片样式 */
.card {
  background: white;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  padding: 24px;
  transition: all 0.2s;
}

.card:hover {
  border-color: #000000;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* 按钮样式 */
.btn-primary {
  background: #000000;
  color: #ffffff;
  border: none;
  padding: 10px 24px;
  border-radius: 4px;
}

.btn-secondary {
  background: #ffffff;
  color: #000000;
  border: 1px solid #000000;
}
```

### 4.3 组件拆分

```
src/
├── components/
│   ├── Layout/
│   │   ├── Sidebar.jsx
│   │   ├── Header.jsx
│   │   └── MainContent.jsx
│   ├── Modules/
│   │   ├── ModuleCard.jsx
│   │   ├── ModuleEditor.jsx
│   │   └── ModuleList.jsx
│   ├── Timeline/
│   │   ├── TimelineView.jsx
│   │   └── PhaseCard.jsx
│   ├── Editor/
│   │   ├── RichTextEditor.jsx
│   │   └── MarkdownPreview.jsx
│   └── Common/
│       ├── Button.jsx
│       ├── Modal.jsx
│       └── Loading.jsx
├── pages/
│   ├── Overview.jsx
│   ├── Modules.jsx
│   ├── Architecture.jsx
│   └── Settings.jsx
├── store/
│   ├── modulesSlice.js
│   ├── timelineSlice.js
│   └── userSlice.js
├── services/
│   └── api.js
└── utils/
    ├── formatDate.js
    └── exportPDF.js
```

---

## 五、后端实现方案

### 5.1 FastAPI项目结构

```
backend/
├── app/
│   ├── main.py                  # 入口文件
│   ├── config.py                # 配置
│   ├── database.py              # 数据库连接
│   ├── models/
│   │   ├── module.py
│   │   ├── timeline.py
│   │   ├── version.py
│   │   └── user.py
│   ├── schemas/
│   │   ├── module.py            # Pydantic schemas
│   │   ├── timeline.py
│   │   └── user.py
│   ├── routers/
│   │   ├── modules.py           # 模块路由
│   │   ├── timelines.py
│   │   ├── versions.py
│   │   ├── auth.py
│   │   └── export.py
│   ├── services/
│   │   ├── module_service.py    # 业务逻辑
│   │   ├── version_service.py
│   │   └── export_service.py
│   └── utils/
│       ├── security.py          # JWT认证
│       └── pdf_generator.py
├── tests/
├── requirements.txt
└── README.md
```

### 5.2 核心代码示例

#### main.py
```python
from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from app.routers import modules, timelines, versions, auth, export
from app.database import engine, Base

# 创建数据库表
Base.metadata.create_all(bind=engine)

app = FastAPI(title="CER Project Management API")

# CORS配置
app.add_middleware(
    CORSMiddleware,
    allow_origins=["http://localhost:3000"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# 注册路由
app.include_router(auth.router, prefix="/api/auth", tags=["auth"])
app.include_router(modules.router, prefix="/api/modules", tags=["modules"])
app.include_router(timelines.router, prefix="/api/timelines", tags=["timelines"])
app.include_router(versions.router, prefix="/api/versions", tags=["versions"])
app.include_router(export.router, prefix="/api/export", tags=["export"])

@app.get("/")
def root():
    return {"message": "CER Project Management API"}
```

#### models/module.py
```python
from sqlalchemy import Column, String, Text, Integer, TIMESTAMP, JSON
from sqlalchemy.sql import func
from app.database import Base

class Module(Base):
    __tablename__ = "modules"
    
    id = Column(String(50), primary_key=True)
    title = Column(String(200), nullable=False)
    icon = Column(String(10))
    category = Column(String(50))
    summary = Column(Text)
    content = Column(Text)
    metrics = Column(JSON)
    team = Column(JSON)
    order_index = Column(Integer)
    created_at = Column(TIMESTAMP, server_default=func.now())
    updated_at = Column(TIMESTAMP, server_default=func.now(), onupdate=func.now())
    created_by = Column(String(50))
```

#### routers/modules.py
```python
from fastapi import APIRouter, Depends, HTTPException
from sqlalchemy.orm import Session
from typing import List
from app import models, schemas
from app.database import get_db

router = APIRouter()

@router.get("/", response_model=List[schemas.ModuleOut])
def get_modules(db: Session = Depends(get_db)):
    modules = db.query(models.Module).order_by(models.Module.order_index).all()
    return modules

@router.get("/{module_id}", response_model=schemas.ModuleOut)
def get_module(module_id: str, db: Session = Depends(get_db)):
    module = db.query(models.Module).filter(models.Module.id == module_id).first()
    if not module:
        raise HTTPException(status_code=404, detail="Module not found")
    return module

@router.post("/", response_model=schemas.ModuleOut)
def create_module(module: schemas.ModuleCreate, db: Session = Depends(get_db)):
    db_module = models.Module(**module.dict())
    db.add(db_module)
    db.commit()
    db.refresh(db_module)
    return db_module

@router.put("/{module_id}", response_model=schemas.ModuleOut)
def update_module(
    module_id: str, 
    module: schemas.ModuleUpdate, 
    db: Session = Depends(get_db)
):
    db_module = db.query(models.Module).filter(models.Module.id == module_id).first()
    if not db_module:
        raise HTTPException(status_code=404, detail="Module not found")
    
    for key, value in module.dict(exclude_unset=True).items():
        setattr(db_module, key, value)
    
    db.commit()
    db.refresh(db_module)
    return db_module

@router.delete("/{module_id}")
def delete_module(module_id: str, db: Session = Depends(get_db)):
    db_module = db.query(models.Module).filter(models.Module.id == module_id).first()
    if not db_module:
        raise HTTPException(status_code=404, detail="Module not found")
    
    db.delete(db_module)
    db.commit()
    return {"message": "Module deleted"}
```

---

## 六、部署方案

### 6.1 Docker容器化

#### docker-compose.yml
```yaml
version: '3.8'

services:
  # 前端
  frontend:
    build: ./frontend
    ports:
      - "3000:3000"
    environment:
      - REACT_APP_API_URL=http://localhost:8000
    depends_on:
      - backend

  # 后端
  backend:
    build: ./backend
    ports:
      - "8000:8000"
    environment:
      - DATABASE_URL=postgresql://user:password@db:5432/cer_db
      - SECRET_KEY=your-secret-key
    depends_on:
      - db

  # 数据库
  db:
    image: postgres:15
    environment:
      - POSTGRES_USER=user
      - POSTGRES_PASSWORD=password
      - POSTGRES_DB=cer_db
    volumes:
      - postgres_data:/var/lib/postgresql/data
    ports:
      - "5432:5432"

  # Redis缓存
  redis:
    image: redis:7-alpine
    ports:
      - "6379:6379"

volumes:
  postgres_data:
```

### 6.2 本地开发环境

**前端启动**：
```bash
cd frontend
npm install
npm start
```

**后端启动**：
```bash
cd backend
python -m venv venv
source venv/bin/activate  # Windows: venv\Scripts\activate
pip install -r requirements.txt
uvicorn app.main:app --reload
```

**数据库初始化**：
```bash
# 安装PostgreSQL后
createdb cer_db
psql cer_db < schema.sql
```

---

## 七、开发优先级

### Phase 1: 基础功能 (1-2周)
- [ ] 数据库设计与搭建
- [ ] 后端API基础框架
- [ ] 前端项目初始化
- [ ] 基础CRUD接口实现
- [ ] 简单的列表展示页面

### Phase 2: 核心功能 (2-3周)
- [ ] 模块卡片展示
- [ ] 富文本编辑器集成
- [ ] 实时保存功能
- [ ] 时间线可视化
- [ ] 版本控制基础功能

### Phase 3: 高级功能 (1-2周)
- [ ] 用户认证与权限
- [ ] 拖拽排序
- [ ] 版本对比
- [ ] 导出功能（PDF/Markdown）
- [ ] 搜索功能

### Phase 4: 优化与部署 (1周)
- [ ] 性能优化
- [ ] UI细节打磨
- [ ] Docker部署
- [ ] 文档完善

---

## 八、技术难点与解决方案

### 难点1：富文本编辑器性能
**解决方案**：
- 使用React-Quill或Slate.js
- 实现防抖保存（debounce 500ms）
- 分块加载大内容

### 难点2：版本对比算法
**解决方案**：
- 使用diff算法库（如diff-match-patch）
- 后端存储diff结果而非完整内容
- 前端高亮显示差异

### 难点3：PDF导出样式保持
**解决方案**：
- 后端使用WeasyPrint或Puppeteer
- 预定义PDF模板
- CSS打印样式优化

### 难点4：实时协作（可选）
**解决方案**：
- 使用WebSocket
- 实现乐观锁或悲观锁
- 冲突检测与合并策略

---

## 九、数据初始化

### 9.1 初始数据迁移脚本

```python
# scripts/init_data.py
from app.database import SessionLocal
from app.models import Module, Timeline

def init_modules():
    db = SessionLocal()
    
    modules_data = [
        {
            "id": "module_1",
            "title": "第一、二、三、五、六、七、八章节",
            "icon": "📄",
            "category": "基础章节",
            "summary": "固定特征正则抽取 + Hardcode写死 + Json框架",
            "content": "## 功能描述\n固定特征正则抽取...",
            "metrics": {
                "accuracy": "100%",
                "speed": "<5秒",
                "tech": "python-docx"
            },
            "team": ["HJN"],
            "order_index": 1
        },
        # 其他模块数据...
    ]
    
    for data in modules_data:
        module = Module(**data)
        db.add(module)
    
    db.commit()
    db.close()

if __name__ == "__main__":
    init_modules()
```

---

## 十、总结与建议

### 推荐技术栈组合（简单版）
```
前端：React + Ant Design + Tailwind CSS
后端：FastAPI + SQLAlchemy + PostgreSQL
部署：Docker Compose
```

### 快速开始步骤
1. 克隆模板项目（使用create-react-app + FastAPI模板）
2. 配置数据库连接
3. 运行数据迁移脚本
4. 启动前后端开发服务器
5. 开始开发核心功能

### 可选简化方案
如果时间紧张，可以考虑：
- 使用现成的开源CMS系统（如Strapi、Directus）
- 使用低代码平台（如Retool、Appsmith）
- 使用Notion API + 自定义前端

---

## 附录：参考资源

- FastAPI官方文档：https://fastapi.tiangolo.com/
- React官方文档：https://react.dev/
- PostgreSQL文档：https://www.postgresql.org/docs/
- Ant Design：https://ant.design/
- React-Quill：https://github.com/zenoamaro/react-quill