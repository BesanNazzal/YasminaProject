<script setup>
defineProps({
  insurer: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['select'])
</script>

<template>
  <div class="insurer-card">

    <img
      :src="insurer.logo"
      :alt="insurer.name"
      class="logo"
    />

    <h2>{{ insurer.name }}</h2>

    <h3 class="price">
      {{ Number(insurer.price).toFixed(2) }} SAR
    </h3>

    <div class="details">

      <h4>Benefits</h4>

      <ul>
        <li
          v-for="(benefit, index) in insurer.benefits"
          :key="index"
        >
          {{ benefit }}
        </li>
      </ul>

      <h4>Deductible</h4>

      <p>
        Percentage: {{ insurer.deductiblePercentage }}%
      </p>

      <p>
        Minimum: {{ insurer.minimumDeductible }} SAR
      </p>

    </div>

    <button @click="emit('select', insurer)">
      Select Insurer
    </button>

  </div>
</template>

<style scoped>
.insurer-card {
  background-color: white;
  border: 1px solid #ddd;
  border-radius: 10px;
  padding: 20px;
  display: flex;
  flex-direction: column;
}

.logo {
  width: 120px;
  height: 70px;
  object-fit: contain;
}

h2 {
  font-size: 20px;
}

.price {
  color: #176b53;
  font-size: 26px;
}

.details {
  flex: 1;
}

.details p,
.details li {
  font-size: 14px;
  line-height: 1.6;
  color: #555;
}

ul {
  padding-left: 20px;
}

button {
  width: 100%;
  padding: 12px;
  margin-top: 15px;
  background-color: #176b53;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}
</style>