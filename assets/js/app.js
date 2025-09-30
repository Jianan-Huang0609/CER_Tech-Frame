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
        case 'architecture':
            pageTitle.textContent = '技术架构';
            contentArea.innerHTML = renderArchitecture();
            break;
        case 'quality':
            pageTitle.textContent = '质量保证';
            contentArea.innerHTML = renderQuality();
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
        <div class="overview-content">
            <h2>CER报告自动化生成系统</h2>
            <p>
                基于LLM的智能化临床评估报告解决方案，实现从多源数据输入到结构化Word报告输出的端到端流程。
            </p>
            
            <div class="overview-stats">
                <div class="stat-card">
                    <div class="stat-number">6</div>
                    <div class="stat-label">核心模块</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">3</div>
                    <div class="stat-label">开发阶段</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">42天</div>
                    <div class="stat-label">项目周期</div>
                </div>
            </div>
            
            <div>
                <h3 style="margin-bottom: 15px;">核心价值</h3>
                <ul class="value-list">
                    <li>
                        <strong>效率提升</strong>
                        <span>节省60-80%人工时间</span>
                    </li>
                    <li>
                        <strong>质量保证</strong>
                        <span>结构化差异分析，减少人为疏漏</span>
                    </li>
                    <li>
                        <strong>可追溯性</strong>
                        <span>完整的reasoning链条</span>
                    </li>
                    <li>
                        <strong>可扩展性</strong>
                        <span>模块化设计，支持多产品线复用</span>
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
        <div class="timeline-container">
            ${timelines.map(timeline => `
                <div class="timeline-card">
                    <h3>${timeline.phase}</h3>
                    <p class="date">${timeline.start_date} 至 ${timeline.end_date}</p>
                    <ul class="task-list">
                        ${timeline.tasks.map(task => `
                            <li class="task-item">
                                <span class="task-status ${task.status}">
                                    ${task.status === 'completed' ? '✓' : 
                                      task.status === 'in_progress' ? '⏳' : '⏸'}
                                </span>
                                <span>${task.name}</span>
                            </li>
                        `).join('')}
                    </ul>
                </div>
            `).join('')}
        </div>
    `;
    contentArea.innerHTML = html;
}

// 渲染技术架构
function renderArchitecture() {
    return `
        <div class="overview-content">
            <h2>技术架构总览</h2>
            <p>系统采用分层架构设计，确保高可扩展性和维护性。</p>
            
            <div class="module-grid">
                <div class="module-card">
                    <h3><span>🖥️</span>前端层</h3>
                    <p class="summary">Streamlit Web Interface + 文件上传管理 + 实时状态监控</p>
                    <div class="metrics">
                        <span class="metric-tag">技术: Streamlit</span>
                        <span class="metric-tag">响应: &lt;2秒</span>
                    </div>
                </div>
                
                <div class="module-card">
                    <h3><span>⚙️</span>应用层</h3>
                    <p class="summary">Chatbot Handler + Workflow Orchestrator + Review Manager</p>
                    <div class="metrics">
                        <span class="metric-tag">技术: Python</span>
                        <span class="metric-tag">并发: 3份文档</span>
                    </div>
                </div>
                
                <div class="module-card">
                    <h3><span>🔧</span>服务层</h3>
                    <p class="summary">Document Parser + LLM Reasoner + Rule Engine + Template Engine</p>
                    <div class="metrics">
                        <span class="metric-tag">准确率: 100%</span>
                        <span class="metric-tag">速度: &lt;5秒</span>
                    </div>
                </div>
                
                <div class="module-card">
                    <h3><span>💾</span>数据层</h3>
                    <p class="summary">PTR Documents + Rules Database + Templates + Processing Logs</p>
                    <div class="metrics">
                        <span class="metric-tag">存储: 本地文件系统</span>
                        <span class="metric-tag">格式: Word/JSON</span>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// 渲染质量保证
function renderQuality() {
    return `
        <div class="overview-content">
            <h2>质量保证体系</h2>
            <p>三级Review流程确保输出质量，多维度指标监控系统性能。</p>
            
            <div class="module-grid">
                <div class="module-card">
                    <h3><span>🎯</span>准确性指标</h3>
                    <div class="metrics">
                        <span class="metric-tag">文档解析: 100%</span>
                        <span class="metric-tag">规则匹配: ≥80%</span>
                        <span class="metric-tag">LLM分析: ≥85%</span>
                    </div>
                </div>
                
                <div class="module-card">
                    <h3><span>⚡</span>效率指标</h3>
                    <div class="metrics">
                        <span class="metric-tag">单份CER: &lt;5分钟</span>
                        <span class="metric-tag">LLM响应: &lt;30秒</span>
                        <span class="metric-tag">并发处理: 3份同时</span>
                    </div>
                </div>
                
                <div class="module-card">
                    <h3><span>🛡️</span>稳定性指标</h3>
                    <div class="metrics">
                        <span class="metric-tag">系统可用性: ≥99%</span>
                        <span class="metric-tag">调用成功率: ≥95%</span>
                        <span class="metric-tag">错误恢复: &lt;1分钟</span>
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 30px;">
                <h3>三级Review流程</h3>
                <ul class="value-list">
                    <li>
                        <strong>Level 1 自动验证</strong>
                        <span>Schema验证、规则库一致性检查、数据来源完整性</span>
                    </li>
                    <li>
                        <strong>Level 2 专家Review</strong>
                        <span>差异分析合理性、临床影响准确性、格式规范性</span>
                    </li>
                    <li>
                        <strong>Level 3 最终审批</strong>
                        <span>完整性检查、跨章节一致性、法规符合性</span>
                    </li>
                </ul>
            </div>
        </div>
    `;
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