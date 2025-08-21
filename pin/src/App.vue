<script setup>
import { ref, onMounted, onUnmounted, watch } from "vue";
import { useAuthStore } from "./store/accounts";
import { useRoute } from "vue-router";
import { computed } from "vue";

const route = useRoute();
const store = useAuthStore();
const auth = ref(localStorage.getItem('auth') === "true")
const user = ref(localStorage.getItem('username'))
const mail = ref(localStorage.getItem('email'))
const pname = ref(localStorage.getItem('pname'))

function linkClass(path) {
  return computed(() => {
    const base = "transition-all duration-200";
    const active = route.path === path
      ? "font-serif underline text-amber-500 font-bold"
      : "text-gray-700 hover:text-amber-500";
    return `${base} ${active}`;
  }).value;
}

const hideOnRoutes = ["/signup", "/login", "/create", '/dashboard'];
const showHeader = computed(() => !hideOnRoutes.includes(route.path));

const headerRef = ref(null);
const contentPadding = ref(0);

const updatePadding = () => {
  contentPadding.value = hideOnRoutes.includes(route.path)
    ? 0
    : headerRef.value?.offsetHeight || 0;
};

onMounted(() => {
  updatePadding();
  window.addEventListener("resize", updatePadding);
});

// Update padding whenever route changes
watch(
  () => route.path,
  () => {
    updatePadding();
  }
);

onUnmounted(() => {
  window.removeEventListener("resize", updatePadding);
});
</script>

<template>
  <header
    v-if="showHeader"
    ref="headerRef"
    class="w-full fixed top-0 left-0 z-50 bg-white/80 backdrop-blur-md shadow-md 
           flex items-center justify-center gap-8 px-8 py-4 font-serif text-gray-700"
  >
    <router-link to="/" :class="linkClass('/')">Home</router-link>
    <router-link to="/about" :class="linkClass('/about')">About</router-link>
    <router-link to="/browse" :class="linkClass('/browse')">Browse</router-link>
    <router-link to="/create" :class="linkClass('/create')">Create</router-link>
    <router-link v-if="auth" to="/dashboard" :class="linkClass('/dashboard')">Dashboard</router-link>
    <router-link v-if="!auth" to="/login" :class="linkClass('/login')">Login</router-link>
    <router-link v-if="!auth" to="/signup" :class="linkClass('/signup')">Signup</router-link>
  </header>

  <div :style="{ paddingTop: contentPadding + 'px' }">
    <div class="overflow-hidden">
      <router-view :key="$route.fullPath" class="animate-fade-slide" />
    </div>
  </div>
</template>

<style scoped>
/* Subtle hover underline animation */
header router-link {
  position: relative;
  padding-bottom: 2px;
}
header router-link::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: 0;
  width: 0%;
  height: 2px;
  background-color: #b7791f; /* amber-600 */
  transition: width 0.3s ease;
}
header router-link:hover::after {
  width: 100%;
}
@keyframes fadeSlide {
  0% {
    opacity: 0;
    transform: translateY(1rem);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-slide {
  animation: fadeSlide 0.5s ease-out forwards;
}
</style>