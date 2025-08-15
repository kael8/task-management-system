<template>
  <Navigation />
  <div class="p-8 text-center">
    <h1 class="text-3xl font-bold">Welcome to your Dashboard!</h1>
    <TaskList />
    <button
      @click="goToLogin"
      class="mt-8 px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition"
    >
      Go to Login
    </button>
  </div>
</template>

<script setup>
import { useRouter } from "vue-router";
import Navigation from "../components/Navigation.vue";
import TaskList from "../components/TaskList.vue";
const router = useRouter();

function goToLogin() {
  console.log("Navigating to Login");
  router.push("/login");
}
</script>
