<script setup>
import { ref, onMounted } from 'vue'

const products = ref([])
const status = ref('loading')        // loading | ok | error

// ---------- завантаження каталогу (fetch) ----------
onMounted(async () => {
  try {
    const res = await fetch('products.json')
    if (!res.ok) throw new Error(`HTTP ${res.status}`)
    products.value = await res.json()
    status.value = 'ok'
  } catch { status.value = 'error' }
})

</script>

<template>
  <header class="header">
    <div class="container header__in">
      <a class="logo" href="#"><span class="logo__mark">AL</span>Auto<strong>Lux</strong></a>
    </div>
  </header>


  <main class="container">
    <h1>Каталог автомобілів</h1>

    <p v-if="status === 'loading'" class="msg">Завантаження каталогу…</p>
    <p v-else-if="status === 'error'" class="msg msg--err">Не вдалося завантажити каталог. Запустіть сайт через <code>npm run dev</code>.</p>
    <ul v-else>
      <li v-for="p in products" :key="p.id">{{ p.name }} — {{ p.price }}</li>
    </ul>
  </main>
</template>
