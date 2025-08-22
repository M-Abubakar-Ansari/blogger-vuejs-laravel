<script setup>
import { ref, onMounted, computed, watch } from "vue";
import axios from "axios";
import Plotly from "plotly.js-dist";
import { useAuthStore } from "@/store/accounts";

const tab = ref(0);
const store = useAuthStore();
const BACKEND = store.BACKEND;

const user = localStorage.getItem("username") || null;
const author = localStorage.getItem("pname") || null;

const blogs = ref([]);
const loading = ref(true);
const a = ref("")
// Fetch user's blogs
async function fetchBlogs() {
  loading.value = true;
  try {
    const res = await axios.get(`${BACKEND}/api/blogs/author/${author}`);
    blogs.value = res.data.blogs || [];
  } catch (e) {
    console.error("Error fetching blogs:", e);
  } finally {
    loading.value = false;
    renderChart();
  }
}

async function fetchFavs() {
  try {
    const response = await axios.get(`${BACKEND}/api/favs/${encodeURIComponent(user)}`)
    store.favs = response.data.favs
  } catch (error) {
    //
  }
}

// Computed totals
const totalBlogs = computed(() => blogs.value.length);
const totalViews = computed(() =>
  blogs.value.reduce((sum, b) => sum + (b.readings || 0), 0)
);
const totalLikes = computed(() =>
  blogs.value.reduce((sum, b) => sum + (b.likes || 0), 0)
);

// Chart rendering
function renderChart() {
  if (!blogs.value.length || loading.value) return;

  const xLabels = blogs.value.map((_, i) => i + 1);
  const blogTitles = blogs.value.map((b) => b.title.replace(/<\.>/g, " "));
  const views = blogs.value.map((b) => b.readings || 0);
  const likes = blogs.value.map((b) => b.likes || 0);

  const traceViews = {
    x: xLabels,
    y: views,
    type: "scatter",
    mode: "lines+markers",
    name: "Views",
    line: { color: "rgba(54, 162, 235, 0.9)", width: 3 },
    marker: { size: 8, color: "rgba(54, 162, 235, 1)" },
    text: blogTitles,
    hovertemplate:
      "<b>Blog:</b> %{text}<br><b>Views:</b> %{y}<br><extra></extra>",
  };

  const traceLikes = {
    x: xLabels,
    y: likes,
    type: "scatter",
    mode: "lines+markers",
    name: "Likes",
    line: { color: "rgba(255, 99, 132, 0.9)", width: 3 },
    marker: { size: 8, color: "rgba(255, 99, 132, 1)" },
    text: blogTitles,
    hovertemplate:
      "<b>Blog:</b> %{text}<br><b>Likes:</b> %{y}<br><extra></extra>",
  };

  const layout = {
    title: { text: "📈 Blog Performance (Views & Likes)", x: 0.5 },
    xaxis: { title: "Blogs", type: "category" },
    yaxis: { title: "Count" },
    height: 420,
    plot_bgcolor: "#fef9c3",
    paper_bgcolor: "#fff9e6",
    legend: { orientation: "h", y: -0.25, x: 0.5, xanchor: "center" },
  };

  Plotly.newPlot("blogChart", [traceViews, traceLikes], layout, {
    displaylogo: false,
    responsive: true,
  });
}
async function onmount() {
  await fetchFavs()
  await fetchBlogs()
}
onMounted(onmount);
watch(blogs, renderChart);
</script>

<template>
  <!-- Header -->
  <div class="flex flex-col sm:flex-row justify-between items-center p-4 bg-amber-200 shadow-md gap-2 sm:gap-4">
    <h2 class="text-3xl font-bold font-serif">My Dashboard</h2>
    <div class="flex gap-3 items-center">
      <select
        v-model="tab"
        class="bg-amber-600 text-white font-semibold px-6 py-2 rounded-sm hover:bg-amber-700 transition shadow-md font-serif"
      >
        <option :value="0">Dashboard</option>
        <option :value="1">Blogs</option>
        <option :value="2">Favourites</option>
      </select>
      <span class="text-amber-700 font-semibold font-serif">
        {{ author }} (@{{ user }})
      </span>
    </div>
  </div>

  <section class="min-h-screen bg-gray-50 py-6 px-4">
    <div v-show="tab === 0" class="max-w-6xl mx-auto space-y-6">
      <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-amber-100 rounded-xl shadow p-6 text-center hover:scale-105 transition">
          <h3 class="text-lg font-semibold">Total Blogs</h3>
          <p class="text-3xl font-bold text-yellow-600">{{ totalBlogs }}</p>
        </div>
        <div class="bg-amber-100 rounded-xl shadow p-6 text-center hover:scale-105 transition">
          <h3 class="text-lg font-semibold">Total Views</h3>
          <p class="text-3xl font-bold text-yellow-600">{{ totalViews }}</p>
        </div>
        <div class="bg-amber-100 rounded-xl shadow p-6 text-center hover:scale-105 transition">
          <h3 class="text-lg font-semibold">Total Likes</h3>
          <p class="text-3xl font-bold text-yellow-600">{{ totalLikes }}</p>
        </div>
      </div>

      <!-- Chart -->
      <div class="mt-8 bg-amber-100 rounded-xl shadow h-[440px] flex justify-center items-center">
        <div v-show="loading" class="text-gray-700 text-lg animate-pulse">Loading chart...</div>
        <div v-show="!loading" id="blogChart"></div>
      </div>
    </div>

    <!-- Blogs Tab -->
    <div v-show="tab === 1" class="max-w-6xl mx-auto grid md:grid-cols-2 gap-6">
      <div
        v-for="blog in blogs"
        :key="blog.id"
        class="bg-amber-100 rounded-xl shadow p-4 hover:scale-105 transition"
      >
        <a :href="'/blog/' + blog.title">
          <h3 class="text-xl font-bold mb-2">{{ blog.title.replace(/<\.>/g, " ") }}</h3>
          <p class="text-gray-600 mb-2">{{ blog.description || "No description" }}</p>
          <div class="flex gap-4 text-sm text-gray-700">
            <span>👁 {{ blog.readings }}</span>
            <span>❤️ {{ blog.likes }}</span>
          </div>
        </a>
      </div>
    </div>
    <div v-show="tab === 2" class="max-w-6xl mx-auto grid md:grid-cols-2 gap-6">
      <div
        v-for="blog in store.favs"
        :key="blog.id"
        class="bg-amber-100 rounded-xl shadow p-4 hover:scale-105 transition"
      >
        <a :href="'/blog/' + blog.title">
          <h3 class="text-xl font-bold mb-2">{{ blog.title.replace(/<\.>/g, " ") }}</h3>
          <p class="text-gray-600 mb-2">{{ blog.description || "No description" }}</p>
          <div class="flex gap-4 text-sm text-gray-700">
            <span>👁 {{ blog.readings }}</span>
            <span>❤️ {{ blog.likes }}</span>
          </div>
        </a>
      </div>
    </div>
  </section>
</template>
