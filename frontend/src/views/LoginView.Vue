<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const auth = useAuthStore()

const email = ref('')
const password = ref('')
const loading = ref(false)
const error = ref('')
const errors = ref({})

async function handleLogin() {
  if (loading.value) {
    return
  }

  error.value = ''
  errors.value = {}

  if (!email.value.trim()) {
    errors.value.email = ['Email is required.']
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
    errors.value.email = ['Enter a valid email.']
  }

  if (!password.value) {
    errors.value.password = ['Password is required.']
  }

  if (Object.keys(errors.value).length > 0) {
    return
  }

  loading.value = true

  try {
    await auth.login(email.value, password.value)

    if (auth.user.role === 'manager') {
      router.push('/reports')
    } else {
      router.push('/prices')
    }

  } catch (err) {
    error.value = err.response?.data?.message
      || 'Unable to sign in. Please try again.'

    errors.value = err.response?.data?.errors || {}

  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="login-page">
    <form class="login-form" @submit.prevent="handleLogin" novalidate>

      <h1>Yasmina</h1>
      <p>Property Insurance Portal</p>

      <h2>Sign in</h2>

      <p v-if="error" class="error">
        {{ error }}
      </p>

      <div class="form-group">
        <label for="email">Email</label>

        <input
          id="email"
          type="email"
          v-model="email"
          placeholder="Enter your email"
          autocomplete="username"
        />

        <small v-if="errors.email" class="error">
          {{ errors.email[0] }}
        </small>
      </div>

      <div class="form-group">
        <label for="password">Password</label>

        <input
          id="password"
          type="password"
          v-model="password"
          placeholder="Enter your password"
          autocomplete="current-password"
        />

        <small v-if="errors.password" class="error">
          {{ errors.password[0] }}
        </small>
      </div>

      <button type="submit" :disabled="loading">
        {{ loading ? 'Signing in...' : 'Sign in' }}
      </button>

    </form>
  </div>
</template>

<style scoped>
.login-page {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background-color: #f5f7f6;
  padding: 20px;
}

.login-form {
  width: 100%;
  max-width: 420px;
  background-color: white;
  padding: 30px;
  border: 1px solid #ddd;
  border-radius: 10px;
}

h1 {
  color: #176b53;
  margin-bottom: 5px;
}

p {
  color: #666;
}

.form-group {
  margin-bottom: 20px;
}

label {
  display: block;
  margin-bottom: 8px;
}

input {
  width: 100%;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 5px;
}

button {
  width: 100%;
  padding: 12px;
  background-color: #176b53;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.error {
  color: #c62828;
  font-size: 14px;
}
</style>