<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
  <div class="d-flex min-vh-100">
    <aside class="bg-dark text-white p-3" style="width: 240px">
      <h5 class="mb-4">Mi Sistema</h5>
      <nav class="nav flex-column">
        <Link href="/dashboard" class="nav-link text-white">Dashboard</Link>
      </nav>
    </aside>
    <main class="flex-grow-1 p-4 bg-light">
      <slot />
    </main>
  </div>
</template>
