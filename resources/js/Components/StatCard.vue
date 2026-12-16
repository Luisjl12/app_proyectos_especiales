<script setup>
defineProps({ titulo: String, valor: Number, color: { type: String, default: 'primary' } })
</script>

<template>
  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <small class="text-muted">{{ titulo }}</small>
      <h3 :class="`text-${color} mb-0`">{{ valor }}</h3>
    </div>
  </div>
</template>
