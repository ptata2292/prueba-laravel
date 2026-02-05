<template>
  <div class="detail-container">
    <button class="back-btn" @click="$router.push({ name: 'home' })">&larr; Back to List</button>
    
    <div v-if="loading" class="loading">Loading details...</div>
    <div v-else-if="error" class="error">{{ error }}</div>
    
    <div v-else-if="quote" class="hero-card">
      <blockquote class="hero-quote">
        "{{ quote.quote }}"
      </blockquote>
      <cite class="hero-author">- {{ quote.author }}</cite>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'

interface Quote {
  id: number;
  quote: string;
  author: string;
}

const route = useRoute()
const quote = ref<Quote | null>(null)
const loading = ref(true)
const error = ref('')

const fetchDetail = async () => {
  loading.value = true
  try {
    const res = await fetch(`/api/quotes-package/quotes/${route.params.id}`)
    if (!res.ok) {
        if (res.status === 429) throw new Error('Rate limit exceeded. Please wait.')
        throw new Error('Quote not found')
    }
    const data = await res.json()
    quote.value = data
  } catch (e: any) {
    error.value = e.message
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchDetail()
})
</script>

<style scoped>
.detail-container {
  padding: 2rem 0;
}

.back-btn {
  background: transparent;
  color: var(--text-muted);
  border: 1px solid var(--text-muted);
  padding: 0.5rem 1rem;
  border-radius: 6px;
  cursor: pointer;
  margin-bottom: 2rem;
  transition: all 0.2s;
}

.back-btn:hover {
  border-color: var(--primary);
  color: var(--primary);
}

.hero-card {
  background: white;
  background: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(10px);
  padding: 4rem 2rem;
  border-radius: 20px;
  text-align: center;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
  border: 1px solid rgba(255,255,255,0.3);
}

.hero-quote {
  font-size: 2rem;
  font-weight: 300;
  color: var(--text-color);
  margin-bottom: 1.5rem;
  line-height: 1.4;
}

.hero-author {
  font-size: 1.25rem;
  color: var(--primary);
  font-weight: 600;
  font-style: normal;
}

.error {
    color: red;
    text-align: center;
}
</style>
