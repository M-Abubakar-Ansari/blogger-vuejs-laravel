<script setup>
import Card from "../Widgets/Card.vue";
import Button from "@/Widgets/Button.vue";
</script>

<template>
  <section
    class="relative bg-gradient-to-r from-yellow-50 via-yellow-100 to-amber-200 min-h-screen flex items-center justify-center text-gray-800 font-serif overflow-hidden"
  >
    <!-- Decorative Blobs -->
    <div
      class="absolute -top-32 -left-32 w-96 h-96 bg-amber-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"
    ></div>
    <div
      class="absolute -bottom-32 -right-32 w-96 h-96 bg-yellow-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"
    ></div>

    <div
      class="relative max-w-5xl mx-auto text-center px-6 bg-white/60 backdrop-blur-md rounded-2xl shadow-xl p-10"
    >
      <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
        Welcome to My Blog
      </h1>
      <p class="text-lg md:text-2xl mb-8 text-gray-700 dark:text-gray-800">
        Explore articles, tutorials, and insights on any topic!
      </p>
      <div class="flex flex-col sm:flex-row justify-center gap-4 mb-4">
        <router-link to="/browse">
          <Button btn="p">Explore</Button>
        </router-link>
        <router-link to="/create">
          <Button>Create</Button>
        </router-link>
      </div>
    </div>
  </section>

  <section class="py-20 bg-white text-gray-800">
    <div class="max-w-6xl mx-auto px-6 text-center">
      <h2 class="text-3xl md:text-4xl font-bold mb-12">Why Choose Us?</h2>

      <div class="grid md:grid-cols-3 gap-8">
        <div class="flex flex-col items-center p-6">
          <svg
            width="50px"
            height="50px"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
          >
            <g>
              <path fill="none" d="M0 0h24v24H0z" />
              <path
                d="M15.728 9.686l-1.414-1.414L5 17.586V19h1.414l9.314-9.314zm1.414-1.414l1.414-1.414-1.414-1.414-1.414 1.414 1.414 1.414zM7.242 21H3v-4.243L16.435 3.322a1 1 0 0 1 1.414 0l2.829 2.829a1 1 0 0 1 0 1.414L7.243 21z"
              />
            </g>
          </svg>
          <h3 class="text-xl font-semibold mb-2">Instant Blog Creation</h3>
          <p class="text-gray-600">
            Write, format, and publish your thoughts instantly with our intuitive editor.
          </p>
        </div>

        <div class="flex flex-col items-center p-6">
          <svg
            width="48px"
            height="48px"
            viewBox="0 0 48 48"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <circle
              cx="24"
              cy="11"
              r="7"
              fill="none"
              stroke="black"
              stroke-width="4"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
            <path
              d="M4 41C4 32.1634 12.0589 25 22 25"
              stroke="black"
              stroke-width="4"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
            <path
              d="M31 42L41 32L37 28L27 38V42H31Z"
              fill="none"
              stroke="black"
              stroke-width="4"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
          </svg>
          <h3 class="text-xl font-semibold mb-2">Dedicated Pen Name</h3>
          <p class="text-gray-600">
            Create under your unique pen name and build your literary identity.
          </p>
        </div>

        <div class="flex flex-col items-center p-6">
          <svg
            width="45px"
            height="45px"
            viewBox="0 0 16 16"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              fill="#000000"
              d="M2,1 C2.51283143,1 2.93550653,1.38604429 2.9932722,1.88337975 L3,2 L3,13 L14,13 C14.5523,13 15,13.4477 15,14 C15,14.51285 14.613973,14.9355092 14.1166239,14.9932725 L14,15 L3,15 C1.94563773,15 1.08183483,14.18415 1.00548573,13.1492661 L1,13 L1,2 C1,1.44772 1.44772,1 2,1 Z M6,7 C6.51283143,7 6.93550653,7.38604429 6.9932722,7.88337975 L7,8 L7,10 C7,10.5523 6.55228,11 6,11 C5.48716857,11 5.06449347,10.613973 5.0067278,10.1166239 L5,10 L5,8 C5,7.44771 5.44772,7 6,7 Z M10,3 C10.5523,3 11,3.44772 11,4 L11,10 C11,10.5523 10.5523,11 10,11 C9.44771,11 9,10.5523 9,10 L9,4 C9,3.44772 9.44771,3 10,3 Z M14,5 C14.5523,5 15,5.44772 15,6 L15,10 C15,10.5523 14.5523,11 14,11 C13.4477,11 13,10.5523 13,10 L13,6 C13,5.44772 13.4477,5 14,5 Z"
            />
          </svg>
          <h3 class="text-xl font-semibold mb-2">Live Dashboard</h3>
          <p class="text-gray-600">
            Track your readership, activity, and growth with real-time stats.
          </p>
        </div>
      </div>
    </div>
  </section>
  <section class="bg-gradient-to-r from-amber-100 via-yellow-100 to-yellow-200 py-16">
    <div class="max-w-5xl mx-auto px-6 text-center">
      <h2 class="text-3xl md:text-4xl font-bold mb-6">Start Your Journey Today 🚀</h2>
      <p class="text-lg mb-8 text-gray-700">
        Share your thoughts, ideas, and creativity with the world. Create your first blog
        in just minutes.
      </p>
      <router-link to="/create">
        <Button btn="p">Get Started</Button>
      </router-link>
    </div>
  </section>

  <footer class="bg-gray-900 text-gray-300 py-6 mt-12">
    <div
      class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center"
    >
      <p>&copy; {{ new Date().getFullYear() }} My Blog. All rights reserved.</p>
      <div class="flex gap-4 mt-4 md:mt-0">
        <router-link to="/about" class="hover:text-white">About</router-link>
        <router-link to="/contact" class="hover:text-white">Contact</router-link>
        <router-link to="/privacy" class="hover:text-white">Privacy</router-link>
      </div>
    </div>
  </footer>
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
