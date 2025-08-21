<script setup>
import { onMounted, ref, computed, watch } from "vue";
import axios from "axios";
import { useAuthStore } from "@/store/accounts";
import Plotly from "plotly.js-dist";

const tab = ref(0);
const store = useAuthStore();
const user = localStorage.getItem("username");
const author = localStorage.getItem("pname");
const BACKEND = store.BACKEND;
const blogs = ref([]);

async function fetchBlogs() {
  try {
    const res = await axios.get(`${BACKEND}/api/blogs/author/${author}`);
    blogs.value = res.data.blogs || [];
  } catch (e) {
    console.error("Error fetching blogs:", e);
  }
}

const totalBlogs = computed(() => blogs.value.length);
const totalViews = computed(() =>
  blogs.value.reduce((sum, b) => sum + (b.readings || 0), 0)
);
const totalLikes = computed(() =>
  blogs.value.reduce((sum, b) => sum + (b.likes || 0), 0)
);

// Chart rendering function
function renderChart() {
  if (!blogs.value.length) return;

  const xLabels = blogs.value.map((_, i) => i + 1);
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
  };

  const traceLikes = {
    x: xLabels,
    y: likes,
    type: "scatter",
    mode: "lines+markers",
    name: "Likes",
    line: { color: "rgba(255, 99, 132, 0.9)", width: 3 },
    marker: { size: 8, color: "rgba(255, 99, 132, 1)" },
  };

  const layout = {
    title: {
      text: "📈 Blog Performance (Views & Likes)",
      x: 0.5,
      font: { size: 20, family: "Arial", color: "#222" },
    },
    xaxis: {
      title: "Blogs",
      automargin: true,
      tickfont: { size: 13 },
      type: 'category'
    },
    yaxis: {
      title: "Count",
      zeroline: false,
      gridcolor: "rgba(200,200,200,0.3)",
    },
    plot_bgcolor: "#f9f9f9",
    paper_bgcolor: "#fdf6e3",
    legend: {
      orientation: "h",
      y: -0.3,
      x: 0.5,
      xanchor: "center",
    },
    height: 420,
  };

  Plotly.newPlot("blogChart", [traceViews, traceLikes], layout, {
    responsive: true,
    displaylogo: false,
  });
}

onMounted(fetchBlogs);

// re-render chart when blogs change
watch(blogs, renderChart);
</script>

<template>
  <section class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div
      class="flex flex-col sm:flex-row justify-between items-center p-4 bg-amber-200 shadow-md gap-2 sm:gap-4 mb-5"
    >
      <select
        v-model="tab"
        class="bg-amber-600 text-white font-semibold px-6 py-[9px] rounded-sm hover:bg-amber-700 transition shadow-lg font-serif"
      >
        <option :value="0">Dashboard</option>
        <option :value="1">Blogs</option>
      </select>
      <h3 class="text-xl font-bol font-serif">{{ author }} (@{{ user }})</h3>
    </div>

    <!-- Dashboard -->
    <div v-if="tab === 0" class="max-w-6xl mx-auto">
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-amber-100 rounded-xl shadow p-6 text-center">
            <h3 class="text-lg font-semibold">Total Blogs</h3>
            <p class="text-3xl font-bold text-yellow-600">{{ totalBlogs }}</p>
            </div>
            <div class="bg-amber-100 rounded-xl shadow p-6 text-center">
            <h3 class="text-lg font-semibold">Total Views</h3>
            <p class="text-3xl font-bold text-yellow-600">{{ totalViews }}</p>
            </div>
            <div class="bg-amber-100 rounded-xl shadow p-6 text-center">
            <h3 class="text-lg font-semibold">Total Likes</h3>
            <p class="text-3xl font-bold text-yellow-600">{{ totalLikes }}</p>
            </div>
        </div>
        <div id="blogChart" class="mt-8 bg-amber-100 rounded-xl shadow p-6 h-fit"></div>
    </div>

    <div v-if="tab === 1" class="max-w-6xl mx-auto grid md:grid-cols-2 gap-6">
      <div
        v-for="blog in blogs"
        :key="blog.id"
        class="bg-amber-100 rounded-xl shadow p-4"
      >
        <a :href="'/blog/' + blog.title">
          <h3 class="text-xl font-bold mb-2">{{ blog.title.replace(/<\.>/g, " ") }}</h3>
          <p class="text-gray-600">{{ blog.description || "No description" }}</p>
          <div class="flex flex-row w-full gap-4">
            <p class="text-sm mt-2">👁 {{ blog.readings }}</p>
            <p class="text-sm mt-2">❤️ {{ blog.likes }}</p>
          </div>
        </a>
      </div>
    </div>
  </section>
</template>
