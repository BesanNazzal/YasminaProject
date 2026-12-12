<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/api'
import FormField from '../components/Form.vue'
import InsurerCard from '../components/Card.vue'

const router = useRouter()

const propertyCost = ref('')
const contentsCost = ref('')

const insurers = ref([])

const loading = ref(false)
const error = ref('')
const errors = ref({})

const comparedValues = ref({})

async function comparePrices() {

  if (loading.value) {
    return
  }

  error.value = ''
  errors.value = {}
  insurers.value = []

  // Validation

  if (propertyCost.value === '' && contentsCost.value === '') {
    error.value = 'Enter the property value or contents value.'
    return
  }

  if (
    propertyCost.value !== '' &&
    (!Number.isFinite(Number(propertyCost.value)) ||
      Number(propertyCost.value) < 1)
  ) {
    errors.value.propertyCost = [
      'Property value must be at least 1.'
    ]
  }

  if (
    contentsCost.value !== '' &&
    (!Number.isFinite(Number(contentsCost.value)) ||
      Number(contentsCost.value) < 1)
  ) {
    errors.value.contentsCost = [
      'Contents value must be at least 1.'
    ]
  }

  if (Object.keys(errors.value).length > 0) {
    return
  }

  // Prepare request data

  const data = {}

  if (propertyCost.value !== '') {
    data.propertyCost = Number(propertyCost.value)
  }

  if (contentsCost.value !== '') {
    data.contentsCost = Number(contentsCost.value)
  }

  loading.value = true

  try {

    const response = await api.get('/prices', {
      params: data
    })

    insurers.value = response.data.data
    comparedValues.value = data

  } catch (err) {

    error.value = err.response?.data?.message
      || 'Unable to get prices. Please try again.'

    errors.value = err.response?.data?.errors || {}

  } finally {

    loading.value = false

  }
}

function selectInsurer(insurer) {

  router.push({
    name: 'issue-policy',
    query: {
      insuranceProvider: insurer.insuranceProvider,
      ...comparedValues.value
    }
  })

}
</script>

<template>
  <main class="page">

    <h1>Compare Insurance Prices</h1>

    <p>Enter the property value, contents value, or both.</p>

    <form
      class="price-form"
      @submit.prevent="comparePrices"
      novalidate
    >

      <div class="fields">

        <FormField
          label="Property Value (SAR)"
          type="number"
          v-model="propertyCost"
          :error="errors.propertyCost?.[0]"
          :disabled="loading"
        />

        <FormField
          label="Contents Value (SAR)"
          type="number"
          v-model="contentsCost"
          :error="errors.contentsCost?.[0]"
          :disabled="loading"
        />

      </div>

      <p v-if="error" class="error">
        {{ error }}
      </p>

      <button type="submit" :disabled="loading">
        {{ loading ? 'Loading prices...' : 'Compare Prices' }}
      </button>

    </form>

    <section v-if="insurers.length > 0">

      <h2>Insurance Offers</h2>

      <div class="insurers-grid">

        <InsurerCard
          v-for="insurer in insurers"
          :key="insurer.insuranceProvider"
          :insurer="insurer"
          @select="selectInsurer"
        />

      </div>

    </section>

  </main>
</template>

<style scoped>
.page {
  max-width: 1200px;
  margin: auto;
  padding: 30px 20px;
}

h1 {
  color: #176b53;
}

.price-form {
  background-color: white;
  padding: 25px;
  border: 1px solid #ddd;
  border-radius: 10px;
  margin-bottom: 30px;
}

.fields {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

button {
  background-color: #176b53;
  color: white;
  border: none;
  padding: 12px 25px;
  border-radius: 5px;
  cursor: pointer;
}

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.error {
  color: #c62828;
}

.insurers-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}

@media (max-width: 768px) {
  .fields {
    grid-template-columns: 1fr;
  }

  .insurers-grid {
    grid-template-columns: 1fr;
  }
}
</style>