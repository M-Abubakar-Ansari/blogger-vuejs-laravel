<template>
  <div class="mb-4">
    <label v-if="label" :for="name" class="block text-gray-600 mb-1">{{ label }}</label>
    <input
      :id="name"
      :name="name"
      :type="type"
      :placeholder="placeholder"
      v-model="model"
      class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400"
    />
  </div>
</template>

<script setup>
import { defineProps, defineModel } from "vue"

defineProps({
  label: { type: String, default: "" },
  type: { type: String, default: "text" },
  placeholder: { type: String, default: "" },
  name: { type: String, default: "" }
})

const model = defineModel()
</script>
