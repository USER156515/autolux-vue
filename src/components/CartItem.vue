<script setup>
import { money } from '../utils'

// item = { product, qty }
defineProps({ item: { type: Object, required: true } })
defineEmits(['increase', 'decrease', 'remove'])
</script>

<template>
  <li class="line">
    <img :src="item.product.image" :alt="item.product.name" width="72" height="45">
    <div class="line__info">
      <strong>{{ item.product.name }}</strong>
      <span class="muted">{{ money(item.product.price) }}</span>
      <div class="qty">
        <button @click="$emit('decrease')" aria-label="Менше">−</button>
        <span>{{ item.qty }}</span>
        <button @click="$emit('increase')" aria-label="Більше">+</button>
      </div>
    </div>
    <div class="line__side">
      <strong>{{ money(item.product.price * item.qty) }}</strong>
      <button class="link" @click="$emit('remove')">Видалити</button>
    </div>
  </li>
</template>
