import { defineStore } from 'pinia'
import { reactive } from 'vue'

export const useAuthStore = defineStore('auth', () => {
  const BACKEND = 'http://localhost:8080'

  return {
    BACKEND,
  }
})
