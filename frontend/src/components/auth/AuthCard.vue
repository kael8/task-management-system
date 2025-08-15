<template>
  <div
    class="bg-white border border-gray-200 rounded-2xl shadow-2xl px-8 py-10 w-full max-w-md flex flex-col gap-8 transition-transform duration-300 ease-in-out hover:scale-105"
    :aria-label="ariaLabel"
  >
    <slot />
  </div>
</template>

<script setup>
defineProps({
  ariaLabel: { type: String, default: "Auth Card" },
});
</script>
