<template>
  <p v-if="message" class="text-xs text-red-500 text-center -mt-4" role="alert">
    {{ message }}
  </p>
</template>

<script setup>
defineProps({
  message: String,
});
</script>
