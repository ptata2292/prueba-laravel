<template>
  <div class="quote-list">
    <div v-if="loading" class="loading">Loading quotes...</div>
    
    <div v-else class="grid">
      <div v-for="quote in quotes" :key="quote.id" class="card" @click="goToDetail(quote.id)">
        <p class="quote-text">"{{ quote.quote }}"</p>
        <p class="quote-author">- {{ quote.author }}</p>
      </div>
    </div>

    <div class="pagination" v-if="!loading && quotes.length > 0">
      <button :disabled="page <= 1" @click="changePage(page - 1)">Previous</button>
      <span>Page {{ page }}</span>
      <button @click="changePage(page + 1)">Next</button>
    </div>
    
    <div v-if="!loading && quotes.length === 0" class="empty">
      No quotes found. Run the importer command!
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

interface Quote {
  id: number;
  quote: string;
  author: string;
}

const quotes = ref<Quote[]>([])
const loading = ref(true)
const page = ref(1)
const router = useRouter()

const fetchQuotes = async (p: number) => {
  loading.value = true
  try {
    const res = await fetch(`/api/quotes-package/quotes?page=${p}&per_page=9`)
    if (!res.ok) throw new Error('Failed')
    const data = await res.json()
    quotes.value = data
    page.value = p
  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
}

const changePage = (p: number) => {
  if (p < 1) return
  fetchQuotes(p)
}

const goToDetail = (id: number) => {
  router.push({ name: 'detail', params: { id } })
}

onMounted(() => {
  fetchQuotes(1)
})
</script>

<style scoped>
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 1.5rem;
}

.card {
  background: white;
  padding: 1.5rem;
  border-radius: 12px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  cursor: pointer;
  transition: transform 0.2s, box-shadow 0.2s;
  border: 1px solid rgba(229, 231, 235, 0.5);
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

.quote-text {
  font-size: 1.1rem;
  font-style: italic;
  color: var(--text-color);
  margin-bottom: 1rem;
  line-height: 1.5;
}

.quote-author {
  font-weight: 600;
  color: var(--primary);
  text-align: right;
  margin: 0;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
  margin-top: 2rem;
}

button {
  padding: 0.5rem 1rem;
  border: none;
  background: var(--primary);
  color: white;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
}

button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.loading, .empty {
  text-align: center;
  padding: 2rem;
  font-size: 1.2rem;
  color: var(--text-muted);
}
</style>
