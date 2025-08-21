<template>
  <div
    class="max-w-sm w-full bg-white rounded-2xl shadow-lg overflow-hidden
           hover:shadow-2xl transition-shadow duration-300 border border-gray-200 "
  >
    <div v-if="$slots.header" class="p-4 border-b border-gray-200">
      <slot name="header"></slot>
    </div>
    <div class="p-4">
      <slot name="content"></slot>
    </div>
    <div v-if="$slots.footer" class="p-4 border-t border-gray-200">
      <slot name="footer"></slot>
    </div>
  </div>
</template>
