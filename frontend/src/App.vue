<script setup>
import { RouterView } from 'vue-router'
import { useAuthStore } from './stores/auth'
import Navbar from './components/Navbar.vue'

const auth = useAuthStore()
</script>

<template>

  <Navbar v-if="auth.isAuthenticated" />

  <RouterView />

</template>