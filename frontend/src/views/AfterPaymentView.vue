<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import api from '../services/api'
import StatusBadge from '../components/Status.vue'

const route = useRoute()

const yasminaId = route.query.yasmina_policy_id

const policy = ref(null)
const loading = ref(false)
const error = ref('')

async function getPaymentResult() {

  if (loading.value) {
    return
  }

  error.value = ''

  if (!yasminaId) {
    error.value = 'Policy ID is missing.'
    return
  }

  loading.value = true

  try {

    const response = await api.post(
      '/policies/payment-results/' + yasminaId
    )

    policy.value = response.data.data

  } catch (err) {

    error.value =
      err.response?.data?.message ||
      'Unable to check payment status. Please try again.'

  } finally {

    loading.value = false

  }
}

onMounted(() => {
  getPaymentResult()
})
</script>

<template>
  <main class="page">

    <h1>Payment Result</h1>

    <p v-if="loading">
      Checking payment status...
    </p>

    <div v-else-if="error">

      <p class="error">{{ error }}</p>

      <button @click="getPaymentResult">
        Try Again
      </button>

    </div>

    <div v-else-if="policy" class="result">

      <div v-if="policy.status === 1">

        <h2 class="success">
          Payment Successful
        </h2>

        <p>Your insurance policy has been activated.</p>

      </div>

      <div v-else-if="policy.status === 0">

        <h2 class="warning">
          Payment Not Completed
        </h2>

        <p>Your policy is still unpaid.</p>

      </div>

      <div v-else>
        <p>Payment status is currently unknown.</p>
      </div>

      <hr />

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
        <strong>Total Price:</strong>
        {{ policy.price }} SAR
      </p>

      <p>
        <strong>Status:</strong>
        <StatusBadge :status="policy.status" />
      </p>

      <div class="actions">

        <button
          @click="getPaymentResult"
          :disabled="loading"
        >
          Refresh Status
        </button>

        <a
          v-if="policy.policyUrl"
          :href="policy.policyUrl"
          target="_blank"
          rel="noopener noreferrer"
        >
          View Policy
        </a>

        <a
          v-if="policy.invoiceUrl"
          :href="policy.invoiceUrl"
          target="_blank"
          rel="noopener noreferrer"
        >
          View Invoice
        </a>

        <RouterLink
          v-if="policy.status === 0"
          :to="'/policies/' + policy.id + '/payment'"
        >
          Back to Payment
        </RouterLink>

        <RouterLink to="/policies">
          Back to Policies
        </RouterLink>

      </div>

    </div>

  </main>
</template>

<style scoped>
.page {
  max-width: 700px;
  margin: auto;
  padding: 30px 20px;
}

h1 {
  color: #176b53;
}

.result {
  border: 1px solid #ddd;
  border-radius: 10px;
  padding: 25px;
}

.result p {
  margin: 18px 0;
}

.success {
  color: #166534;
}

.warning {
  color: #92400e;
}

.error {
  color: #c62828;
}

.actions {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 25px;
}

button,
a {
  padding: 12px 18px;
  background-color: #176b53;
  color: white;
  border: none;
  border-radius: 5px;
  text-decoration: none;
  cursor: pointer;
  font-size: 14px;
}

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

@media (max-width: 600px) {
  .actions {
    flex-direction: column;
  }

  .actions a {
    text-align: center;
  }
}
</style>