<template>
  <transition name="fade-slide">
    <div
      v-if="visible"
      :class="[
        'fixed z-50 px-4 py-3 rounded shadow-lg max-w-md w-full border overflow-hidden',
        colorClasses,
        positionClass
      ]"
      role="alert"
    >
      <div class="flex justify-between items-start gap-4">
        <div v-html="message"></div>
        <button
          v-if="dismissable"
          @click="hide"
          class="text-xl font-bold text-gray-600 hover:text-gray-800"
        >
          ×
        </button>
      </div>

      <div class="absolute bottom-0 left-0 w-full h-1 bg-gray-200">
        <div
          class="h-1 bg-current transition-all ease-linear"
          :style="{ width: progress + '%' }"
        ></div>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { ref, computed, defineExpose, watch } from "vue"

const props = defineProps({
  color: { type: String, default: "red" },
  modelValue: { type: Boolean, default: false },
  position: { type: String, default: "top" }
})

const visible = ref(props.modelValue)
const message = ref("")
const dismissable = ref(true)
const currentColor = ref(props.color)
const progress = ref(0)

const emit = defineEmits(["update:modelValue"])

watch(visible, (val) => emit("update:modelValue", val))
watch(() => props.modelValue, (val) => (visible.value = val))

const colorMap = {
  error: "bg-red-100 text-red-800 border-red-300",
  success: "bg-green-100 text-green-800 border-green-300",
  info: "bg-blue-100 text-blue-800 border-blue-300",
  warning: "bg-yellow-100 text-yellow-800 border-yellow-300",
  debug: "bg-gray-100 text-gray-800 border-gray-300"
}

const colorClasses = computed(() => colorMap[currentColor.value] || colorMap.error)

const positionClass = computed(() => {
  return props.position === "bottom"
    ? "bottom-4 left-1/2 transform -translate-x-1/2"
    : "top-4 left-1/2 transform -translate-x-1/2"
})

let timeoutId = null
let progressTimer = null

function show_message(html, options = {}) {
  message.value = html
  dismissable.value = options.dismissable ?? true
  visible.value = true
  progress.value = 0

  if (options.color) {
    currentColor.value = options.color 
  }

  const timeout = options.timeout ?? 3
  if (timeoutId) clearTimeout(timeoutId)
  if (progressTimer) clearInterval(progressTimer)

  // Animate progress bar
  const interval = 50 // ms
  const step = 100 / ((timeout * 1000) / interval)
  progressTimer = setInterval(() => {
    progress.value += step
    if (progress.value >= 100) {
      clearInterval(progressTimer)
    }
  }, interval)

  // Hide after timeout
  timeoutId = setTimeout(() => {
    hide()
  }, timeout * 1000)
}

function hide() {
  visible.value = false
  message.value = ""
  progress.value = 0
  if (progressTimer) clearInterval(progressTimer)
}

defineExpose({ show_message, hide })
</script>

<style scoped>
/* Fade + Slide animation */
.fade-slide-enter-active,
.fade-slide-leave-active {
  transition: all 0.4s ease;
}
.fade-slide-enter-from {
  opacity: 0;
  transform: translateY(-20px);
}
.fade-slide-enter-to {
  opacity: 1;
  transform: translateY(0);
}
.fade-slide-leave-from {
  opacity: 1;
  transform: translateY(0);
}
.fade-slide-leave-to {
  opacity: 0;
  transform: translateY(-20px);
}
</style>
