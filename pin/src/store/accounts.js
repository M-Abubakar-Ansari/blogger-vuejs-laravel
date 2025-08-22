import axios from 'axios'
import { defineStore } from 'pinia'
import { reactive, ref } from 'vue'

export const useAuthStore = defineStore('auth', () => {
  const BACKEND = 'http://localhost:8080'
  const auth = ref(localStorage.getItem('auth'))
  const mail = ref(localStorage.getItem('email'))
  const name = ref(localStorage.getItem('username'))
  const author = ref(localStorage.getItem('pname'))
  const favs = ref([])
  async function addToFavourite(title, box) {
    try {
      const response = await axios.post(`${BACKEND}/api/add-fav`, 
        {
          name: name.value,
          title: title
        }
      )
      favs.value = response.data.favs
      return response.data.message
    } catch (error) {
      console.log(error.response)
    }
  }
  return {
    BACKEND,
    favs,
    addToFavourite
  }
})
