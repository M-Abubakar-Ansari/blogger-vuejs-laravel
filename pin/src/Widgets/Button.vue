<template>
  <button :class="classes">
    <slot></slot>
  </button>
</template>

<script setup>
import { defineProps, computed } from "vue";

const props = defineProps({
  btn: {
    type: String,
    default: "s",
  },
});

const classes = computed(() => {
  if (props.btn === "p") {
    return `bg-amber-600 text-white font-semibold font-serif px-6 py-3 rounded-lg
            hover:bg-amber-700 transition shadow-lg hover:cursor-pointer`;
  } else {
    return `bg-transparent border border-amber-600 text-amber-600 font-semibold
            px-6 py-3 rounded-lg hover:bg-amber-600 hover:text-white transition shadow-inner
            hover:cursor-pointer font-serif`;
  }
});
</script>
