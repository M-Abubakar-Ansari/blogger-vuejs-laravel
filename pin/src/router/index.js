import { createRouter, createWebHistory } from 'vue-router'
import Home from '@/comps/Home.vue'
import About from '@/comps/About.vue'
import Dashboard from '@/comps/Dashboard.vue'
import Browse from '@/comps/Browse.vue'
import Login from '@/comps/Login.vue'
import Signup from '@/comps/Signup.vue'
import Creator from '@/comps/Creator.vue'
import BlogShow from '@/comps/BlogShow.vue'

const routes = [
  { path: '/', name: 'Home', component: Home },
  { path: '/about', name: 'About', component: About },
  { path: '/dashboard', name: 'Dashboard', component: Dashboard },
  { path: '/browse', name: 'Browse', component: Browse },
  { path: '/login', name: 'Login', component: Login },
  { path: '/signup', name: 'Signup', component: Signup },
  { path: '/create', name: 'Create', component: Creator },
  { path: '/blog/:title+', name: 'Blog', component: BlogShow, props:true },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router
