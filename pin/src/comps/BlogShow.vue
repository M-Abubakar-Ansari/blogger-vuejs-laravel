<script setup>
import { ref, watch, onMounted } from 'vue';
import axios from 'axios';
import { useAuthStore } from '@/store/accounts';
import Button from '@/Widgets/Button.vue';
const props = defineProps({
  title: {
    type: String,
    required: true
  }
});

const store = useAuthStore();
const BACKEND = store.BACKEND;
const like = ref(0)
const blog = ref(null);
const loading = ref(true);
const error = ref('');
const blogTitle = Array.isArray(props.title) ? props.title[0] : props.title;
const auth = localStorage.getItem('auth')

async function fetchBlog() {
  if (!props.title) return;
  loading.value = true;
  error.value = '';
  
  try {
    const response = await axios.get(`${BACKEND}/api/blog/${encodeURIComponent(props.title)}`);
    blog.value = response.data.blog;
    if (response.status===200){
      await axios.post(`${BACKEND}/api/update_views`,
        {
          name: localStorage.getItem('username'),
          blog: blogTitle
        }
      )
    }
  } catch (e) {
    console.error(e);
    error.value = 'Failed to fetch blog.';
  } finally {
    loading.value = false;
  }
}
async function likeit() {
  try {
    const response = await axios.post(`${BACKEND}/api/update_likes`, 
      {
        name: localStorage.getItem('username'),
        blog: blogTitle
      }
    )
    like.value = response.data.likes
  } catch (error) {
    console.log(error)
  }
}
// Fetch blog on mount and whenever title changes
onMounted(fetchBlog);
watch(() => props.title, fetchBlog);
</script>

<template>
  <div class="preview-container flex justify-center px-2 py-8 bg-gray-100">
    <div v-if="loading" class="text-gray-500">Loading blog...</div>
    <div v-else-if="error" class="text-red-600">{{ error }}</div>
    <div v-else-if="blog" class="preview max-w-3xl w-full bg-white shadow-lg rounded-lg overflow-hidden">
      <div class="bg-amber-600 px-6 py-4">
      <div>
          <h1 class="text-white text-2xl font-bold">{{ blog.title.replace(/<\.>/g, ' ') || "Untitled Article" }}</h1>
          <p class="text-gray-200 text-sm mt-1">Author: {{ blog.author }} | Category: {{ blog.catagory || 'N/A' }}</p>
      </div>
      <Button @click="likeit" :disabled="!auth" btn="p">❤️: {{ like }}</Button>
      </div>
      <div v-html="blog.blog_text" class="preview-content px-8 py-6 text-gray-800 leading-relaxed"></div>
    </div>
    <div v-else class="text-gray-600">Blog not found.</div>
  </div>
</template>
<style scoped>
.preview-container {
  min-height: 100%;
}

:deep(.preview-content h1) { font-size: 2rem; font-weight: bold; margin: 1rem 0; }
:deep(.preview-content h2) { font-size: 1.75rem; font-weight: bold; margin: 0.75rem 0; }
:deep(.preview-content h3) { font-size: 1.5rem; font-weight: bold; margin: 0.5rem 0; }

:deep(.preview-content p) { font-size: 1.05rem; margin: 0.75rem 0; line-height: 1.7; }

:deep(.preview-content ul) { list-style-type: disc; margin-left: 1.5rem; }
:deep(.preview-content ol) { list-style-type: decimal; margin-left: 1.5rem; }
:deep(.preview-content li) { margin: 0.4rem 0; }

:deep(.preview-content blockquote) {
  border-left: 4px solid #ccc;
  padding-left: 1rem;
  font-style: italic;
  color: #555;
  margin: 1rem 0;
}

:deep(.preview-content pre) {
  background: #f8f8f8;
  padding: 0.75rem;
  border-radius: 6px;
  overflow-x: auto;
  margin: 1rem 0;
}

:deep(.preview-content code) {
  background: #f1f1f1;
  padding: 0.2rem 0.4rem;
  border-radius: 4px;
  font-size: 0.95rem;
}
</style>
