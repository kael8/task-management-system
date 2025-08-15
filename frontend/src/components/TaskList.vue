<template>
  <div class="max-w-2xl mx-auto mt-8">
    <div class="flex gap-6 mb-4 font-semibold text-gray-700">
      <span> Total: {{ taskStore.tasks.length }} </span>
      <span class="text-green-600">
        Completed:
        {{ taskStore.tasks.filter((t) => t.status === "completed").length }}
      </span>
      <span class="text-yellow-600">
        Pending:
        {{ taskStore.tasks.filter((t) => t.status === "pending").length }}
      </span>
    </div>
    <!-- Filter & Search Controls -->
    <div class="flex flex-wrap gap-4 mb-6 items-center">
      <select
        v-model="filterStatus"
        @change="applyFilters"
        class="px-3 py-2 border rounded-lg bg-gray-50 font-semibold"
      >
        <option value="">All Status</option>
        <option value="pending">Pending</option>
        <option value="completed">Completed</option>
      </select>
      <select
        v-model="filterPriority"
        @change="applyFilters"
        class="px-3 py-2 border rounded-lg bg-gray-50 font-semibold"
      >
        <option value="">All Priority</option>
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
      </select>
      <input
        v-model="search"
        @input="applyFilters"
        type="text"
        placeholder="Search title or description..."
        class="flex-1 px-4 py-2 border rounded-lg bg-gray-50 font-semibold"
      />
    </div>
    <button
      @click="showModal = true"
      class="mb-6 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition"
    >
      Add Task
    </button>
    <AddTaskModal :show="showModal" @close="showModal = false" @add="addTask" />
    <draggable
      v-model="taskStore.tasks"
      @end="saveOrder"
      item-key="id"
      class="space-y-4"
      ghost-class="drag-ghost"
      chosen-class="drag-chosen"
    >
      <template #item="{ element, index }">
        <transition name="fade" mode="out-in">
          <div
            :key="element.id"
            class="flex items-center justify-between p-4 rounded shadow bg-white"
          >
            <div class="flex items-center gap-3">
              <input
                type="checkbox"
                v-model="element.completed"
                @change="markCompleted(element)"
                class="accent-blue-600"
              />
              <span
                :class="[
                  'font-medium',
                  element.completed
                    ? 'line-through text-gray-400'
                    : 'text-gray-800',
                ]"
              >
                {{ element.title }}
              </span>
              <span
                :class="[
                  'ml-2 px-2 py-1 rounded text-xs font-bold',
                  {
                    'bg-green-100 text-green-700': element.priority === 'low',
                    'bg-yellow-100 text-yellow-700':
                      element.priority === 'medium',
                    'bg-red-100 text-red-700': element.priority === 'high',
                  },
                ]"
              >
                {{ element.priority }}
              </span>
              <span class="ml-2 text-xs text-gray-500">
                {{ element.status }}
              </span>
              <span class="ml-2 text-xs text-gray-400">
                #{{ element.order }}
              </span>
            </div>
            <button
              v-if="isAdmin"
              @click="deleteTask(element.id)"
              class="ml-4 px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition"
            >
              Delete
            </button>
          </div>
        </transition>
      </template>
    </draggable>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import draggable from "vuedraggable";
import { echo } from "../../utils/echo";
import { useAuthStore } from "../stores/authStore";
import { useTaskStore } from "../stores/taskStore";
import AddTaskModal from "./modal/AddTaskModal.vue";

const auth = useAuthStore();
const taskStore = useTaskStore();
const isAdmin = computed(() => auth.user?.is_admin);

const showModal = ref(false);

const filterStatus = ref("");
const filterPriority = ref("");
const search = ref("");

async function fetchTasks(priority, status, searchTerm) {
  await taskStore.fetchTasks(priority, status);
  // Local search filter after backend fetch
  if (searchTerm) {
    taskStore.tasks = taskStore.tasks.filter(
      (task) =>
        task.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
        task.description.toLowerCase().includes(searchTerm.toLowerCase())
    );
  }
}

function applyFilters() {
  fetchTasks(filterPriority.value, filterStatus.value, search.value);
}

onMounted(async () => {
  await fetchTasks();
  const simplifiedTasks = taskStore.tasks.map((task) => ({
    id: task.id,
    title: task.title,
    order: task.order,
  }));
  console.log("Loaded tasks:", simplifiedTasks);

  echo
    .channel("tasks")
    .listen("TaskUpdated", () => fetchTasks())
    .listen("TaskDeleted", () => fetchTasks());
});

async function addTask(taskData) {
  const res = await taskStore.addTask(taskData);
  console.log("Task added:", res);
  await fetchTasks();
}

async function markCompleted(task) {
  const newStatus = task.completed ? "completed" : "pending";
  await taskStore.updateTask(task.id, { status: newStatus });
  await fetchTasks();
}

async function deleteTask(id) {
  await taskStore.deleteTask(id);
  await fetchTasks();
}

async function saveOrder() {
  const orders = {};
  taskStore.tasks.forEach((task, idx) => {
    task.order = idx + 1;
    orders[task.id] = task.order;
  });
  console.log("Reordering tasks:", orders);
  await taskStore.reorderTasks(orders);
  await fetchTasks();
}
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* Dragging effect styles */
.drag-ghost,
.drag-chosen {
  transition: background 0.2s, border 0.2s, box-shadow 0.2s, opacity 0.2s,
    transform 0.2s;
}

.drag-ghost {
  opacity: 0.5;
  background: #e0e7ff;
  border: 2px dashed #3b82f6;
  box-shadow: 0 0 10px #3b82f6;
  transform: scale(0.98);
}

.drag-chosen {
  background: #dbeafe;
  border: 2px solid #2563eb;
  box-shadow: 0 2px 12px #2563eb55;
  opacity: 0.85;
  transform: scale(1.03);
  z-index: 10;
}

.flex.items-center.justify-between.p-4.rounded.shadow.bg-white {
  transition: box-shadow 0.2s, transform 0.2s;
}
.flex.items-center.justify-between.p-4.rounded.shadow.bg-white:hover {
  box-shadow: 0 4px 16px #2563eb22;
  transform: scale(1.01);
}
</style>
