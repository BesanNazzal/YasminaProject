<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '../services/api'

const route = useRoute()

const policy = ref(null)
const loading = ref(false)
const error = ref('')

async function getPolicy() {

  if (loading.value) {
    return
  }

  loading.value = true
  error.value = ''

  try {

    const response = await api.get(
      '/policies/' + route.params.id
    )

    policy.value = response.data.data

  } catch (err) {

    error.value =
      err.response?.data?.message ||
      'Unable to load the policy. Please try again.'

  } finally {

    loading.value = false

  }
}

onMounted(() => {
  getPolicy()
})
</script>

<template>
  <main class="page">

    <h1>Payment Summary</h1>

    <p v-if="loading">
      Loading policy...
    </p>

    <div v-else-if="error">

      <p class="error">{{ error }}</p>

      <button @click="getPolicy">
        Try Again
      </button>

    </div>

    <div v-else-if="policy" class="summary">

      <h2>Policy Summary</h2>

      <p>
        <strong>Policy Number:</strong>
        {{ policy.yasminaPolicyID }}
      </p>

      <p>
        <strong>Customer Name:</strong>
        {{ policy.customerName }}
      </p>

      <p>
        <strong>Insurance Provider:</strong>
        {{ policy.insuranceProvider }}
      </p>

      <p>
        <strong>Property Value:</strong>
        {{ policy.propertyCost || 0 }} SAR
      </p>

      <p>
        <strong>Contents Value:</strong>
        {{ policy.contentsCost || 0 }} SAR
      </p>

      <p>
        <strong>Start Date:</strong>
        {{ policy.startDate }}
      </p>

      <p>
        <strong>Status:</strong>
        {{ policy.status === 1 ? 'Activated' : 'Unpaid' }}
      </p>

      <hr />

      <h2>
        Total Price: {{ policy.price }} SAR
      </h2>

      <a
        v-if="policy.status === 0 && policy.paymentLink"
        :href="policy.paymentLink"
        class="pay-button"
      >
        Pay
      </a>

      <p v-else-if="policy.status === 1">
        This policy has already been paid.
      </p>

      <p v-else class="error">
        Payment link is unavailable.
      </p>

    </div>

  </main>
</template>

<style scoped>
.page {
  max-width: 700px;
  margin: auto;
  padding: 30px 20px;
}

h1,
h2 {
  color: #176b53;
}

.summary {
  border: 1px solid #ddd;
  border-radius: 10px;
  padding: 25px;
}

.summary p {
  margin: 18px 0;
}

.pay-button,
button {
  display: block;
  padding: 12px 20px;
  background-color: #176b53;
  color: white;
  text-align: center;
  text-decoration: none;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

.error {
  color: #c62828;
}
</style>