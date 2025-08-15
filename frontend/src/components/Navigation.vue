<template>
  <nav
    class="flex items-center justify-between px-8 py-4 bg-white shadow-lg border-b border-gray-100"
  >
    <div class="flex items-center gap-6">
      <router-link
        to="/dashboard"
        class="flex items-center gap-2 font-semibold text-blue-700 hover:text-blue-900 transition"
        :class="{ 'underline text-blue-900': $route.path === '/dashboard' }"
        v-if="isAuthenticated"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6m-6 0v6m0-6H7m6 0h6"
          />
        </svg>
        Dashboard
      </router-link>
      <router-link
        to="/login"
        class="flex items-center gap-2 font-semibold text-blue-700 hover:text-blue-900 transition"
        :class="{ 'underline text-blue-900': $route.path === '/login' }"
        v-if="!isAuthenticated"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M15 12h7m-7 0a7 7 0 11-14 0 7 7 0 0114 0z"
          />
        </svg>
        Login
      </router-link>
      <router-link
        to="/register"
        class="flex items-center gap-2 font-semibold text-blue-700 hover:text-blue-900 transition"
        :class="{ 'underline text-blue-900': $route.path === '/register' }"
        v-if="!isAuthenticated"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 4v16m8-8H4"
          />
        </svg>
        Register
      </router-link>
    </div>
    <div class="flex items-center gap-4" v-if="isAuthenticated">
      <span class="text-gray-700 font-medium flex items-center gap-2">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5 text-blue-600"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <circle
            cx="12"
            cy="8"
            r="4"
            stroke="currentColor"
            stroke-width="2"
            fill="none"
          />
          <path
            stroke="currentColor"
            stroke-width="2"
            d="M4 20v-2a8 8 0 0116 0v2"
          />
        </svg>
        {{ auth.user?.name }}
      </span>
      <button
        @click="logout"
        class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition flex items-center gap-2"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2h-4a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1"
          />
        </svg>
        Logout
      </button>
    </div>
  </nav>
</template>

<script setup>
import { useAuthStore } from "../stores/authStore";
import { computed } from "vue";
import { useRouter, useRoute } from "vue-router";

const auth = useAuthStore();
const router = useRouter();
const $route = useRoute();

const isAuthenticated = computed(() => !!auth.user);

function logout() {
  auth.logout();
  router.push("/login");
}
</script>
