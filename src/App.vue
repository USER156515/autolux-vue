<script setup>
import { ref, computed, onMounted } from 'vue'
import ProductCard from './components/ProductCard.vue'

const products = ref([])
const status = ref('loading')
const category = ref('Усі')
const query = ref('')

// ---------- завантаження каталогу (fetch) ----------
onMounted(async () => {
  try {
    const res = await fetch('products.json')
    if (!res.ok) throw new Error(`HTTP ${res.status}`)
    products.value = await res.json()
    status.value = 'ok'
  } catch { status.value = 'error' }
})

// ---------- computed ----------
const categories = computed(() => ['Усі', ...new Set(products.value.map(p => p.category))])

const filtered = computed(() => {
  const q = query.value.trim().toLowerCase()
  return products.value.filter(p =>
    (category.value === 'Усі' || p.category === category.value) &&
    p.name.toLowerCase().includes(q))
})


function onAdd(id) { console.log('Додати в кошик:', id) }   // поки лише заглушка
function resetFilters() { query.value = ''; category.value = 'Усі' }
</script>

<template>
  <header class="header">
    <div class="container header__in">
      <a class="logo" href="#"><span class="logo__mark">AL</span>Auto<strong>Lux</strong></a>
    </div>
  </header>


  <main class="container">
    <h1>Каталог автомобілів</h1>

    <div class="toolbar">
      <input v-model="query" type="search" placeholder="Пошук за назвою…" aria-label="Пошук за назвою">
      <div class="chips">
        <button v-for="c in categories" :key="c" :class="{ active: c === category }" @click="category = c">{{ c }}</button>
      </div>
    </div>

    <p v-if="status === 'loading'" class="msg">Завантаження каталогу…</p>
    <p v-else-if="status === 'error'" class="msg msg--err">Не вдалося завантажити каталог. Запустіть сайт через <code>npm run dev</code>.</p>
    <div v-else-if="!filtered.length" class="msg">
      Нічого не знайдено за вашим запитом.
      <button class="btn" @click="resetFilters">Скинути фільтри</button>
    </div>
    <template v-else>
      <p class="muted">Знайдено: {{ filtered.length }}</p>
      <section class="grid">
        <ProductCard v-for="p in filtered" :key="p.id" :product="p" @add="onAdd" />
      </section>
    </template>
  </main>
</template>
