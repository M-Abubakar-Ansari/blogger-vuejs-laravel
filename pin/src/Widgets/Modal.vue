<script setup>
import { onMounted, onBeforeUnmount, watch, ref } from 'vue';

const props = defineProps({
  /** v-model */
  modelValue: { type: Boolean, default: false },

  /** Optional title (renders only if provided) */
  title: { type: String, default: '' },

  /** Show the “X” close button */
  closeButton: { type: Boolean, default: true },

  /** Close when clicking backdrop */
  closeOnBackdrop: { type: Boolean, default: true },

  /** Close on ESC key */
  closeOnEsc: { type: Boolean, default: true },

  /** Prevent scroll on body when open */
  lockScroll: { type: Boolean, default: true },

  /** Size presets */
  size: {
    type: String,
    default: 'md', // sm | md | lg | xl | 2xl
    validator: v => ['sm', 'md', 'lg', 'xl', '2xl'].includes(v)
  }
});

const emit = defineEmits(['update:modelValue', 'open', 'close']);

const sizes = {
  sm: 'max-w-sm',
  md: 'max-w-md',
  lg: 'max-w-lg',
  xl: 'max-w-xl',
  '2xl': 'max-w-2xl'
};

const isOpen = ref(props.modelValue);
watch(() => props.modelValue, v => {
  isOpen.value = v;
  handleBodyScroll(v);
  v ? emit('open') : emit('close');
});

function close() {
  emit('update:modelValue', false);
}

function onBackdrop(e) {
  if (!props.closeOnBackdrop) return;
  // Close only if click target is the overlay itself
  if (e.target === e.currentTarget) close();
}

function onKeydown(e) {
  if (!props.closeOnEsc) return;
  if (e.key === 'Escape') close();
}

function handleBodyScroll(lock) {
  if (!props.lockScroll) return;
  const body = document.body;
  lock ? body.classList.add('overflow-hidden') : body.classList.remove('overflow-hidden');
}

onMounted(() => {
  document.addEventListener('keydown', onKeydown);
  handleBodyScroll(isOpen.value);
});

onBeforeUnmount(() => {
  document.removeEventListener('keydown', onKeydown);
  handleBodyScroll(false);
});
</script>

<template>
  <Teleport to="body">
    <transition name="fade">
      <div
        v-if="isOpen"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
        @click="onBackdrop"
        aria-modal="true"
        role="dialog"
      >
        <transition name="pop">
          <div
            class="w-full mx-4 rounded-2xl bg-white shadow-2xl overflow-hidden"
            :class="sizes[size]"
            @click.stop
          >
            <!-- Header -->
            <div v-if="title || $slots.header || closeButton" class="flex items-center justify-between px-5 py-4 border-b">
              <div class="min-w-0">
                <slot name="header">
                  <h3 v-if="title" class="text-lg font-semibold truncate">{{ title }}</h3>
                </slot>
              </div>

              <button
                v-if="closeButton"
                type="button"
                aria-label="Close"
                class="ml-4 inline-flex items-center justify-center rounded-full p-2 hover:bg-gray-100 text-gray-500"
                @click="close"
              >
                <!-- X icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>

            <!-- Body -->
            <div class="px-5 py-4">
              <slot />
            </div>

            <!-- Footer -->
            <div v-if="$slots.footer" class="px-5 py-4 border-t bg-gray-50">
              <slot name="footer" />
            </div>
          </div>
        </transition>
      </div>
    </transition>
  </Teleport>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 150ms ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }

.pop-enter-active, .pop-leave-active { transition: transform 160ms ease, opacity 160ms ease; }
.pop-enter-from, .pop-leave-to { transform: translateY(8px) scale(0.98); opacity: 0; }
</style>
