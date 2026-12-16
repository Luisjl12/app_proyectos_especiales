<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import StatCard from '@/Components/StatCard.vue'

defineProps({
  stats: Object,
})
</script>

<template>
  <AppLayout>
    <h2 class="mb-4">Dashboard</h2>

    <div class="row g-3">
      <div class="col-md-4">
        <StatCard titulo="Usuarios" :valor="stats.usuarios" />
      </div>
    </div>
  </AppLayout>
</template>
