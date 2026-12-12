<script setup>
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()

const loading = ref(false)
const error = ref('')

async function handleLogout() {
  if (loading.value) {
    return
  }

  loading.value = true
  error.value = ''

  try {
    await auth.logout()
    router.push('/login')
  } catch (err) {
    error.value = err.response?.data?.message
      || 'Unable to logout. Please try again.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <nav class="navbar">

    <h2>Yasmina</h2>

    <div class="nav-links">

      <RouterLink to="/prices">
        Compare Prices
      </RouterLink>

      <RouterLink to="/policies">
        Policies
      </RouterLink>

      <RouterLink
        v-if="auth.user?.role === 'manager'"
        to="/reports"
      >
        Reports
      </RouterLink>

    </div>

    <div class="user-info">

      <span>{{ auth.user?.name }}</span>

      <span class="role">
        {{ auth.user?.role }}
      </span>

      <button
        @click="handleLogout"
        :disabled="loading"
      >
        {{ loading ? 'Signing out...' : 'Logout' }}
      </button>

    </div>

    <p v-if="error" class="error">
      {{ error }}
    </p>

  </nav>
</template>

<style scoped>
.navbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 20px;
  padding: 15px 30px;
  background-color: #176b53;
  color: white;
}

.navbar h2 {
  margin: 0;
}

.nav-links {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
}

.nav-links a {
  color: white;
  text-decoration: none;
}

.router-link-active {
  font-weight: bold;
  text-decoration: underline !important;
}

.user-info {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 12px;
}

.role {
  background-color: #ffffff22;
  padding: 5px 10px;
  border-radius: 5px;
}

button {
  background-color: white;
  color: #176b53;
  border: none;
  padding: 8px 15px;
  border-radius: 5px;
  cursor: pointer;
}

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.error {
  color: #ffdddd;
}

@media (max-width: 600px) {
  .navbar {
    flex-direction: column;
    align-items: flex-start;
  }
}
</style>