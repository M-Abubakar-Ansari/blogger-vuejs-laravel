<script setup>
import Card from '../Widgets/Card.vue';
</script>

<template>
  <section
    class="relative bg-gradient-to-r from-yellow-50 via-yellow-100 to-amber-200 
           min-h-screen flex flex-col items-center justify-center text-gray-800 font-serif px-6 py-12"
  >
    <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight text-center">
      About Us
    </h1>
    <p class="text-lg md:text-xl text-gray-700 max-w-3xl text-center mb-12">
      Welcome to our literary-inspired blog! Here, we share insights, tutorials, and stories
      about web development, modern technologies, and the art of building elegant web experiences.
    </p>
    <Card class="max-w-xl w-full">
      <template #header>
        <h2 class="text-xl font-semibold text-gray-800">
          Our Mission
        </h2>
      </template>
      <template #content>
        <p class="text-gray-600">
          We aim to combine the elegance of classic literature with modern coding practices.
          Every post is crafted to inspire both technical mastery and aesthetic appreciation.
        </p>
      </template>
      <template #footer>
        <p class="text-sm text-gray-500">
          Crafted with ❤️ and Tailwind CSS
        </p>
      </template>
    </Card>
  </section>
</template>
