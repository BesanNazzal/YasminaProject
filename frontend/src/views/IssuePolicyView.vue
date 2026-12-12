<script setup>
import { useRoute } from 'vue-router'

const route = useRoute()

const insuranceProvider = route.query.insuranceProvider
const propertyCost = route.query.propertyCost
const contentsCost = route.query.contentsCost
</script>

<template>
  <main class="page">

    <h1>Issue Policy</h1>

    <p>Insurance Provider: {{ insuranceProvider }}</p>

    <p>Property Value: {{ propertyCost }}</p>

    <p>Contents Value: {{ contentsCost }}</p>

  </main>
</template>

<style scoped>
.page {
  padding: 30px;
}
</style>