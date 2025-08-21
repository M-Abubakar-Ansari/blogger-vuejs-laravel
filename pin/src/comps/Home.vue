<script setup>
import Card from '../Widgets/Card.vue'
import Button from '@/Widgets/Button.vue';
</script>

<template>
  <section
    class="relative bg-gradient-to-r from-yellow-50 via-yellow-100 to-amber-200 
           min-h-screen flex items-center justify-center text-gray-800 font-serif"
  >
    <div class="max-w-5xl mx-auto text-center px-6">
      <h1
        class="text-4xl md:text-6xl font-bold mb-6 leading-tight"
      >
        Welcome to My Blog
      </h1>
      <p class="text-lg md:text-2xl mb-8 text-gray-700 dark:text-gray-800">
        Explore articles, tutorials, and insights on any topic!
      </p>
      <div class="flex flex-col sm:flex-row justify-center gap-4 mb-12">
        <router-link
          to="/browse"
        >
          <Button btn="p">Explore</Button>
        </router-link>
        <router-link
          to="/create"
        >
          <Button>Create</Button>
        </router-link>
      </div>
    </div>
  </section>
</template>

<style scoped>
h1 {
  animation: float 3s ease-in-out infinite alternate;
}

@keyframes float {
  from {
    transform: translateY(0px);
  }
  to {
    transform: translateY(-10px);
  }
}
</style>
