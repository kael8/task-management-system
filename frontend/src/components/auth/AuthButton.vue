<template>
  <button
    :type="type"
    :disabled="disabled"
    class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold text-base hover:bg-blue-700 shadow-lg transition disabled:opacity-60 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-blue-500"
    :aria-busy="loading"
  >
    <span v-if="!loading"><slot /></span>
    <span v-else class="animate-pulse">{{ loadingText }}</span>
  </button>
</template>

<script setup>
defineProps({
  type: { type: String, default: "submit" },
  disabled: { type: Boolean, default: false },
  loading: { type: Boolean, default: false },
  loadingText: { type: String, default: "Processing…" },
});
</script>
