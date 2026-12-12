<script setup>
import { ref, reactive } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../services/api'
import FormField from '../components/Form.vue'

const route = useRoute()
const router = useRouter()

const loading = ref(false)
const addressLoading = ref(false)

const error = ref('')
const errors = ref({})
const addressError = ref('')

const shortAddress = ref('')

const form = reactive({

  insuranceProvider: route.query.insuranceProvider || '',

  propertyCost: route.query.propertyCost || null,

  contentsCost: route.query.contentsCost || null,

  personalDetails: {
    name: '',
    nameAr: '',
    gender: '',
    email: '',
    phoneNumber: '',
    birthdate: '',
    nationality: '',
    nationalityID: ''
  },

  buildingDetails: {
    buildingAge: '',
    buildingType: '',
    apartmentSize: ''
  },

  address: {
    streetName: '',
    buildingNumber: '',
    districtName: '',
    cityName: '',
    additionalNumber: '',
    zipCode: '',
    unitNumber: ''
  },

  iban: '',
  startDate: '',

  has_agreed_to_terms_and_conditions: false

})
async function lookupAddress() {

  if (addressLoading.value || loading.value) {
    return
  }

  addressError.value = ''

  if (!/^[A-Za-z]{4}[0-9]{4}$/.test(shortAddress.value)) {

    addressError.value =
      'Enter a valid short address, for example RRRC7866.'

    return
  }

  addressLoading.value = true

  try {

    const response = await api.get('/addresses', {
      params: {
        shortAddress: shortAddress.value
      }
    })

    const address = response.data.data

    form.address.streetName = address.streetName
    form.address.buildingNumber = address.buildingNumber
    form.address.districtName = address.districtName
    form.address.cityName = address.cityName
    form.address.additionalNumber = address.additionalNumber
    form.address.zipCode = address.zipCode

    delete errors.value['address.streetName']
    delete errors.value['address.buildingNumber']
    delete errors.value['address.districtName']
    delete errors.value['address.cityName']
    delete errors.value['address.additionalNumber']
    delete errors.value['address.zipCode']

  } catch (err) {

    addressError.value =
      err.response?.data?.errors?.shortAddress?.[0]
      || err.response?.data?.message
      || 'Unable to find the address. Please try again.'

  } finally {

    addressLoading.value = false

  }

}
function validateForm() {

  errors.value = {}

  // Insurance Provider

  if (!['medgulf', 'walaa', 'takaful_alrajhi']
    .includes(form.insuranceProvider)) {

    errors.value.insuranceProvider = [
      'Select an insurance provider.'
    ]
  }

  // Property and Contents

  if (!form.propertyCost && !form.contentsCost) {

    errors.value.propertyCost = [
      'Enter the property value or contents value.'
    ]
  }

  if (form.propertyCost !== null &&
      form.propertyCost !== '' &&
      (!Number.isFinite(Number(form.propertyCost)) ||
      Number(form.propertyCost) < 1)) {

    errors.value.propertyCost = [
      'Enter a valid property value.'
    ]
  }

  if (form.contentsCost !== null &&
      form.contentsCost !== '' &&
      (!Number.isFinite(Number(form.contentsCost)) ||
      Number(form.contentsCost) < 1)) {

    errors.value.contentsCost = [
      'Enter a valid contents value.'
    ]
  }

  // Personal Details

  for (const field in form.personalDetails) {

    if (!String(form.personalDetails[field]).trim()) {

      errors.value['personalDetails.' + field] = [
        'This field is required.'
      ]

    }

  }

  if (form.personalDetails.email &&
      !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(
        form.personalDetails.email
      )) {

    errors.value['personalDetails.email'] = [
      'Enter a valid email.'
    ]

  }

  // Building Details

  for (const field in form.buildingDetails) {

    if (form.buildingDetails[field] === '') {

      errors.value['buildingDetails.' + field] = [
        'This field is required.'
      ]

    }

  }

  if (form.buildingDetails.buildingAge !== '' &&
      (!Number.isInteger(Number(form.buildingDetails.buildingAge)) ||
      Number(form.buildingDetails.buildingAge) < 0)) {

    errors.value['buildingDetails.buildingAge'] = [
      'Enter a valid building age.'
    ]

  }

  if (form.buildingDetails.apartmentSize !== '' &&
      (!Number.isFinite(Number(form.buildingDetails.apartmentSize)) ||
      Number(form.buildingDetails.apartmentSize) <= 0)) {

    errors.value['buildingDetails.apartmentSize'] = [
      'Enter a valid apartment size.'
    ]

  }

  // Address

  for (const field in form.address) {

    if (!String(form.address[field]).trim()) {

      errors.value['address.' + field] = [
        'This field is required.'
      ]

    }

  }

  // IBAN

  if (!form.iban) {

    errors.value.iban = [
      'IBAN is required.'
    ]

  } else if (!/^SA[0-9]{22}$/.test(form.iban)) {

    errors.value.iban = [
      'Enter a valid Saudi IBAN.'
    ]

  }

  // Start Date

  if (!form.startDate) {

    errors.value.startDate = [
      'Start date is required.'
    ]

  }

  // Terms and Conditions

  if (!form.has_agreed_to_terms_and_conditions) {

    errors.value.has_agreed_to_terms_and_conditions = [
      'You must agree to the terms and conditions.'
    ]

  }

  return Object.keys(errors.value).length === 0

}
async function issuePolicy() {

  if (loading.value || addressLoading.value) {
    return
  }

  error.value = ''

  if (!validateForm()) {

    error.value = 'Please check the form fields.'

    return
  }

  loading.value = true

  try {

    const response = await api.post('/policies', form)

    const policy = response.data.data

    router.push({
      name: 'payment-summary',
      params: {
        id: policy.id
      }
    })

  } catch (err) {

    error.value =
      err.response?.data?.message
      || 'Unable to issue the policy. Please try again.'

    errors.value = err.response?.data?.errors || {}

  } finally {

    loading.value = false

  }

}
</script>
<template>
  <main class="page">

    <h1>Issue Insurance Policy</h1>

    <form @submit.prevent="issuePolicy" novalidate>

      <fieldset :disabled="loading">

        <!-- Selected Insurance -->

        <section class="form-section">

          <h2>Selected Insurance</h2>

          <p>Provider: {{ form.insuranceProvider }}</p>

          <p>
            Property Value:
            {{ form.propertyCost || 0 }} SAR
          </p>

          <p>
            Contents Value:
            {{ form.contentsCost || 0 }} SAR
          </p>

          <p
            v-if="errors.insuranceProvider"
            class="error"
          >
            {{ errors.insuranceProvider[0] }}
          </p>

          <p v-if="errors.propertyCost" class="error">
            {{ errors.propertyCost[0] }}
          </p>

          <p v-if="errors.contentsCost" class="error">
            {{ errors.contentsCost[0] }}
          </p>

        </section>

        <!-- Personal Details -->

        <section class="form-section">

          <h2>Personal Details</h2>

          <div class="fields">

            <FormField
              label="English Name"
              v-model="form.personalDetails.name"
              :error="errors['personalDetails.name']?.[0]"
            />

            <FormField
              label="Arabic Name"
              v-model="form.personalDetails.nameAr"
              :error="errors['personalDetails.nameAr']?.[0]"
            />

            <div class="form-group">

              <label for="gender">Gender</label>

              <select
                id="gender"
                v-model="form.personalDetails.gender"
              >
                <option value="">Select Gender</option>
                <option value="M">Male</option>
                <option value="F">Female</option>
              </select>

              <small class="error">
                {{ errors['personalDetails.gender']?.[0] }}
              </small>

            </div>

            <FormField
              label="Email"
              type="email"
              v-model="form.personalDetails.email"
              :error="errors['personalDetails.email']?.[0]"
            />

            <FormField
              label="Phone Number"
              type="tel"
              v-model="form.personalDetails.phoneNumber"
              :error="errors['personalDetails.phoneNumber']?.[0]"
            />

            <FormField
              label="Birthdate"
              type="date"
              v-model="form.personalDetails.birthdate"
              :error="errors['personalDetails.birthdate']?.[0]"
            />

            <FormField
              label="Nationality"
              v-model="form.personalDetails.nationality"
              :error="errors['personalDetails.nationality']?.[0]"
            />

            <FormField
              label="Nationality ID"
              v-model="form.personalDetails.nationalityID"
              :error="errors['personalDetails.nationalityID']?.[0]"
            />

          </div>

        </section>

        <!-- Building Details -->

        <section class="form-section">

          <h2>Building Details</h2>

          <div class="fields">

            <FormField
              label="Building Age (Years)"
              type="number"
              v-model="form.buildingDetails.buildingAge"
              :error="errors['buildingDetails.buildingAge']?.[0]"
            />

            <div class="form-group">

              <label for="buildingType">Building Type</label>

              <select
                id="buildingType"
                v-model="form.buildingDetails.buildingType"
              >
                <option value="">Select Building Type</option>
                <option value="apartment">Apartment</option>
                <option value="villa">Villa</option>
                <option value="private_accommodation">
                  Private Accommodation
                </option>
              </select>

              <small class="error">
                {{ errors['buildingDetails.buildingType']?.[0] }}
              </small>

            </div>

            <FormField
              label="Apartment Size (m²)"
              type="number"
              v-model="form.buildingDetails.apartmentSize"
              :error="errors['buildingDetails.apartmentSize']?.[0]"
            />

          </div>

        </section>

        <!-- Address -->

        <section class="form-section">

          <h2>Address</h2>

          <div class="lookup">

            <FormField
              label="Short Address"
              v-model="shortAddress"
              :error="addressError"
              :disabled="addressLoading"
            />

            <button
              type="button"
              @click="lookupAddress"
              :disabled="addressLoading || loading"
            >
              {{ addressLoading ? 'Searching...' : 'Lookup' }}
            </button>

          </div>

          <p class="hint">
            You can also enter the address manually.
          </p>

          <div class="fields">

            <FormField
              label="Street Name"
              v-model="form.address.streetName"
              :error="errors['address.streetName']?.[0]"
            />

            <FormField
              label="Building Number"
              v-model="form.address.buildingNumber"
              :error="errors['address.buildingNumber']?.[0]"
            />

            <FormField
              label="District Name"
              v-model="form.address.districtName"
              :error="errors['address.districtName']?.[0]"
            />

            <FormField
              label="City Name"
              v-model="form.address.cityName"
              :error="errors['address.cityName']?.[0]"
            />

            <FormField
              label="Additional Number"
              v-model="form.address.additionalNumber"
              :error="errors['address.additionalNumber']?.[0]"
            />

            <FormField
              label="Zip Code"
              v-model="form.address.zipCode"
              :error="errors['address.zipCode']?.[0]"
            />

            <FormField
              label="Unit Number"
              v-model="form.address.unitNumber"
              :error="errors['address.unitNumber']?.[0]"
            />

          </div>

        </section>

        <!-- Policy Information -->

        <section class="form-section">

          <h2>Policy Information</h2>

          <div class="fields">

            <FormField
              label="IBAN"
              v-model="form.iban"
              :error="errors.iban?.[0]"
            />

            <FormField
              label="Start Date"
              type="date"
              v-model="form.startDate"
              :error="errors.startDate?.[0]"
            />

          </div>

          <label class="terms">

            <input
              type="checkbox"
              v-model="form.has_agreed_to_terms_and_conditions"
            />

            I agree to the terms and conditions.

          </label>

          <small class="error">
            {{ errors.has_agreed_to_terms_and_conditions?.[0] }}
          </small>

        </section>

        <p v-if="error" class="error">
          {{ error }}
        </p>

        <button
          type="submit"
          class="submit-button"
          :disabled="loading || addressLoading"
        >
          {{ loading ? 'Issuing policy...' : 'Issue Policy' }}
        </button>

      </fieldset>

    </form>

  </main>
</template>
<style scoped>
.page {
  max-width: 1000px;
  margin: auto;
  padding: 30px 20px;
}

h1 {
  color: #176b53;
}

h2 {
  font-size: 20px;
  color: #176b53;
  margin-top: 0;
}

fieldset {
  border: none;
  padding: 0;
  margin: 0;
  min-width: 0;
}

.form-section {
  background-color: white;
  border: 1px solid #ddd;
  border-radius: 10px;
  padding: 25px;
  margin-bottom: 20px;
}

.fields {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px 20px;
}

.form-group {
  margin-bottom: 15px;
}

select {
  display: block;
  width: 100%;
  padding: 12px;
  margin-top: 8px;
  border: 1px solid #ccc;
  border-radius: 5px;
  background-color: white;
}

.lookup {
  display: grid;
  grid-template-columns: 1fr auto;
  align-items: start;
  gap: 15px;
}

.lookup button {
  margin-top: 26px;
}

button {
  padding: 12px 20px;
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
  display: block;
  color: #c62828;
  margin-top: 5px;
  font-size: 14px;
}

.hint {
  color: #666;
  font-size: 14px;
}

.terms {
  display: flex;
  align-items: center;
  gap: 10px;
}

.submit-button {
  width: 100%;
}

@media (max-width: 768px) {

  .fields {
    grid-template-columns: 1fr;
  }

  .lookup {
    grid-template-columns: 1fr;
  }

  .lookup button {
    margin-top: 0;
  }

  .form-section {
    padding: 15px;
  }

}
</style>