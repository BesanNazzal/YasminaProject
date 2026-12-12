<script setup>
defineProps({
  label: String,
  type: {
    type: String,
    default: 'text'
  },
  modelValue: [String, Number],
  error: String,
  disabled: Boolean
})

const emit = defineEmits(['update:modelValue'])
</script>

<template>
  <div class="form-group">

    <label>
      {{ label }}

      <input
        :type="type"
        :value="modelValue"
        :disabled="disabled"
        @input="emit('update:modelValue', $event.target.value)"
      />
    </label>

    <small v-if="error" class="error">
      {{ error }}
    </small>

  </div>
</template>

<style scoped>
.form-group {
  margin-bottom: 15px;
}

label {
  display: block;
  font-weight: 500;
}

input {
  display: block;
  width: 100%;
  padding: 12px;
  margin-top: 8px;
  border: 1px solid #ccc;
  border-radius: 5px;
}

.error {
  display: block;
  color: #c62828;
  margin-top: 5px;
}
</style>