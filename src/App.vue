ipt setup<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import ProductCard from './components/ProductCard.vue'
import CartItem from './components/CartItem.vue'
import { money } from './utils'
import { API_URL } from './config'

const STORAGE_KEY = 'autolux-cart'

// ---------- стан ----------
const products = ref([])
const status = ref('loading')        // loading | ok | error
const category = ref('Усі')
const query = ref('')
const cartOpen = ref(false)

// кошик зберігає лише { id, qty }; ціни й назви беремо з каталогу
function loadCart() {
  try {
    const data = JSON.parse(localStorage.getItem(STORAGE_KEY))
    return Array.isArray(data) ? data : []
  } catch { return [] }
}
const cart = ref(loadCart())

// ---------- localStorage через watch ----------
watch(cart, (value) => {
  try { localStorage.setItem(STORAGE_KEY, JSON.stringify(value)) } catch { /* сховище недоступне */ }
}, { deep: true })

// ---------- завантаження каталогу з PHP-бекенду (fetch) ----------
onMounted(async () => {
  try {
    const res = await fetch(`${API_URL}/api/products`)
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

const cartItems = computed(() =>
  cart.value
    .map(l => ({ product: products.value.find(p => p.id === l.id), qty: l.qty }))
    .filter(l => l.product))

const cartCount = computed(() => cart.value.reduce((s, l) => s + l.qty, 0))
const cartTotal = computed(() => cartItems.value.reduce((s, l) => s + l.product.price * l.qty, 0))

// ---------- дії ----------
function addToCart(id) {
  const line = cart.value.find(l => l.id === id)
  line ? line.qty++ : cart.value.push({ id, qty: 1 })
}
function increase(id) { cart.value.find(l => l.id === id).qty++ }
function decrease(id) {
  const line = cart.value.find(l => l.id === id)
  line.qty > 1 ? line.qty-- : removeFromCart(id)    // «−» на 1 шт. видаляє позицію
}
function removeFromCart(id) { cart.value = cart.value.filter(l => l.id !== id) }
function resetFilters() { query.value = ''; category.value = 'Усі' }
</script>

<template>
  <header class="header">
    <div class="container header__in">
      <a class="logo" href="#"><span class="logo__mark">AL</span>Auto<strong>Lux</strong></a>
      <button class="cart-btn" @click="cartOpen = true" aria-label="Відкрити кошик">
        🛒 <span v-if="cartCount" class="badge">{{ cartCount }}</span>
      </button>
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
    <p v-else-if="status === 'error'" class="msg msg--err">Не вдалося завантажити каталог із <code>{{ API_URL }}</code>. Запустіть PHP-бекенд командою <code>npm run api</code>.</p>
    <div v-else-if="!filtered.length" class="msg">
      Нічого не знайдено за вашим запитом.
      <button class="btn" @click="resetFilters">Скинути фільтри</button>
    </div>
    <template v-else>
      <p class="muted">Знайдено: {{ filtered.length }}</p>
      <section class="grid">
        <ProductCard v-for="p in filtered" :key="p.id" :product="p" @add="addToCart" />
      </section>
    </template>
  </main>

  <div v-if="cartOpen" class="overlay" @click="cartOpen = false"></div>
  <aside class="drawer" :class="{ open: cartOpen }" aria-label="Кошик">
    <div class="drawer__head">
      <h2>Кошик</h2>
      <button class="link" @click="cartOpen = false" aria-label="Закрити">✕</button>
    </div>
    <div class="drawer__body">
      <p v-if="!cartItems.length" class="msg">Кошик порожній. Додайте автомобіль із каталогу.</p>
      <ul v-else class="lines">
        <CartItem v-for="item in cartItems" :key="item.product.id" :item="item"
          @increase="increase(item.product.id)"
          @decrease="decrease(item.product.id)"
          @remove="removeFromCart(item.product.id)" />
      </ul>
    </div>
    <div class="drawer__foot">
      <div class="total"><span>Разом:</span><strong>{{ money(cartTotal) }}</strong></div>
      <button class="btn btn--block" :disabled="!cartItems.length">Оформити замовлення</button>
    </div>
  </aside>
</template>
