<script setup>
import { money } from '../utils'

// дані — ЛИШЕ через props, дії — ЛИШЕ через emit
defineProps({ product: { type: Object, required: true } })
const emit = defineEmits(['add'])
</script>

<template>
  <article class="card">
    <img :src="product.image" :alt="product.name" width="480" height="300" loading="lazy">
    <div class="card__body">
      <span class="tag">{{ product.category }} · {{ product.year }}</span>
      <h2 class="card__title">{{ product.name }}</h2>
      <div class="card__foot">
        <strong class="price">{{ money(product.price) }}</strong>
        <button class="btn" @click="emit('add', product.id)">У кошик</button>
      </div>
    </div>
  </article>
</template>
