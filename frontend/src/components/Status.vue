<script setup>
defineProps({
  status: {
    type: Number,
    required: true
  }
})
</script>

<template>
  <span v-if="status === 1" class="badge activated">
    Activated
  </span>

  <span v-else-if="status === 0" class="badge unpaid">
    Unpaid
  </span>

  <span v-else class="badge">
    Unknown
  </span>
</template>

<style scoped>
.badge {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: bold;
  background-color: #eee;
}

.activated {
  background-color: #dcfce7;
  color: #166534;
}

.unpaid {
  background-color: #fef3c7;
  color: #92400e;
}
</style>