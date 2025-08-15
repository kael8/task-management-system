<template>
  <transition name="fade">
    <div
      v-if="show"
      class="fixed inset-0 z-50 flex items-center justify-center"
      style="background: rgba(30, 41, 59, 0.18); backdrop-filter: blur(2px)"
      @click.self="close"
    >
      <div
        class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-lg relative border border-gray-200"
      >
        <button
          @click="close"
          class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-3xl font-bold transition"
          aria-label="Close"
        >
          &times;
        </button>
        <h2 class="text-2xl font-bold text-gray-800 mb-4 text-center">
          Add New Task
        </h2>
        <hr class="mb-6 border-gray-200" />
        <form @submit.prevent="submit" class="flex flex-col gap-4">
          <div class="flex gap-3">
            <input
              v-model="task.title"
              placeholder="Task title..."
              class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-200 transition"
              required
            />
            <select
              v-model="task.priority"
              class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-200 transition"
            >
              <option value="low" class="text-green-600">Low</option>
              <option value="medium" class="text-yellow-600">Medium</option>
              <option value="high" class="text-red-600">High</option>
            </select>
          </div>
          <textarea
            v-model="task.description"
            placeholder="Description"
            class="px-4 py-2 border rounded-lg resize-none focus:outline-none focus:ring-2 focus:ring-blue-200 transition"
            rows="2"
          ></textarea>
          <div class="flex gap-3">
            <select
              v-model="task.status"
              class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-200 transition"
            >
              <option value="pending">Pending</option>
              <option value="completed">Completed</option>
            </select>
            <input
              v-model.number="task.order"
              type="number"
              min="0"
              placeholder="Order"
              class="w-24 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-200 transition"
            />
          </div>
          <button
            class="mt-2 bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition"
          >
            Add Task
          </button>
        </form>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { reactive, watch } from "vue";

const props = defineProps({
  show: Boolean,
});
const emit = defineEmits(["close", "add"]);

const task = reactive({
  title: "",
  description: "",
  status: "pending",
  order: 0,
  priority: "low",
});

watch(
  () => props.show,
  (val) => {
    if (val) {
      task.title = "";
      task.description = "";
      task.status = "pending";
      task.order = 0;
      task.priority = "low";
    }
  }
);

function close() {
  emit("close");
}

function submit() {
  emit("add", { ...task, completed: false });
  close();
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
</style>
