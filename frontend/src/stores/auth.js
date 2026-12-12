import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../services/api'

export const useAuthStore = defineStore('auth', () => {

  const user = ref(
    JSON.parse(localStorage.getItem('user'))
  )

  const token = ref(localStorage.getItem('token'))

  const isAuthenticated = computed(() => {
    return !!token.value
  })

  async function login(email, password) {

    const response = await api.post('/login', {
      email: email,
      password: password
    })

    user.value = response.data.user
    token.value = response.data.token

    localStorage.setItem('user', JSON.stringify(user.value))
    localStorage.setItem('token', token.value)
  }

  async function logout() {

    await api.post('/logout')

    user.value = null
    token.value = null

    localStorage.removeItem('user')
    localStorage.removeItem('token')
  }

  return {
    user,
    token,
    isAuthenticated,
    login,
    logout
  }
})