import { defineStore } from "pinia";
import api from "../../utils/api";

export const useTaskStore = defineStore("task", {
  state: () => ({
    tasks: [],
  }),
  actions: {
    async fetchTasks(priority, status) {
      const params = {};
      if (priority) params.priority = priority;
      if (status) params.status = status;
      const res = await api.get("/tasks", { params });
      this.tasks = Array.isArray(res.data) ? res.data : res.data.data || [];
      return this.tasks;
    },
    async addTask(taskData) {
      const res = await api.post("/tasks", taskData);
      this.tasks.push(res.data.data);
      return res.data.data;
    },
    async reorderTasks(orders) {
      await api.post("/tasks/reorder", { orders });
    },
    async updateTask(id, payload) {
      await api.patch(`/tasks/${id}`, payload);
    },
    async deleteTask(id) {
      await api.delete(`/tasks/${id}`);
      this.tasks = this.tasks.filter((task) => task.id !== id);
    },
  },
});
