<template>
  <div class="flex flex-col gap-3">
    <label :for="id" class="text-sm font-semibold text-gray-700">{{
      label
    }}</label>
    <input
      :id="id"
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
      :type="type"
      :required="required"
      :placeholder="placeholder"
      :autocomplete="autocomplete"
      :minlength="minlength"
      :aria-required="required"
      :aria-invalid="ariaInvalid"
      class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition placeholder-gray-400 text-base"
    />
  </div>
</template>

<script setup>
defineProps({
  id: String,
  label: String,
  modelValue: String,
  type: { type: String, default: "text" },
  required: { type: Boolean, default: false },
  placeholder: String,
  autocomplete: String,
  minlength: Number,
  ariaInvalid: { type: Boolean, default: false },
});
defineEmits(["update:modelValue"]);
</script>
