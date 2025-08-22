<script setup>
import { ref, onMounted } from 'vue';
import { useAuthStore } from '@/store/accounts';
import axios from 'axios';
import Button from '@/Widgets/Button.vue';
import Alert from '@/Widgets/Alert.vue';

const store = useAuthStore();
const BACKEND = store.BACKEND;

const query = ref('');
const results = ref([]);
const loading = ref(false);
const error = ref('');
const alert_box = ref(null)

async function fetchPopularBlogs() {
  loading.value = true;
  error.value = '';
  try {
    const response = await axios.get(`${BACKEND}/api/search/`);
    results.value = response.data.results || response.data;
  } catch (e) {
    console.error(e);
    error.value = 'Failed to fetch blogs.';
  } finally {
    loading.value = false;
  }
}

async function performSearch() {
  if (!query.value.trim()) {
    fetchPopularBlogs();
    return;
  }

  loading.value = true;
  error.value = '';
  
  try {
    const response = await axios.get(`${BACKEND}/api/search/${query.value.replace(/ /g, '<.>')}`);
    results.value = response.data.results;
    console.log(response.data.results) //
  } catch (e) {
    console.error(e);
    error.value = 'Failed to fetch results.';
  } finally {
    loading.value = false;
  }
}

onMounted(() => {
  fetchPopularBlogs();
});
</script>

<template>
  <div class="p-4 max-w-4xl mx-auto font-sans">
    <h1 class="text-2xl font-bold mb-4">Search Blogs</h1>

    <div class="flex gap-2 mb-4">
      <input 
        v-model="query"
        @keyup.enter="performSearch"
        type="text"
        placeholder="Type your search query..."
        class="flex-1 px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-amber-400"
      />
      <button 
        @click="performSearch"
        class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700 transition"
      >
        Search
      </button>
    </div>

    <div v-if="loading" class="text-gray-500">Loading...</div>
    <div v-if="error" class="text-red-600">{{ error }}</div>
    <div v-if="!loading && results.length === 0 && query" class="text-gray-600">No results found.</div>

    <div v-if="results.length" class="space-y-4">
      <div v-for="blog in results" :key="blog.id" class="p-4 border rounded shadow-sm hover:shadow-md transition">
        <div class="w-full justify-between flex flex-row">
          <a :href="'/blog/'+blog.title"><h2 class="text-xl font-bold">{{ blog.title.replace(/<\.>/g, ' ')}}</h2></a>
          <Button @click="store.addToFavourite(blog.title)">Add to favs</Button>
        </div>
        <p class="text-gray-700 text-sm">Author: {{ blog.author }} | Category: {{ blog.catagory || 'N/A' }}</p>
        <p class="mt-2 text-gray-800">{{ blog.description }}</p>
        <p class="mt-1 text-gray-500 text-sm">Likes: {{ blog.likes }} | Readings: {{ blog.readings }}</p>
      </div>
    </div>
  </div>
</template>
