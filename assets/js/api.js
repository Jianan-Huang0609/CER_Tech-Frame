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